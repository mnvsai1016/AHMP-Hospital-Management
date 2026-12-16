import { protect } from './auth.js';
import { normalizeTime } from './care.js';
import { one, query, transaction } from './db.js';
import { fail, fields, hospitalDateTime, id, money } from './http.js';

const admin = protect('admin');
const patient = protect('patient');
const bedsSelect = `SELECT b.id,b.room_number AS room,b.bed_number AS bed,b.daily_rate AS rate,b.bed_status AS status,
  w.ward_name AS ward,w.ward_type AS type,w.floor,w.description,a.id AS allocation,a.patient_name AS patient,
  a.admission_date AS admitted,a.attending_doctor AS doctor,a.diagnosis_notes AS notes,
  GREATEST(1,CEIL(TIMESTAMPDIFF(SECOND,a.admission_date,NOW())/86400)) AS days
  FROM tbl_beds b JOIN tbl_wards w ON w.id=b.ward_id
  LEFT JOIN tbl_bed_allocations a ON a.bed_id=b.id AND a.status='Admitted'`;

function noShowScore(appointment, history) {
  const factors = [];
  let score = 15;
  const missed = Number(history?.missed || 0);
  const completed = Number(history?.completed || 0);
  if (missed) {
    score += Math.min(35, missed * 18);
    factors.push(`${missed} recorded no-show(s)`);
  } else if (completed > 1) {
    score -= 10;
    factors.push(`${completed} completed visits`);
  } else {
    score += 10;
    factors.push('Limited recorded attendance history');
  }
  const lead = Math.round((Date.parse(appointment.date) - Date.parse(appointment.posted.slice(0, 10))) / 86_400_000);
  if (lead > 7) {
    score += lead > 14 ? 22 : 12;
    factors.push(`Booked ${lead} days in advance`);
  } else if (lead >= 0 && lead <= 2) {
    score -= 8;
    factors.push('Recently booked');
  }
  const weekday = new Date(appointment.date).getUTCDay();
  if (weekday === 0 || weekday === 6) {
    score += 10;
    factors.push('Weekend appointment');
  }
  const hour = Number(normalizeTime(appointment.time).slice(0, 2));
  if (hour < 9 || hour >= 17) {
    score += hour < 9 ? 8 : 9;
    factors.push(hour < 9 ? 'Early morning slot' : 'Late afternoon or evening slot');
  }
  if (/dentist|homeopath|dermatologist/i.test(appointment.department)) {
    score += 6;
    factors.push('Elective outpatient specialty');
  }
  score = Math.min(95, Math.max(5, score));
  const level = score >= 61 ? 'High Risk' : score >= 31 ? 'Moderate Risk' : 'Low Risk';
  const recommendation = score >= 61 ? 'Send a reminder and follow up by phone.'
    : score >= 31 ? 'Send a reminder and request confirmation.' : 'Use the standard appointment reminder.';
  return [score, level, factors.join('; '), recommendation];
}

