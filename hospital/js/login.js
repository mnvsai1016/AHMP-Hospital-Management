import { api, el, form, notice } from './ui.js';

const params = new URLSearchParams(location.search);
const names = { patient: 'Patient', doctor: 'Doctor', admin: 'Administrator' };
const role = Object.hasOwn(names, params.get('role')) ? params.get('role') : 'patient';
const mode = params.get('mode');
const title = document.querySelector('#title');
const area = document.querySelector('#auth-form');
const links = document.querySelector('#auth-links');
const status = document.querySelector('#notice');
const bookingRequested = role === 'patient' && params.get('next') === 'booking';
const loginPath = `?role=${role}${bookingRequested ? '&next=booking' : ''}`;
const destination = bookingRequested ? '/portal.html#booking' : '/portal.html';
document.querySelector(`[data-role="${role}"]`).setAttribute('aria-current', 'page');

const link = (text, view) => el('a', { href: view ? `${loginPath}&mode=${view}` : loginPath }, text);
const goToLogin = (message, path = loginPath) => {
  sessionStorage.setItem('ahmp-notice', message);
  location.assign(path);
};

async function signIn(login, password) {
  await api('/auth/login', 'POST', { login, password, role });
  location.assign(destination);
}

if (mode === 'register' && role === 'patient') {
  title.textContent = 'Create a patient account';
  area.append(form([
    ['name', 'Full name'], ['email', 'Email', 'email'], ['address', 'Address'],
    ['city', 'City'], ['gender', 'Gender'], ['password', 'Password', 'password'],
  ], bookingRequested ? 'Create account and continue to booking' : 'Create account', async (values) => {
    await api('/auth/register', 'POST', values);
    if (!bookingRequested) return goToLogin('Account created. Sign in to continue.');
    try {
      await signIn(values.email.trim().toLowerCase(), values.password);
    } catch {
      goToLogin('Account created. Sign in to continue to booking.', `${loginPath}&mode=signin`);
    }
  }));
  links.append(link('Back to sign in'));
} else if (mode === 'forgot' && role !== 'admin') {
  title.textContent = 'Reset your password';
  area.append(form([['email', 'Email', 'email']], 'Send reset link', async (values) => {
    await api('/auth/forgot', 'POST', { ...values, role });
    notice(status, 'If the account exists, a reset link will arrive by email.');
  }));
  links.append(link('Back to sign in'));
} else if (mode === 'reset' && role !== 'admin' && params.has('token')) {
  title.textContent = 'Choose a new password';
  area.append(form([['password', 'New password', 'password']], 'Save password', async (values) => {
    await api('/auth/reset', 'POST', { ...values, token: params.get('token') });
    goToLogin('Password updated. Sign in to continue.');
  }));
} else if (bookingRequested && !mode && (await api('/auth/session').catch(() => null))?.role === 'patient') {
  location.replace(destination);
} else {
  title.textContent = bookingRequested ? 'Sign in to book an appointment' : `${names[role]} sign in`;
  area.append(form([
    ['login', role === 'admin' ? 'Username' : 'Email', role === 'admin' ? 'text' : 'email'],
    ['password', 'Password', 'password'],
  ], 'Sign in', ({ login, password }) => signIn(login, password)));
  if (role === 'patient') links.append(link('Create an account', 'register'));
  if (role !== 'admin') links.append(link('Forgot password?', 'forgot'));
  notice(status, sessionStorage.getItem('ahmp-notice') || '');
  sessionStorage.removeItem('ahmp-notice');
}
