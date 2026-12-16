import { createHash, randomBytes, scrypt, timingSafeEqual } from 'node:crypto';
import { promisify } from 'node:util';
import { rateLimit } from 'express-rate-limit';
import nodemailer from 'nodemailer';
import { one, query, transaction } from './db.js';
import { email, fail, fields } from './http.js';

const derive = promisify(scrypt);
const token = () => randomBytes(32).toString('hex');
const digest = (value, kind = 'sha256') => createHash(kind).update(value).digest('hex');
function equal(a, b) {
  const first = Buffer.from(a);
  const second = Buffer.from(b);
  return first.length === second.length && timingSafeEqual(first, second);
}
const accounts = {
  patient: { table: 'users', login: 'email', name: 'fullName', log: 'userlog' },
  doctor: { table: 'doctors', login: 'docEmail', name: 'doctorName', log: 'doctorslog' },
  admin: { table: 'admin', login: 'username', name: 'username' },
};
const cookie = { httpOnly: true, sameSite: 'lax', secure: process.env.NODE_ENV === 'production', path: '/' };
const limit = rateLimit({ windowMs: 15 * 60_000, limit: 30, handler: (_, res) => {
  res.status(429).json({ error: 'Too many attempts. Try again in 15 minutes.' });
} });

export async function hashPassword(password) {
  if (typeof password !== 'string' || password.length < 8 || password.length > 128) {
    fail(400, 'Use a password between 8 and 128 characters.');
  }
  const salt = token();
  return `scrypt:${salt}:${(await derive(password, salt, 64)).toString('hex')}`;
}

async function verify(password, stored, role) {
  if (!stored || typeof password !== 'string' || password.length > 128) return false;
  if (stored.startsWith('scrypt:')) {
    const [, salt, key] = stored.split(':');
    return equal(key, (await derive(password, salt, 64)).toString('hex'));
  }
  if (/^[a-f0-9]{32}$/i.test(stored)) return equal(stored.toLowerCase(), digest(password, 'md5'));
  return role === 'admin' && equal(stored, password);
}

function accountFor(role) {
  if (!Object.hasOwn(accounts, role)) fail(400, 'Choose a valid portal.');
  return accounts[role];
}

export function protect(...roles) {
  return async (req, res, next) => {
    const key = /(?:^|;\s*)ahmp=([a-f0-9]{64})(?:;|$)/.exec(req.get('cookie') || '')?.[1];
    if (!key) fail(401, 'Sign in to continue.');
    const session = await one('SELECT * FROM app_sessions WHERE token=? AND expires_at > NOW()', [digest(key)]);
    if (!session) fail(401, 'Your session expired. Sign in again.');
    if (roles.length && !roles.includes(session.role)) fail(403, 'Access is restricted to this portal.');
    req.account = accountFor(session.role);
    const { table, name } = req.account;
    const account = await one(`SELECT ${name} AS name FROM ${table} WHERE id=?`, [session.account_id]);
    if (!account) fail(401, 'This account is unavailable.');
    req.user = { id: session.account_id, role: session.role, name: account.name };
    req.session = session;
    next();
  };
}

