import { hashPassword, protect } from './auth.js';
import { one, query, transaction } from './db.js';
import { email, fail, fields, id, money, phone } from './http.js';

const admin = protect('admin');

export function adminRoutes(api) {
  api.get('/admin/overview', admin, async (_, res) => {
    res.json(await one(`SELECT (SELECT COUNT(*) FROM users) AS patients,
      (SELECT COUNT(*) FROM doctors) AS doctors,
      (SELECT COUNT(*) FROM tblcontactus WHERE COALESCE(IsRead,0)=0) AS inquiries,
      (SELECT COUNT(*) FROM tbl_alerts WHERE is_read=0) AS alerts`));
  });
  api.post('/contact', async (req, res) => {
    const [name, address] = fields(req.body, ['name', 'email']);
    const contact = req.body.phone ? phone(req.body.phone) : null;
    const [message] = fields(req.body, ['message'], 5000);
    await query('INSERT INTO tblcontactus (fullname,email,contactno,message,IsRead) VALUES (?,?,?,?,0)',
      [name, email(address), contact, message]);
    res.sendStatus(201);
  });
  api.get('/admin/specialties', admin, async (_, res) => {
    res.json(await query('SELECT id,specilization AS specialty FROM doctorspecilization ORDER BY specilization'));
  });
  api.post('/admin/specialties', admin, async (req, res) => {
    const [name] = fields(req.body, ['specialty']);
    if (await one('SELECT id FROM doctorspecilization WHERE specilization=?', [name])) fail(409, 'Specialty already exists.');
    await query('INSERT INTO doctorspecilization (specilization) VALUES (?)', [name]);
    res.sendStatus(201);
  });
  api.patch('/admin/specialties/:id', admin, async (req, res) => {
    const specialtyId = id(req.params.id);
    const [name] = fields(req.body, ['specialty']);
    await transaction(async (connection) => {
      const old = await one('SELECT specilization FROM doctorspecilization WHERE id=? FOR UPDATE', [specialtyId], connection);
      if (!old) fail(404, 'Specialty not found.');
      if (await one('SELECT id FROM doctorspecilization WHERE specilization=? AND id<>?', [name, specialtyId], connection)) fail(409, 'Specialty already exists.');
      await query('UPDATE doctorspecilization SET specilization=? WHERE id=?', [name, specialtyId], connection);
      await query('UPDATE doctors SET specilization=? WHERE specilization=?', [name, old.specilization], connection);
    });
    res.sendStatus(204);
  });
  api.delete('/admin/specialties/:id', admin, async (req, res) => {
    await query('DELETE FROM doctorspecilization WHERE id=?', [id(req.params.id)]);
    res.sendStatus(204);
  });
  api.get('/admin/doctors', admin, async (_, res) => {
    res.json(await query(`SELECT id,doctorName AS name,specilization AS specialty,address,
      docFees AS fee,contactno AS phone,docEmail AS email FROM doctors ORDER BY doctorName`));
  });
  async function doctorValues(req) {
    const [name, address, contact, rawEmail, fee, specialty] = fields(req.body, ['name', 'address', 'phone', 'email', 'fee', 'specialty']);
    const addressEmail = email(rawEmail);
    const doctorId = req.params.id ? id(req.params.id) : 0;
    if (await one('SELECT id FROM doctors WHERE docEmail=? AND id<>?', [addressEmail, doctorId])) fail(409, 'That doctor email is already in use.');
    if (!await one('SELECT id FROM doctorspecilization WHERE specilization=?', [specialty])) fail(400, 'Choose an existing specialty.');
    return [name, address, phone(contact), addressEmail, money(fee), specialty];
  }
  api.post('/admin/doctors', admin, async (req, res) => {
    await query('INSERT INTO doctors (doctorName,address,contactno,docEmail,docFees,specilization,password) VALUES (?,?,?,?,?,?,?)',
      [...await doctorValues(req), await hashPassword(req.body.password)]);
    res.sendStatus(201);
  });
  api.patch('/admin/doctors/:id', admin, async (req, res) => {
    const result = await query('UPDATE doctors SET doctorName=?,address=?,contactno=?,docEmail=?,docFees=?,specilization=? WHERE id=?',
      [...await doctorValues(req), id(req.params.id)]);
    if (!result.affectedRows) fail(404, 'Doctor not found.');
    res.sendStatus(204);
  });
  api.delete('/admin/doctors/:id', admin, async (req, res) => {
    await query('DELETE FROM doctors WHERE id=?', [id(req.params.id)]);
    res.sendStatus(204);
  });
  api.get('/admin/users', admin, async (_, res) => {
    res.json(await query('SELECT id,fullName AS name,email,address,city,gender,regDate AS registered FROM users ORDER BY fullName'));
  });
  api.delete('/admin/users/:id', admin, async (req, res) => {
    await query('DELETE FROM users WHERE id=?', [id(req.params.id)]);
    res.sendStatus(204);
  });
  api.get('/admin/logs/:role', admin, async (req, res) => {
    const tables = { patient: 'userlog', doctor: 'doctorslog' };
    if (!Object.hasOwn(tables, req.params.role)) fail(404, 'Log not found.');
    res.json(await query(`SELECT id,username,INET6_NTOA(userip) AS ip,loginTime AS login,logout,status
      FROM ${tables[req.params.role]} ORDER BY id DESC LIMIT 200`));
  });
  api.get('/admin/inquiries', admin, async (_, res) => {
    res.json(await query(`SELECT id,fullname AS name,email,contactno AS phone,message,PostingDate AS received,
      AdminRemark AS remark,COALESCE(IsRead,0) AS seen FROM tblcontactus ORDER BY id DESC`));
  });
  api.patch('/admin/inquiries/:id', admin, async (req, res) => {
    const inquiryId = id(req.params.id);
    if (req.body.remark !== undefined) {
      const [remark] = fields(req.body, ['remark'], 10000);
      await query('UPDATE tblcontactus SET IsRead=1,AdminRemark=? WHERE id=?', [remark, inquiryId]);
    } else {
      await query('UPDATE tblcontactus SET IsRead=1 WHERE id=?', [inquiryId]);
    }
    res.sendStatus(204);
  });
}
