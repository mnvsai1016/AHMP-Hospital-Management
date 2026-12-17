import { api, notice } from './ui.js';

const form = document.querySelector('#contact-form');
const status = document.querySelector('#contact-status');
const submit = form.querySelector('button[type="submit"]');

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  submit.disabled = true;
  notice(status, 'Sending inquiry…');
  const { name, email, phone, subject, message } = Object.fromEntries(new FormData(form));
  try {
    await api('/contact', 'POST', { name, email, phone, message: subject.trim() ? `${subject.trim()}\n\n${message}` : message });
    form.reset();
    notice(status, 'Your inquiry has been sent to the hospital desk.');
  } catch (error) {
    notice(status, error.message, true);
  } finally {
    submit.disabled = false;
  }
});