export function authRoutes(api) {
  api.post('/auth/login', limit, async (req, res) => {
    const [role, login] = fields(req.body, ['role', 'login']);
    const { table, name, login: column, log } = accountFor(role);
    const account = await one(`SELECT id, ${name} AS name, password FROM ${table} WHERE ${column}=?`, [login]);
    const valid = await verify(req.body.password, account?.password, role);
    const logId = log ? (await query(`INSERT INTO ${log} (uid,username,userip,status)
      VALUES (?,?,INET6_ATON(?),?)`, [valid ? account.id : null, login, req.ip, Number(valid)])).insertId : null;
    if (!valid) fail(401, 'Invalid sign-in credentials.');
    if (!account.password.startsWith('scrypt:') && req.body.password.length >= 8) {
      await query(`UPDATE ${table} SET password=? WHERE id=? AND password=?`,
        [await hashPassword(req.body.password), account.id, account.password]);
    }
    const key = token();
    await query('DELETE FROM app_sessions WHERE expires_at <= NOW()');
    await query('INSERT INTO app_sessions VALUES (?,?,?,?,DATE_ADD(NOW(), INTERVAL 8 HOUR))',
      [digest(key), role, account.id, logId]);
    res.cookie('ahmp', key, { ...cookie, maxAge: 8 * 60 * 60_000 });
    res.json({ role, name: account.name });
  });
  api.get('/auth/session', protect(), (req, res) => res.json(req.user));
  api.post('/auth/logout', protect(), async (req, res) => {
    await query('DELETE FROM app_sessions WHERE token=?', [req.session.token]);
    if (req.account.log && req.session.log_id) {
      await query(`UPDATE ${req.account.log} SET logout=NOW() WHERE id=?`, [req.session.log_id]);
    }
    res.clearCookie('ahmp', cookie).sendStatus(204);
  });
  api.post('/auth/register', limit, async (req, res) => {
    const [name, address, city, gender, rawEmail] = fields(req.body, ['name', 'address', 'city', 'gender', 'email']);
    const addressEmail = email(rawEmail);
    if (await one('SELECT id FROM users WHERE email=?', [addressEmail])) fail(409, 'That email is already registered.');
    await query('INSERT INTO users (fullName,address,city,gender,email,password) VALUES (?,?,?,?,?,?)',
      [name, address, city, gender, addressEmail, await hashPassword(req.body.password)]);
    res.sendStatus(201);
  });
  api.post('/auth/password', protect(), async (req, res) => {
    const { table } = req.account;
    const account = await one(`SELECT password FROM ${table} WHERE id=?`, [req.user.id]);
    if (!await verify(req.body.currentPassword, account.password, req.user.role)) fail(400, 'Current password is incorrect.');
    await transaction(async (connection) => {
      await query(`UPDATE ${table} SET password=? WHERE id=?`, [await hashPassword(req.body.password), req.user.id], connection);
      await query('DELETE FROM app_sessions WHERE role=? AND account_id=? AND token<>?',
        [req.user.role, req.user.id, req.session.token], connection);
    });
    res.sendStatus(204);
  });
  api.post('/auth/email', protect('patient'), async (req, res) => {
    const [address] = fields(req.body, ['email']);
    const next = email(address);
    const account = await one('SELECT password FROM users WHERE id=?', [req.user.id]);
    if (!await verify(req.body.currentPassword, account.password, 'patient')) fail(400, 'Current password is incorrect.');
    if (await one('SELECT id FROM users WHERE email=? AND id<>?', [next, req.user.id])) fail(409, 'That email is already registered.');
    await query('UPDATE users SET email=? WHERE id=?', [next, req.user.id]);
    res.sendStatus(204);
  });
  api.post('/auth/forgot', limit, async (req, res) => {
    const [role, address] = fields(req.body, ['role', 'email']);
    const { SMTP_URL, MAIL_FROM, PUBLIC_URL } = process.env;
    if (!SMTP_URL || !MAIL_FROM || !PUBLIC_URL) fail(503, 'Password reset email is currently unavailable.');
    if (role !== 'patient' && role !== 'doctor') fail(400, 'Choose the patient or doctor portal.');
    const { table, login } = accountFor(role);
    const account = await one(`SELECT id FROM ${table} WHERE ${login}=?`, [email(address)]);
    if (account) {
      const key = token();
      await query('DELETE FROM app_password_resets WHERE expires_at<=NOW() OR (role=? AND account_id=?)', [role, account.id]);
      await query('INSERT INTO app_password_resets VALUES (?,?,?,DATE_ADD(NOW(), INTERVAL 30 MINUTE))', [digest(key), role, account.id]);
      const url = new URL('/login.html', PUBLIC_URL);
      url.search = new URLSearchParams({ role, mode: 'reset', token: key });
      await nodemailer.createTransport(SMTP_URL).sendMail({
        from: MAIL_FROM, to: address, subject: 'Reset your AHMP password',
        text: `Open this link within 30 minutes to reset your password: ${url}`,
      });
    }
    res.sendStatus(204);
  });
  api.post('/auth/reset', limit, async (req, res) => {
    const [key] = fields(req.body, ['token']);
    const password = await hashPassword(req.body.password);
    await transaction(async (connection) => {
      const reset = await one('SELECT * FROM app_password_resets WHERE token=? AND expires_at>NOW() FOR UPDATE', [digest(key)], connection);
      if (!reset) fail(400, 'This reset link has expired or was already used.');
      const { table } = accountFor(reset.role);
      await query(`UPDATE ${table} SET password=? WHERE id=?`, [password, reset.account_id], connection);
      await query('DELETE FROM app_password_resets WHERE role=? AND account_id=?', [reset.role, reset.account_id], connection);
      await query('DELETE FROM app_sessions WHERE role=? AND account_id=?', [reset.role, reset.account_id], connection);
    });
    res.sendStatus(204);
  });
}
