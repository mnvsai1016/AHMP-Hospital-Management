import { api, action, el, form, notice } from './ui.js';
import { adminViews } from './staff.js';

const content = document.querySelector('#content');
const title = document.querySelector('#title');
const status = document.querySelector('#notice');
const nav = document.querySelector('#navigation');
const logout = document.querySelector('#logout');
let user;
let page;
let generation = 0;

const menu = {
  patient: { dashboard: 'Overview', booking: 'Book appointment', appointments: 'Appointments', records: 'Medical history', bed: 'My room', profile: 'Profile', password: 'Password' },
  doctor: { dashboard: 'Overview', appointments: 'Appointments', records: 'Patient records', profile: 'Profile', password: 'Password' },
  admin: { dashboard: 'Overview', appointments: 'Appointments', records: 'Patient records', reports: 'Date reports', specialties: 'Specialties',
    doctors: 'Doctors', users: 'Patient accounts', beds: 'Bed allocation', risk: 'No-show analysis', inquiries: 'Inquiries', logs: 'Login logs', password: 'Password' },
};

function panel(heading, ...nodes) {
  return el('section', { class: 'panel' }, heading ? el('h2', {}, heading) : undefined, ...nodes);
}

function table(rows, columns, rowActions) {
  if (!rows.length) return el('p', {}, 'No records found.');
  const header = columns.map(([, label]) => el('th', { scope: 'col' }, label));
  if (rowActions) header.push(el('th', { scope: 'col' }, 'Actions'));
  const body = rows.map((row) => {
    const cells = columns.map(([field, , format]) => {
      const value = format ? format(row[field], row) : row[field];
      return el('td', {}, value instanceof Node ? value : String(value ?? '—'));
    });
    if (rowActions) cells.push(el('td', {}, el('div', { class: 'actions' }, ...rowActions(row))));
    return el('tr', {}, ...cells);
  });
  return el('div', { class: 'table-scroll' },
    el('table', {}, el('thead', {}, el('tr', {}, ...header)), el('tbody', {}, ...body)));
}

function detail(row) {
  return el('dl', {}, ...Object.entries(row).map(([key, value]) =>
    el('div', {}, el('dt', {}, key), el('dd', {}, String(value ?? '—')))));
}

function onAction(label, run, secondary) {
  return action(label, async () => {
    try { await run(); } catch (error) { notice(status, error.message, true); }
  }, secondary);
}

async function changed(path, method, data, message = 'Changes saved.') {
  await api(path, method, data);
  await render();
  notice(status, message);
}

function modal(heading, ...children) {
  const dialog = el('dialog', {}, el('h2', {}, heading), ...children);
  dialog.append(action('Close', () => dialog.close(), true));
  dialog.addEventListener('close', () => dialog.remove());
  document.body.append(dialog);
  dialog.showModal();
  return dialog;
}

const appointmentColumns = [
  ['date', 'Date'], ['time', 'Time'], ['patient', 'Patient'], ['doctor', 'Doctor'],
  ['specialty', 'Specialty'], ['fee', 'Fee'], ['status', 'Status'],
];
const recordColumns = [['name', 'Patient'], ['email', 'Email'], ['phone', 'Contact'], ['doctor', 'Doctor'], ['created', 'Created']];
const recordForm = [
  ['PatientName', 'Full name'], ['PatientContno', 'Phone', 'tel'], ['PatientEmail', 'Email', 'email'],
  ['PatientGender', 'Gender'], ['PatientAdd', 'Address', 'textarea'], ['PatientAge', 'Age', 'number'],
  ['PatientMedhis', 'Medical history', 'textarea'],
];
const recordDefaults = (row) => Object.fromEntries(recordForm.map(([name], index) => [
  name, row[['name', 'phone', 'email', 'gender', 'address', 'age', 'history'][index]],
]));

async function recordDetail(id) {
  const { record, visits } = await api(`/records/${id}`);
  const readout = detail({ Email: record.email, Phone: record.phone, Gender: record.gender, Age: record.age,
    Address: record.address, 'Medical history': record.history, Doctor: record.doctor });
  const history = table(visits, [['date', 'Date'], ['pressure', 'Blood pressure'], ['sugar', 'Blood sugar'],
    ['weight', 'Weight'], ['temperature', 'Temperature'], ['prescription', 'Prescription']]);
  const nodes = [readout, panel('Visit history', history)];
  if (user.role === 'doctor') {
    nodes.push(panel('Record a visit', form([
      ['pressure', 'Blood pressure'], ['sugar', 'Blood sugar'], ['weight', 'Weight'],
      ['temperature', 'Temperature'], ['prescription', 'Prescription', 'textarea'],
    ], 'Save visit', async (values) => {
      await api(`/records/${id}/visits`, 'POST', values);
      dialog.close();
      await recordDetail(id);
    })));
  }
  const dialog = modal(record.name, ...nodes);
}

