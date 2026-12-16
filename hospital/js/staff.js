import { api, el, form, notice } from './ui.js';

export function adminViews({ panel, table, detail, onAction, changed, modal, status }) {
  function edit(label, spec, path, method, defaults) {
    const dialog = modal(label, form(spec, 'Save', async (values) => {
      await changed(path, method, values);
      dialog.close();
    }, defaults));
  }

  function remove(path, message) {
    return onAction('Delete', async () => {
      if (confirm(message)) await changed(path, 'DELETE');
    }, true);
  }

  return {
    async specialties() {
      const rows = await api('/admin/specialties');
      const spec = [['specialty', 'Specialty name']];
      return [panel(null, onAction('Add specialty', () => edit('Add specialty', spec, '/admin/specialties', 'POST'))),
        panel(null, table(rows, [['specialty', 'Specialty']], (row) => [
          onAction('Edit', () => edit('Edit specialty', spec, `/admin/specialties/${row.id}`, 'PATCH', row)),
          remove(`/admin/specialties/${row.id}`, `Delete ${row.specialty}?`),
        ]))];
    },
    async doctors() {
      const [doctors, specialties] = await Promise.all([api('/admin/doctors'), api('/admin/specialties')]);
      const spec = [['name', 'Full name'], ['email', 'Email', 'email'], ['phone', 'Contact number', 'tel'],
        ['address', 'Address'], ['fee', 'Consultation fee'], ['specialty', 'Specialty', 'select', specialties.map((row) => [row.specialty, row.specialty])]];
      return [panel(null, onAction('Add doctor', () => edit('Add doctor',
        [...spec, ['password', 'Initial password', 'password']], '/admin/doctors', 'POST'))),
      panel(null, table(doctors, [['name', 'Doctor'], ['specialty', 'Specialty'], ['email', 'Email'], ['phone', 'Phone'], ['fee', 'Fee']],
        (row) => [
          onAction('Edit', () => edit('Edit doctor', spec, `/admin/doctors/${row.id}`, 'PATCH', row)),
          remove(`/admin/doctors/${row.id}`, `Delete the account for ${row.name}?`),
        ]))];
    },
    async users() {
      return [panel(null, table(await api('/admin/users'),
        [['name', 'Name'], ['email', 'Email'], ['gender', 'Gender'], ['address', 'Address'], ['city', 'City'], ['registered', 'Registered']],
        (row) => [remove(`/admin/users/${row.id}`, `Delete the account for ${row.name}?`)]))];
    },
    async beds() {
      const [{ beds, wards }, users, doctors] = await Promise.all([api('/admin/beds'), api('/admin/users'), api('/directory')]);
      const groups = Map.groupBy(beds, (bed) => bed.ward);
      const buttons = panel(null, onAction('Add bed', () => edit('Add bed', [
        ['wardId', 'Ward', 'select', wards.map((ward) => [ward.id, ward.name])],
        ['room', 'Room number'], ['bed', 'Bed number'], ['rate', 'Daily rate'],
      ], '/admin/beds', 'POST')));
      const totals = ['Available', 'Occupied', 'Maintenance'].map((label) => panel(null, label,
        el('strong', { class: 'metric' }, String(beds.filter((bed) => bed.status === label).length))));
      return [el('div', { class: 'grid' }, ...totals), buttons, ...Array.from(groups, ([ward, rows]) =>
        panel(ward, table(rows, [['room', 'Room'], ['bed', 'Bed'], ['status', 'Status', (value) =>
          el('span', { class: `status ${value.toLowerCase()}` }, value)], ['rate', 'Daily rate'], ['patient', 'Patient'], ['admitted', 'Admission']],
        (row) => {
          if (row.allocation) return [onAction('Discharge', async () => {
            if (confirm(`Discharge ${row.patient} and release this bed?`)) {
              await changed(`/admin/beds/${row.id}/discharge`, 'POST', { allocationId: row.allocation }, 'Patient discharged.');
            }
          })];
          if (row.status !== 'Available') return [];
          return [onAction('Admit', () => edit(`Admit patient to ${row.room} / ${row.bed}`, [
            ['patientId', 'Patient', 'select', users.map((user) => [user.id, `${user.name} · ${user.email}`])],
            ['doctor', 'Attending doctor', 'select', doctors.map((doctor) => [doctor.name, doctor.name])],
            ['notes', 'Admission notes', 'optional'],
          ], `/admin/beds/${row.id}/admit`, 'POST'))];
        })))];
    },
    async risk() {
      await api('/admin/risk/scan', 'POST');
      const rows = await api('/admin/risk');
      const controls = [
        onAction('Run analysis', async () => {
          const { scanned } = await api('/admin/risk/scan', 'POST');
          await changedView();
          notice(status, `Analyzed ${scanned} upcoming appointments.`);
        }),
        onAction('Send at-risk reminders', async () => {
          const { sent } = await api('/admin/risk/reminders', 'POST');
          await changedView();
          notice(status, `Sent ${sent} reminders.`);
        }),
      ];
      const metrics = el('div', { class: 'grid' });
      function updateMetrics(data) {
        const average = data.length ? (data.reduce((sum, row) => sum + Number(row.score), 0) / data.length).toFixed(1) : '—';
        metrics.replaceChildren(...[
          ['Appointments analyzed', data.length], ['Average risk score', average],
          ['High risk', data.filter((row) => row.risk === 'High Risk').length],
          ['Reminders sent', data.filter((row) => row.reminded).length],
        ].map(([label, count]) => panel(null, label, el('strong', { class: 'metric' }, String(count)))));
      }
      updateMetrics(rows);
      const container = panel(null, riskTable(rows));
      async function changedView() {
        const current = await api('/admin/risk');
        updateMetrics(current);
        container.replaceChildren(riskTable(current));
      }
      function riskTable(data) {
        return table(data, [
          ['patient', 'Patient'], ['doctor', 'Doctor'], ['date', 'Date'], ['time', 'Time'], ['score', 'Score'],
          ['risk', 'Risk'], ['reminded', 'Reminder', (value) => value ? 'Sent' : 'Pending'],
          ['confirmed', 'Attendance', (value) => value ? 'Confirmed' : 'Pending'],
        ], (row) => [
          onAction('Details', () => modal('Risk analysis', detail({ Factors: row.factors, Recommendation: row.recommendation })), true),
          row.reminded ? undefined : onAction('Send reminder', async () => {
            const { sent } = await api('/admin/risk/reminders', 'POST', { appointmentId: row.id });
            await changedView();
            notice(status, sent ? 'Reminder sent.' : 'No pending reminder for this appointment.');
          }),
        ]);
      }
      return [metrics, panel(null, el('div', { class: 'actions' }, ...controls)), container];
    },
    async inquiries() {
      const rows = await api('/admin/inquiries');
      const columns = [['name', 'Name'], ['email', 'Email'], ['phone', 'Phone'], ['received', 'Received'], ['message', 'Message']];
      const actions = (row) => [onAction('Open', async () => {
        if (!row.seen) await changed(`/admin/inquiries/${row.id}`, 'PATCH', {}, 'Inquiry marked as read.');
        const dialog = modal('Support inquiry', detail({ Sender: row.name, Email: row.email, Message: row.message }),
          form([['remark', 'Administrative remark', 'textarea']], 'Save remark', async (values) => {
            await changed(`/admin/inquiries/${row.id}`, 'PATCH', values);
            dialog.close();
          }, row));
      })];
      return [panel('Unread', table(rows.filter((row) => !row.seen), columns, actions)),
        panel('Read', table(rows.filter((row) => row.seen), columns, actions))];
    },
    async logs() {
      const [patients, doctors] = await Promise.all([api('/admin/logs/patient'), api('/admin/logs/doctor')]);
      const columns = [['username', 'Account'], ['ip', 'IP address'], ['login', 'Sign-in time'], ['logout', 'Sign-out time'],
        ['status', 'Result', (value) => value ? 'Success' : 'Failed']];
      return [panel('Patient sign-ins', table(patients, columns)), panel('Doctor sign-ins', table(doctors, columns))];
    },
  };
}
