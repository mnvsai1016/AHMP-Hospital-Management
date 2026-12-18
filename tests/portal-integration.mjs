import assert from 'node:assert/strict';
import { randomUUID } from 'node:crypto';
import { options, db, query } from '../server/db.js';
import { hashPassword } from '../server/auth.js';

// Use only a seeded, disposable local database with its matching API server.
assert.equal(options.host, '127.0.0.1');
assert.match(options.database, /^ahmp_qa_[a-z0-9_]+$/);
const base = 'http://127.0.0.1:' + Number(process.env.PORT || 8019);
const tag = randomUUID();
const password = randomUUID();
async function request(path, cookie = '', data, expected = 200, method) {
  const response = await fetch(base + '/api' + path, {
    method: method || (data === undefined ? 'GET' : 'POST'),
    headers: { Cookie: cookie, 'Content-Type': 'application/json', 'X-AHMP-Request': '1' },
    body: data === undefined ? undefined : JSON.stringify(data),
  });
  if (expected !== null) assert.equal(response.status, expected, path + ' ' + response.status);
  return response;
}
async function login(role, login) {
  const response = await request('/auth/login', '', { role, login, password });
  return response.headers.getSetCookie()[0].split(';')[0];
}
const json = async (...args) => (await request(...args)).json();

try {
  const hash = await hashPassword(password);
  await query('INSERT INTO admin (username,password,updationDate) VALUES (?,?,NOW())', [tag, hash]);
  const admin = await login('admin', tag);
  const specialty = 'QA-' + tag;
  await request('/admin/specialties',admin,{specialty:'Initial-'+tag},201);
  const specialtyId = (await json('/admin/specialties',admin)).find(row=>row.specialty==='Initial-'+tag).id;
  await request('/admin/specialties/'+specialtyId,admin,{specialty},204,'PATCH');
  const doctorEmail = 'doctor-' + tag + '@example.test';
  await request('/admin/doctors', admin, {name:'QA Doctor',address:'QA',phone:'2025550100',email:doctorEmail,fee:'125.50',specialty,password}, 201);
  const doctor = await login('doctor', doctorEmail);
  const {id: doctorId} = (await json('/admin/doctors',admin)).find(row => row.email === doctorEmail);
  await request('/admin/doctors/'+doctorId,admin,{name:'QA Doctor',address:'QA office',phone:'2025550100',email:doctorEmail,fee:'125.50',specialty},204,'PATCH');
  const patients = [];
  for (const prefix of ['a','b']) {
    const email = prefix + tag + '@example.test';
    await request('/auth/register','',{name:'QA Patient',address:'QA',city:'Test',gender:'Other',email,password},201);
    patients.push({email,cookie:await login('patient',email)});
  }
  const patient = patients[0].cookie;
  const date = new Date(Date.now() + 7 * 86400000).toISOString().slice(0,10);
  const booking = {doctorId,date,time:'10:15'};
  const availability = '/availability?' + new URLSearchParams({doctorId,date});
  await request('/availability?doctorId=0&date=invalid',patient,undefined,400);
  await request('/appointments','',booking,401);
  await request('/appointments',doctor,booking,403);
  const controller = new AbortController();
  const updates = await fetch(base + '/api/availability/events?' + new URLSearchParams({doctorId,date}), {
    headers: { cookie: patient }, signal: AbortSignal.any([controller.signal, AbortSignal.timeout(10000)]),
  });
  assert.equal(updates.status,200);
  const reader = updates.body.getReader();
  await reader.read();
  const attempts = await Promise.all(Array.from({length:20}, (_,i) =>
    request('/appointments', patients[i%2].cookie, booking, null)));
  assert.equal(attempts.filter(r=>r.status===201).length,1);
  assert.equal(attempts.filter(r=>r.status===409).length,19);
  assert.match(new TextDecoder().decode((await reader.read()).value), /data: changed/);
  const winnerIndex = attempts.findIndex(r=>r.status===201) % 2;
  const winner = patients[winnerIndex].cookie;
  const outsider = patients[1-winnerIndex].cookie;
  const [appt] = await json('/appointments',winner);
  assert.deepEqual((await json(availability,patient)).booked,['10:15']);
  const invoice = '/appointments/' + appt.id + '/invoice';
  assert.equal((await json(invoice, winner)).amount,'125.50');
  assert.equal((await json(invoice, admin)).status,'Issued');
  await request(invoice, outsider, undefined,404);
  await request(invoice, doctor, undefined,403);
  await request('/appointments/'+appt.id+'/cancel',winner,{},204);
  assert.match(new TextDecoder().decode((await reader.read()).value), /data: changed/);
  controller.abort();
  assert.equal((await json(invoice,admin)).status,'Void');
  assert.deepEqual((await json(availability,patient)).booked,[]);
  await request('/appointments', patient, booking,201);
  const otherDoctor = (await json('/directory',patient)).find(row=>row.id!==doctorId && Number(row.fee)>0);
  const samePatient = await Promise.all([doctorId,otherDoctor.id].map(id =>
    request('/appointments',patient,{...booking,doctorId:id,time:'10:45'},null)));
  assert.deepEqual(samePatient.map(r=>r.status).sort(),[201,409]);

  // Force invoice generation to fail and check that the booking rolls back.
  await db.query("CREATE TRIGGER qa_invoice_failure BEFORE INSERT ON app_invoices FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='QA rollback'");
  try {
    await request('/appointments',patient,{...booking,time:'10:30'},500);
    assert.equal((await json(availability,patient)).booked.includes('10:30'),false);
  } finally { await db.query('DROP TRIGGER qa_invoice_failure'); }

  await request('/records',doctor,{PatientName:'QA Patient',PatientContno:'2025550100',PatientEmail:patients[0].email,PatientGender:'Other',PatientAdd:'QA',PatientAge:'30',PatientMedhis:'Test'},201);
  const [record] = await json('/records',patient);
  await request('/records/'+record.id,doctor,{PatientName:'QA Patient',PatientContno:'2025550100',PatientEmail:patients[0].email,PatientGender:'Other',PatientAdd:'QA',PatientAge:'30',PatientMedhis:'Updated test'},204,'PATCH');
  await request('/records/'+record.id+'/visits',doctor,{pressure:'120/80',sugar:'95',weight:'65',temperature:'37',prescription:'Test'},201);
  assert.equal((await json('/records/'+record.id,patient)).visits.length,1);
  const patientId = (await json('/auth/session',patient)).id;
  await request('/profile',patient,{name:'QA Patient',address:'Local',city:'QA',gender:'Other'},204,'PATCH');
  await request('/profile',doctor,{name:'QA Doctor',address:'Local',phone:'2025550100',fee:'175',specialty},204,'PATCH');
  assert.equal((await json(invoice,admin)).amount,'125.50');
  assert.equal((await json('/records?from=2000-01-01&to=2099-01-01',admin)).some(row=>row.id===record.id),true);
  const {wards} = await json('/admin/beds',admin);
  await request('/admin/beds',admin,{room:'QA',bed:tag.slice(0,8),rate:'100',wardId:wards[0].id},201);
  const {id:bedId} = (await json('/admin/beds',admin)).beds.find(b=>b.bed===tag.slice(0,8));
  await request('/admin/beds/'+bedId+'/admit',admin,{patientId,doctor:'QA Doctor'},201);
  const {allocation} = await json('/my-bed',patient);
  await request('/admin/beds/'+bedId+'/discharge',admin,{allocationId:allocation},204);
  assert.equal((await json('/my-bed/history',patient))[0].status,'Discharged');
  await request('/admin/risk/scan',admin,{});
  const [upcoming] = (await json('/appointments',patient)).filter(row=>row.doctor==='QA Doctor' && row.status==='Scheduled');
  assert.equal((await json('/admin/risk/reminders',admin,{appointmentId:upcoming.id})).sent,1);
  const reminder = (await json('/alerts',patient)).find(row=>row.appointmentId===upcoming.id);
  await request('/alerts/'+reminder.id+'/read',patient,{},204);
  await query("UPDATE appointment SET appointmentDate='2020-01-01' WHERE id=?", [upcoming.id]);
  await request('/appointments/'+upcoming.id+'/outcome',doctor,{outcome:'Completed'},204);
  assert.equal((await json('/appointments',patient)).find(row=>row.id===upcoming.id).status,'Completed');
  await request('/admin/risk',admin);
  await request('/contact','',{name:'QA Test',email:patients[0].email,message:'Local verification'},201);
  for (const route of ['/admin/overview','/admin/inquiries','/admin/logs/patient','/admin/logs/doctor']) await request(route,admin);
  for (const route of ['/profile','/alerts','/directory']) await request(route,patient);
  const inquiry = (await json('/admin/inquiries',admin)).find(row=>row.email===patients[0].email);
  await request('/admin/inquiries/'+inquiry.id,admin,{remark:'QA complete'},204,'PATCH');
  await request('/auth/email',patient,{email:'updated-'+patients[0].email,currentPassword:password},204);
  await request('/auth/password',patient,{currentPassword:password,password:randomUUID()},204);
  await request('/doctor/alerts',doctor);
  for (const cookie of [doctor, ...patients.map(p=>p.cookie)]) {
    await request('/auth/logout',cookie,{},204);
    await request('/auth/session',cookie,undefined,401);
  }
  await request('/admin/doctors/'+doctorId,admin,{},204,'DELETE');
  await request('/admin/specialties/'+specialtyId,admin,{},204,'DELETE');
  await request('/admin/users/'+patientId,admin,{},204,'DELETE');
  await request('/auth/logout',admin,{},204);
  console.log('Passed booking contention, rollback, invoices, availability, role and workflow checks.');
} finally { await db.end(); }