function recordTable(rows) {
  return table(rows, recordColumns, (row) => [
    onAction('View', () => recordDetail(row.id)),
    user.role === 'doctor' ? onAction('Edit', () => {
      const dialog = modal('Edit patient', form(recordForm, 'Save patient', async (values) => {
        await changed(`/records/${row.id}`, 'PATCH', values);
        dialog.close();
      }, recordDefaults(row)));
    }, true) : undefined,
  ]);
}

const views = {
  async dashboard() {
    const [appointments, records, alerts, overview] = await Promise.all([
      api('/appointments'), api('/records'),
      user.role === 'patient' ? api('/alerts') : user.role === 'doctor' ? api('/doctor/alerts') : [],
      user.role === 'admin' ? api('/admin/overview') : null,
    ]);
    const cards = [
      ['Appointments', appointments.length], ['Scheduled', appointments.filter((row) => row.status === 'Scheduled').length],
      ['Patient records', records.length],
    ];
    if (overview) cards.push(['Patient accounts', overview.patients], ['Doctors', overview.doctors],
      ['Unread inquiries', overview.inquiries], ['Unread portal alerts', overview.alerts]);
    const alertsList = alerts.map((alert) => panel(alert.title, el('p', {}, alert.message),
      user.role === 'patient' ? onAction(alert.type === 'APPOINTMENT_REMINDER' ? 'Confirm attendance' : 'Mark as read',
        () => changed(`/alerts/${alert.id}/read`, 'POST', {}, 'Notification updated.')) : undefined));
    return [
      el('p', {}, `Welcome, ${user.name}.`),
      el('div', { class: 'grid' }, ...cards.map(([label, count]) => panel(null, label, el('strong', { class: 'metric' }, String(count))))),
      ...alertsList,
      panel('Recent appointments', table(appointments.slice(0, 5), appointmentColumns)),
    ];
  },
  async appointments() {
    const rows = await api('/appointments');
    return [panel(null, table(rows, appointmentColumns, user.role === 'admin' ? undefined : (row) => {
      const actions = [];
      const past = row.date < new Intl.DateTimeFormat('sv-SE').format(new Date());
      if (row.status === 'Scheduled') actions.push(onAction('Cancel', async () => {
        if (confirm('Cancel this appointment?')) await changed(`/appointments/${row.id}/cancel`, 'POST', {}, 'Appointment cancelled.');
      }, true));
      if (user.role === 'doctor' && (past || row.date === new Intl.DateTimeFormat('sv-SE').format(new Date()))
        && ['Scheduled', 'Completed', 'No-show'].includes(row.status)) {
        actions.push(onAction('Record outcome', () => {
          const dialog = modal('Appointment outcome', form([['outcome', 'Outcome', 'select', [['Completed', 'Completed'], ['No-show', 'No-show']]]],
            'Save outcome', async (values) => {
              await changed(`/appointments/${row.id}/outcome`, 'POST', values);
              dialog.close();
            }));
        }));
      }
      return actions;
    }))];
  },
  async booking() {
    const doctors = await api('/directory');
    const booking = form([
      ['specialty', 'Specialty', 'select', [...new Set(doctors.map((d) => d.specialty).filter(Boolean))].sort().map((value) => [value, value])],
      ['doctorId', 'Doctor', 'select'], ['date', 'Appointment date', 'date'], ['time', 'Appointment time', 'time'],
    ], 'Book appointment', async (values) => {
      await api('/appointments', 'POST', values);
      location.hash = 'appointments';
    });
    const specialty = booking.elements.specialty;
    const doctor = booking.elements.doctorId;
    specialty.addEventListener('change', () => {
      doctor.replaceChildren(el('option', { value: '' }, 'Select…'), ...doctors.filter((row) => row.specialty === specialty.value)
        .map((row) => el('option', { value: row.id }, `${row.name} · ₹${row.fee}`)));
    });
    return [panel(null, booking)];
  },
  async records() {
    const results = panel(null, recordTable(await api('/records')));
    const search = form([['q', 'Search by name, email or phone']], 'Search', async ({ q }) => {
      results.replaceChildren(recordTable(await api(`/records?${new URLSearchParams({ q })}`)));
    });
    const controls = [search];
    if (user.role === 'doctor') controls.push(onAction('Add patient record', () => {
      const dialog = modal('Add patient record', form(recordForm, 'Add patient', async (values) => {
        await changed('/records', 'POST', values, 'Patient record added.');
        dialog.close();
      }));
    }));
    return [panel(null, ...controls), results];
  },
  reports() {
    const results = panel('Results', el('p', {}, 'Choose a date range.'));
    return [panel(null, form([['from', 'From', 'date'], ['to', 'To', 'date']], 'Run report', async (values) => {
      results.replaceChildren(el('h2', {}, 'Results'), recordTable(await api(`/records?${new URLSearchParams(values)}`)));
    })), results];
  },
  async bed() {
    const [bed, stays] = await Promise.all([api('/my-bed'), api('/my-bed/history')]);
    return [bed ? panel(bed.ward, detail({ Room: bed.room, Bed: bed.bed, Floor: bed.floor, 'Ward classification': bed.type,
      'Daily rate': `$${bed.rate}`, Admitted: bed.admitted, 'Days admitted': bed.days,
      'Estimated bed charge': `$${(Number(bed.rate) * Number(bed.days)).toFixed(2)}`,
      'Attending physician': bed.doctor, Notes: bed.notes, Ward: bed.description, 'Nurse duty station': 'Extension 304 or bedside call bell' }))
      : panel(null, el('p', {}, 'You have no active bed allocation.')),
    panel('Admission history', table(stays, [['ward', 'Ward'], ['room', 'Room'], ['bed', 'Bed'], ['admitted', 'Admitted'],
      ['discharged', 'Discharged'], ['status', 'Status'], ['doctor', 'Attending physician']]))];
  },
  async profile() {
    const profile = await api('/profile');
    const fields = [['name', 'Full name'], ['address', 'Address']];
    if (user.role === 'patient') fields.push(['city', 'City'], ['gender', 'Gender']);
    else fields.push(['phone', 'Contact number', 'tel'], ['fee', 'Consultation fee'],
      ['specialty', 'Specialty', 'select', profile.specialties.map((value) => [value, value])]);
    const sections = [panel('Contact details', el('p', {}, profile.email), form(fields, 'Save profile',
      (values) => changed('/profile', 'PATCH', values), profile))];
    if (user.role === 'patient') sections.push(panel('Change email', form([
      ['email', 'New email', 'email'], ['currentPassword', 'Current password', 'password'],
    ], 'Change email', (values) => changed('/auth/email', 'POST', values, 'Email updated.'))));
    return sections;
  },
  password() {
    return [panel(null, form([['currentPassword', 'Current password', 'password'], ['password', 'New password', 'password']],
      'Change password', (values) => changed('/auth/password', 'POST', values, 'Password updated.')))];
  },
  ...adminViews({ panel, table, detail, onAction, changed, modal, status }),
};

