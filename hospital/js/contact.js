import { api, el, form, notice } from './ui.js';

const status = el('p', { role: 'status' });
document.querySelector('#contact-form').append(form([
  ['name', 'Full name'], ['email', 'Email', 'email'], ['phone', 'Phone', 'tel'], ['message', 'Message', 'textarea'],
], 'Send inquiry', async (values, node) => {
  await api('/contact', 'POST', values);
  node.reset();
  notice(status, 'Your inquiry has been sent to the hospital desk.');
}, {}, status));