export function operationsRoutes(api) {
  api.get('/admin/beds', admin, async (_, res) => {
    const [beds, wards] = await Promise.all([
      query(`${bedsSelect} ORDER BY w.ward_name,b.room_number,b.bed_number`),
      query('SELECT id,ward_name AS name FROM tbl_wards ORDER BY ward_name'),
    ]);
    res.json({ beds, wards });
  });
  api.post('/admin/beds', admin, async (req, res) => {
    const [room, bed, rate] = fields(req.body, ['room', 'bed', 'rate'], 50);
    await query('INSERT INTO tbl_beds (ward_id,room_number,bed_number,daily_rate) VALUES (?,?,?,?)',
      [id(req.body.wardId), room, bed, money(rate)]);
    res.sendStatus(201);
  });
  api.post('/admin/beds/:id/admit', admin, async (req, res) => {
    const patientId = id(req.body.patientId);
    const bedId = id(req.params.id);
    const [doctor] = fields(req.body, ['doctor']);
    const notes = String(req.body.notes ?? '').slice(0, 5000);
    await transaction(async (connection) => {
      const account = await one('SELECT fullName FROM users WHERE id=? FOR UPDATE', [patientId], connection);
      if (!account) fail(404, 'Patient not found.');
      if (await one("SELECT id FROM tbl_bed_allocations WHERE patient_id=? AND status='Admitted'", [patientId], connection)) fail(409, 'This patient already has an active admission.');
      const bed = await one('SELECT * FROM tbl_beds WHERE id=? FOR UPDATE', [bedId], connection);
      if (!bed || bed.bed_status !== 'Available') fail(409, 'That bed is unavailable.');
      await query(`INSERT INTO tbl_bed_allocations (bed_id,patient_id,patient_name,admission_date,diagnosis_notes,attending_doctor)
        VALUES (?,?,?,NOW(),?,?)`, [bedId, patientId, account.fullName, notes, doctor], connection);
      await query("UPDATE tbl_beds SET bed_status='Occupied' WHERE id=?", [bedId], connection);
      await query(`INSERT INTO tbl_alerts (patient_id,alert_type,title,message) VALUES (?,'BED_ALLOCATION',?,?)`,
        [patientId, 'Inpatient room allocated', `Room ${bed.room_number}, bed ${bed.bed_number}. Attending physician: ${doctor}.`], connection);
    });
    res.sendStatus(201);
  });
  api.post('/admin/beds/:id/discharge', admin, async (req, res) => {
    const bedId = id(req.params.id);
    await transaction(async (connection) => {
      const bed = await one('SELECT id FROM tbl_beds WHERE id=? FOR UPDATE', [bedId], connection);
      if (!bed) fail(404, 'Bed not found.');
      const result = await query(`UPDATE tbl_bed_allocations SET status='Discharged',discharge_date=NOW()
        WHERE id=? AND bed_id=? AND status='Admitted'`, [id(req.body.allocationId), bedId], connection);
      if (!result.affectedRows) fail(404, 'Active admission not found.');
      const active = await one("SELECT id FROM tbl_bed_allocations WHERE bed_id=? AND status='Admitted'", [bedId], connection);
      if (!active) await query("UPDATE tbl_beds SET bed_status='Available' WHERE id=?", [bedId], connection);
    });
    res.sendStatus(204);
  });
  api.get('/my-bed', patient, async (req, res) => {
    res.json(await one(`${bedsSelect} WHERE a.patient_id=? ORDER BY a.admission_date DESC LIMIT 1`, [req.user.id]) ?? null);
  });
  api.get('/my-bed/history', patient, async (req, res) => {
    res.json(await query(`SELECT w.ward_name AS ward,b.room_number AS room,b.bed_number AS bed,
      a.admission_date AS admitted,a.discharge_date AS discharged,a.status,a.attending_doctor AS doctor
      FROM tbl_bed_allocations a JOIN tbl_beds b ON b.id=a.bed_id JOIN tbl_wards w ON w.id=b.ward_id
      WHERE a.patient_id=? ORDER BY a.admission_date DESC`, [req.user.id]));
  });
  api.get('/doctor/alerts', protect('doctor'), async (req, res) => {
    res.json(await query(`SELECT title,message FROM tbl_alerts WHERE doctor_id=?
      OR (doctor_id=0 AND patient_id IS NULL) ORDER BY id DESC LIMIT 2`, [req.user.id]));
  });
  api.get('/alerts', patient, async (req, res) => {
    res.json(await query(`SELECT a.id,a.title,a.message,a.alert_type AS type,a.created_at AS date,
      r.appointment_id AS appointmentId FROM tbl_alerts a LEFT JOIN app_reminders r ON r.alert_id=a.id
      WHERE a.patient_id=? AND a.is_read=0 ORDER BY a.id DESC`, [req.user.id]));
  });
  api.post('/alerts/:id/read', patient, async (req, res) => {
    await transaction(async (connection) => {
      const alert = await one(`SELECT a.id,a.alert_type,r.appointment_id FROM tbl_alerts a
        LEFT JOIN app_reminders r ON r.alert_id=a.id WHERE a.id=? AND a.patient_id=? FOR UPDATE`,
      [id(req.params.id), req.user.id], connection);
      if (!alert) fail(404, 'Notification not found.');
      if (alert.appointment_id) {
        await query('UPDATE tbl_noshow_predictions SET patient_confirmed=1 WHERE patient_id=? AND appointment_id=?',
          [req.user.id, alert.appointment_id], connection);
      } else if (alert.alert_type === 'APPOINTMENT_REMINDER') {
        // Old notifications lack appointment IDs. Confirm only when the pending reminder is unambiguous.
        const pending = await query('SELECT appointment_id FROM tbl_noshow_predictions WHERE patient_id=? AND reminder_sent=1 AND patient_confirmed=0',
          [req.user.id], connection);
        if (pending.length === 1) await query('UPDATE tbl_noshow_predictions SET patient_confirmed=1 WHERE appointment_id=?', [pending[0].appointment_id], connection);
      }
      await query('UPDATE tbl_alerts SET is_read=1 WHERE id=?', [alert.id], connection);
    });
    res.sendStatus(204);
  });
  api.get('/admin/risk', admin, async (_, res) => {
    res.json(await query(`SELECT p.appointment_id AS id,p.patient_name AS patient,p.doctor_name AS doctor,
      p.department,p.appointment_date AS date,p.appointment_time AS time,p.risk_score AS score,
      p.risk_level AS risk,p.contributing_factors AS factors,p.recommendation,
      p.reminder_sent AS reminded,p.patient_confirmed AS confirmed FROM tbl_noshow_predictions p
      JOIN appointment a ON a.id=p.appointment_id WHERE a.userStatus=1 AND a.doctorStatus=1
      AND p.appointment_date>=? ORDER BY p.risk_score DESC`, [hospitalDateTime().slice(0, 10)]));
  });
  api.post('/admin/risk/scan', admin, async (_, res) => {
    const now = hospitalDateTime();
    const [appointments, history] = await Promise.all([
      query(`SELECT a.id,a.userId,u.fullName AS patient,d.doctorName AS doctor,a.doctorSpecialization AS department,
        a.appointmentDate AS date,a.appointmentTime AS time,a.postingDate AS posted FROM appointment a
        JOIN users u ON u.id=a.userId JOIN doctors d ON d.id=a.doctorId
        WHERE a.userStatus=1 AND a.doctorStatus=1 AND a.appointmentDate>=?`, [now.slice(0, 10)]),
      query(`SELECT a.userId,SUM(o.outcome='No-show') AS missed,SUM(o.outcome='Completed') AS completed
        FROM appointment a JOIN app_appointment_outcomes o ON o.appointment_id=a.id
        WHERE a.appointmentDate<=? GROUP BY a.userId`, [now.slice(0, 10)]),
    ]);
    const attendance = new Map(history.map((row) => [row.userId, row]));
    const upcoming = appointments.filter((appt) => `${appt.date}T${normalizeTime(appt.time)}` > now);
    await transaction(async (connection) => {
      for (const appt of upcoming) {
        const score = noShowScore(appt, attendance.get(appt.userId));
        await query(`INSERT INTO tbl_noshow_predictions (appointment_id,patient_id,patient_name,department,doctor_name,
          appointment_date,appointment_time,risk_score,risk_level,contributing_factors,recommendation)
          VALUES (?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE risk_score=?,risk_level=?,contributing_factors=?,recommendation=?`,
        [appt.id, appt.userId, appt.patient, appt.department || 'General Medicine', appt.doctor, appt.date, appt.time, ...score, ...score], connection);
      }
    });
    res.json({ scanned: upcoming.length });
  });
  api.post('/admin/risk/reminders', admin, async (req, res) => {
    const selected = req.body.appointmentId === undefined ? null : id(req.body.appointmentId);
    const now = hospitalDateTime();
    const count = await transaction(async (connection) => {
      const pending = await query(`SELECT p.* FROM tbl_noshow_predictions p JOIN appointment a ON a.id=p.appointment_id
        WHERE p.reminder_sent=0 AND a.userStatus=1 AND a.doctorStatus=1 AND p.appointment_date>=?
        AND ${selected ? 'p.appointment_id=?' : 'p.risk_score>=31'} ORDER BY p.appointment_id FOR UPDATE`,
      selected ? [now.slice(0, 10), selected] : [now.slice(0, 10)], connection);
      let sent = 0;
      for (const row of pending) {
        if (`${row.appointment_date}T${normalizeTime(row.appointment_time)}` <= now) continue;
        const alert = await query(`INSERT INTO tbl_alerts (patient_id,alert_type,title,message)
          VALUES (?,'APPOINTMENT_REMINDER','Appointment reminder',?)`,
        [row.patient_id, `Please confirm your visit with ${row.doctor_name} on ${row.appointment_date} at ${row.appointment_time}.`], connection);
        await query('INSERT INTO app_reminders VALUES (?,?)', [alert.insertId, row.appointment_id], connection);
        await query('UPDATE tbl_noshow_predictions SET reminder_sent=1 WHERE appointment_id=?', [row.appointment_id], connection);
        sent += 1;
      }
      return sent;
    });
    res.json({ sent: count });
  });
}