async function render() {
  const active = ++generation;
  const items = menu[user.role];
  const requested = location.hash.slice(1);
  const previousPage = page;
  page = Object.hasOwn(items, requested) ? requested : 'dashboard';
  const sectionChanged = previousPage !== page;
  if (sectionChanged) {
    title.textContent = items[page];
    nav.replaceChildren(...Object.entries(items).map(([key, label]) =>
      el('a', { href: `#${key}`, 'aria-current': key === page ? 'page' : undefined }, label)));
    if (previousPage) title.focus();
  }
  notice(status, `Loading ${items[page].toLowerCase()}…`);
  content.replaceChildren();
  try {
    const view = await views[page]();
    if (active !== generation) return;
    content.replaceChildren(el('div', { class: sectionChanged ? 'page-enter' : undefined }, ...view));
    notice(status, '');
  } catch (error) {
    if (active !== generation) return;
    if (error.status === 401) location.replace(page === 'booking' ? '/login.html?role=patient&next=booking' : `/login.html?role=${user.role}`);
    else notice(status, error.message, true);
  }
}

try {
  user = await api('/auth/session');
  document.querySelector('#account').textContent = user.name;
  logout.hidden = false;
  logout.addEventListener('click', async () => {
    try { await api('/auth/logout', 'POST'); }
    catch (error) {
      if (error.status !== 401) return notice(status, error.message, true);
    }
    location.replace(`/login.html?role=${user.role}`);
  });
  window.addEventListener('hashchange', render);
  await render();
} catch (error) {
  if (error.status === 401) location.replace(location.hash === '#booking' ? '/login.html?role=patient&next=booking' : '/login.html');
  else notice(status, error.message, true);
}
