import { one, query, transaction } from './db.js';
import { protect } from './auth.js';
import { date, email, fail, fields, hospitalDateTime, id, money, phone, time } from './http.js';
import { EventEmitter } from 'node:events';

// Only publish a change notification after the booking transaction commits.
const scheduleChanges = new EventEmitter();
scheduleChanges.setMaxListeners(0);

const appointmentSelect = `SELECT a.id, a.doctorSpecialization AS specialty, a.appointmentDate AS date,
  a.appointmentTime AS time, COALESCE(i.amount,a.consultancyFees) AS fee, i.appointment_id AS invoiceId,
  d.doctorName AS doctor, u.fullName AS patient,
  CASE WHEN a.userStatus=0 THEN 'Cancelled by patient' WHEN a.doctorStatus=0 THEN 'Cancelled by doctor'
  ELSE COALESCE(o.outcome,'Scheduled') END AS status
  FROM appointment a LEFT JOIN doctors d ON d.id=a.doctorId LEFT JOIN users u ON u.id=a.userId
  LEFT JOIN app_invoices i ON i.appointment_id=a.id
  LEFT JOIN app_appointment_outcomes o ON o.appointment_id=a.id`;
const caseFields = ['PatientName', 'PatientContno', 'PatientEmail', 'PatientGender', 'PatientAdd', 'PatientAge', 'PatientMedhis'];
const recordsSelect = `SELECT p.ID AS id, p.PatientName AS name, p.PatientContno AS phone,
  p.PatientEmail AS email, p.PatientGender AS gender, p.PatientAdd AS address, p.PatientAge AS age,
  p.PatientMedhis AS history, p.CreationDate AS created, d.doctorName AS doctor
  FROM tblpatient p LEFT JOIN doctors d ON d.id=p.Docid`;

function caseFilter(user) {
  if (user.role === 'doctor') return ['p.Docid=?', [user.id]];
  if (user.role === 'patient') return ['EXISTS (SELECT 1 FROM app_record_owners r WHERE r.record_id=p.ID AND r.account_id=?)', [user.id]];
  return ['1=1', []];
}

function caseValues(body) {
  const [name, contact, addressEmail, gender, address, age, history] = fields(body, caseFields, 5000);
  if (name.length > 200 || addressEmail.length > 200 || gender.length > 50 || !/^\d{1,3}$/.test(age) || Number(age) > 130) {
    fail(400, 'Check the patient name, email, gender and age.');
  }
  return [name, phone(contact), email(addressEmail), gender, address, Number(age), history];
}

export function normalizeTime(value) {
  const match = /^(\d{1,2}):(\d{2})(?::\d{2})?\s*(AM|PM)?$/i.exec(value?.trim());
  if (!match) return '';
  const [, rawHour, minutes, period] = match;
  const hour = period ? Number(rawHour) % 12 + (period.toUpperCase() === 'PM' ? 12 : 0) : Number(rawHour);
  return `${String(hour).padStart(2, '0')}:${minutes}`;
}

