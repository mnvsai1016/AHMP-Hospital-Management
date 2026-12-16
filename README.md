# AHMP Hospital Management Portal

AHMP uses HTML, CSS and browser JavaScript, with an Express API on Node.js and a MySQL database.

Patients can register, book and cancel visits, confirm reminders, see their medical history and check their room allocation. Doctors can manage appointments and patient records, enter vitals and prescriptions, and record attendance outcomes. Administrators can manage doctors, specialties and patient accounts, view appointment and login histories, search and report on patient records, allocate beds, handle inquiries and send no-show reminders.

## Run locally

Install Node.js 22 or later and start MySQL 8 or MariaDB 10.4 or later. On Windows, XAMPP can start MariaDB.

```powershell
Copy-Item .env.example .env
npm install
npm run db:seed
npm start
```

Open [http://localhost:8000](http://localhost:8000). Set the database credentials in `.env` before running the commands. The seed command loads the included demo data into an empty database and refuses to overwrite an existing database. Point `.env` at your existing AHMP database and skip the seed command to use existing data. The app adds its session, password reset, attendance, reminder and medical-record association tables at startup.

Existing accounts keep their login credentials. After a successful login, eligible legacy passwords are upgraded to scrypt. New accounts and password changes use scrypt.

For patient and doctor password recovery, set `PUBLIC_URL`, `SMTP_URL` and `MAIL_FROM` in `.env`. Password reset links are single-use and expire after 30 minutes.

## Run with Docker

The Docker image starts the Node.js application on port 8000 by default and connects to your existing MySQL server. Pass database settings through environment variables. Set `DB_CA_FILE` to a mounted CA certificate for a TLS-verified connection to a remote database. The container uses secure session cookies, so serve it over HTTPS through your reverse proxy.

## Risk tools

The appointment dashboard scores upcoming appointments using recorded attendance, booking lead time, specialty, and appointment day and time. Doctor-entered outcomes distinguish completed visits from no-shows. The separate Flask heart-risk experiment remains in `ml_service/`.