export function careRoutes(api) {
  api.get('/availability/events', protect('patient'), (req, res) => {
    const key = id(req.query.doctorId) + '/' + date(req.query.date);
    res.set({ 'Content-Type': 'text/event-stream', 'X-Accel-Buffering': 'no' });
    res.flushHeaders();
    const notify = () => res.write('data: changed\n\n');
    scheduleChanges.on(key, notify);
    notify();
    // Reconnect periodically to recheck the session and recover dropped streams.
    const expiry = setTimeout(() => res.end(), 60000);
    res.on('close', () => {
      clearTimeout(expiry);
      scheduleChanges.off(key, notify);
    });
  });
  api.get('/availability', protect('patient'), async (req, res) => {
    const doctorId = id(req.query.doctorId);
    const day = date(req.query.date);
    const rows = await query(`SELECT appointmentTime FROM appointment
      WHERE doctorId=? AND appointmentDate=? AND userStatus=1 AND doctorStatus=1`, [doctorId, day]);
    res.json({ booked: [...new Set(rows.map(row => normalizeTime(row.appointmentTime)).filter(Boolean))].sort(),
      hospitalTime: hospitalDateTime() });
  });
  api.get('/appointments/:id/invoice', protect('patient', 'admin'), async (req, res) => {
    const args = [id(req.params.id)];
    const patient = req.user.role === 'patient';
    if (patient) args.push(req.user.id);
    const invoice = await one(`SELECT i.appointment_id AS number,i.patient_name AS patient,
      i.doctor_name AS doctor,i.amount,i.issued_at AS issued,a.appointmentDate AS visit,
      CASE WHEN a.userStatus=0 OR a.doctorStatus=0 THEN 'Void'
        WHEN i.amount IS NULL THEN 'Fee pending' ELSE 'Issued' END AS status
      FROM app_invoices i JOIN appointment a ON a.id=i.appointment_id
      WHERE a.id=? ${patient ? 'AND a.userId=?' : ''}`, args);
    if (!invoice) fail(404, 'Invoice unavailable for this appointment.');
    res.json(invoice);
  });
  api.get('/appointments', protect(), async (req, res) => {
    const scope = { patient: 'WHERE a.userId=?', doctor: 'WHERE a.doctorId=?', admin: '' };
    res.json(await query(`${appointmentSelect} ${scope[req.user.role]} ORDER BY a.appointmentDate DESC,a.id DESC`,
      req.user.role === 'admin' ? [] : [req.user.id]));
  });
  api.get('/directory', protect(), async (_, res) => {
    res.json(await query('SELECT id,doctorName AS name,specilization AS specialty,docFees AS fee FROM doctors ORDER BY doctorName'));
  });
  api.post('/appointments', protect('patient'), async (req, res) => {
    const doctorId = id(req.body.doctorId);
    const day = date(req.body.date);
    const slot = time(req.body.time);
    if (`${day}T${slot}` <= hospitalDateTime()) fail(400, 'Choose an appointment in the future.');
    await transaction(async (connection) => {
      const patient = await one('SELECT id FROM users WHERE id=? FOR UPDATE', [req.user.id], connection);
      if (!patient) fail(404, 'Patient not found.');
      const doctor = await one('SELECT doctorName,specilization,docFees FROM doctors WHERE id=? FOR UPDATE', [doctorId], connection);
      if (!doctor) fail(404, 'Doctor not found.');
      const slots = await query(`SELECT appointmentTime FROM appointment
        WHERE doctorId=? AND appointmentDate=? AND userStatus=1 AND doctorStatus=1`, [doctorId, day], connection);
      if (slots.some((item) => normalizeTime(item.appointmentTime) === slot)) fail(409, 'That time is already booked.');
      const visits = await query(`SELECT appointmentTime FROM appointment
        WHERE userId=? AND appointmentDate=? AND userStatus=1 AND doctorStatus=1`, [patient.id, day], connection);
      if (visits.some(item => normalizeTime(item.appointmentTime) === slot)) fail(409, 'You already have an appointment at this time.');
      if (`${day}T${slot}` <= hospitalDateTime()) fail(400, 'Choose an appointment in the future.');
      const amount = doctor.docFees == null || doctor.docFees === '' ? null : money(String(doctor.docFees));
      const booked = await query(`INSERT INTO appointment (doctorSpecialization,doctorId,userId,consultancyFees,
        appointmentDate,appointmentTime,userStatus,doctorStatus) VALUES (?,?,?,?,?,?,1,1)`,
      [doctor.specilization, doctorId, req.user.id, amount, day, slot], connection);
      await query(`INSERT INTO app_invoices (appointment_id,patient_name,doctor_name,amount)
        VALUES (?,?,?,?)`, [booked.insertId, req.user.name, doctor.doctorName, amount], connection);
    });
    scheduleChanges.emit(doctorId + '/' + day);
    res.sendStatus(201);
  });
  api.post('/appointments/:id/cancel', protect('patient', 'doctor'), async (req, res) => {
    const patient = req.user.role === 'patient';
    const appointmentId = id(req.params.id);
    const cancelled = await transaction(async connection => {
      const result = await query(`UPDATE appointment a SET ${patient ? 'userStatus' : 'doctorStatus'}=0
        WHERE a.id=? AND ${patient ? 'userId' : 'doctorId'}=? AND userStatus=1 AND doctorStatus=1
        AND NOT EXISTS (SELECT 1 FROM app_appointment_outcomes o WHERE o.appointment_id=a.id)`,
      [appointmentId, req.user.id], connection);
      if (!result.affectedRows) fail(404, 'Active appointment not found.');
      return one('SELECT doctorId,appointmentDate FROM appointment WHERE id=?', [appointmentId], connection);
    });
    scheduleChanges.emit(cancelled.doctorId + '/' + cancelled.appointmentDate);
    res.sendStatus(204);
  });
  api.post('/appointments/:id/outcome', protect('doctor'), async (req, res) => {
    const [outcome] = fields(req.body, ['outcome']);
    if (!['Completed', 'No-show'].includes(outcome)) fail(400, 'Choose an appointment outcome.');
    await transaction(async (connection) => {
      const appt = await one(`SELECT id,appointmentDate,appointmentTime FROM appointment
        WHERE id=? AND doctorId=? AND userStatus=1 AND doctorStatus=1 FOR UPDATE`, [id(req.params.id), req.user.id], connection);
      if (!appt) fail(404, 'Active appointment not found.');
      if (`${appt.appointmentDate}T${normalizeTime(appt.appointmentTime)}` > hospitalDateTime()) fail(400, 'This appointment is still upcoming.');
      await query('INSERT INTO app_appointment_outcomes VALUES (?,?) ON DUPLICATE KEY UPDATE outcome=?',
        [appt.id, outcome, outcome], connection);
    });
    res.sendStatus(204);
  });
  api.get('/profile', protect('patient', 'doctor'), async (req, res) => {
    const sql = req.user.role === 'patient'
      ? 'SELECT fullName AS name,address,city,gender,email FROM users WHERE id=?'
      : 'SELECT doctorName AS name,address,specilization AS specialty,docFees AS fee,contactno AS phone,docEmail AS email FROM doctors WHERE id=?';
    const profile = await one(sql, [req.user.id]);
    if (req.user.role === 'doctor') {
      profile.specialties = (await query('SELECT DISTINCT specilization AS name FROM doctorspecilization ORDER BY specilization')).map((row) => row.name);
    }
    res.json(profile);
  });
  api.patch('/profile', protect('patient', 'doctor'), async (req, res) => {
    const [name, address] = fields(req.body, ['name', 'address']);
    if (req.user.role === 'patient') {
      const [city, gender] = fields(req.body, ['city', 'gender']);
      await query('UPDATE users SET fullName=?,address=?,city=?,gender=? WHERE id=?', [name, address, city, gender, req.user.id]);
    } else {
      const [contact, specialty, fee] = fields(req.body, ['phone', 'specialty', 'fee']);
      if (!await one('SELECT id FROM doctorspecilization WHERE specilization=?', [specialty])) fail(400, 'Choose an existing specialty.');
      await query('UPDATE doctors SET doctorName=?,address=?,contactno=?,specilization=?,docFees=? WHERE id=?',
        [name, address, phone(contact), specialty, money(fee), req.user.id]);
    }
    res.sendStatus(204);
  });
  api.get('/records', protect(), async (req, res) => {
    const [where, args] = caseFilter(req.user);
    let filter = where;
    if (req.query.q) {
      const [search] = fields(req.query, ['q']);
      filter += ' AND (p.PatientName LIKE ? OR p.PatientContno LIKE ? OR p.PatientEmail LIKE ?)';
      args.push(...Array(3).fill(`%${search}%`));
    }
    if (req.query.from || req.query.to) {
      if (req.user.role !== 'admin') fail(403, 'Reports require an administrator.');
      const from = date(req.query.from);
      const to = date(req.query.to);
      if (from > to) fail(400, 'The end date must be on or after the start date.');
      filter += ' AND DATE(p.CreationDate) BETWEEN ? AND ?';
      args.push(from, to);
    }
    res.json(await query(`${recordsSelect} WHERE ${filter} ORDER BY p.ID DESC`, args));
  });
  api.get('/records/:id', protect(), async (req, res) => {
    const [where, args] = caseFilter(req.user);
    const record = await one(`${recordsSelect} WHERE ${where} AND p.ID=?`, [...args, id(req.params.id)]);
    if (!record) fail(404, 'Medical record not found.');
    const visits = await query(`SELECT CreationDate AS date,BloodPressure AS pressure,BloodSugar AS sugar,
      Weight AS weight,Temperature AS temperature,MedicalPres AS prescription
      FROM tblmedicalhistory WHERE PatientID=? ORDER BY ID DESC`, [record.id]);
    res.json({ record, visits });
  });
  api.post('/records', protect('doctor'), async (req, res) => {
    const values = caseValues(req.body);
    await transaction(async (connection) => {
      const result = await query(`INSERT INTO tblpatient (Docid,${caseFields.join(',')}) VALUES (?,?,?,?,?,?,?,?)`,
        [req.user.id, ...values], connection);
      const owners = await query('SELECT id FROM users WHERE email=? LIMIT 2', [values[2]], connection);
      await query('INSERT INTO app_record_owners VALUES (?,?)', [result.insertId, owners.length === 1 ? owners[0].id : null], connection);
    });
    res.sendStatus(201);
  });
  api.patch('/records/:id', protect('doctor'), async (req, res) => {
    const result = await query(`UPDATE tblpatient SET ${caseFields.map((field) => `${field}=?`).join(',')}
      WHERE ID=? AND Docid=?`, [...caseValues(req.body), id(req.params.id), req.user.id]);
    if (!result.affectedRows) fail(404, 'Medical record not found.');
    res.sendStatus(204);
  });
  api.post('/records/:id/visits', protect('doctor'), async (req, res) => {
    const [pressure, sugar, weight, temperature] = fields(req.body, ['pressure', 'sugar', 'weight', 'temperature'], 100);
    const [prescription] = fields(req.body, ['prescription'], 10000);
    const result = await query(`INSERT INTO tblmedicalhistory (PatientID,BloodPressure,BloodSugar,Weight,Temperature,MedicalPres)
      SELECT ID,?,?,?,?,? FROM tblpatient WHERE ID=? AND Docid=?`,
    [pressure, sugar, weight, temperature, prescription, id(req.params.id), req.user.id]);
    if (!result.affectedRows) fail(404, 'Medical record not found.');
    res.sendStatus(201);
  });
}
