# AHMP Hospital Management Portal

**Live portal** · [Vercel](https://ahmp-hospital.vercel.app/) · [Render](https://ahmp-hospital.onrender.com/)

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

## Vercel frontend and Render API

The Vercel production project builds the static frontend from `main` with `node scripts/build-vercel.mjs`. Its `/api/*` rewrite forwards requests to the live Render service. Both sites use the same Aiven MySQL database through that service.

## Booking and consultation invoices

The booking form checks a doctor's booked times for the selected date. Bookings and cancellations notify other open forms on the same server, with a five-second refresh for reconnects and other instances. Availability reflects appointment bookings. The portal does not maintain a clinical duty roster.

Booking locks the patient and doctor rows, checks both schedules, then writes the appointment and consultation invoice in one InnoDB transaction. Patients and administrators can open the invoice under **Appointments** and print it. Changing the doctor's fee does not change an existing invoice. Cancelling the appointment voids the billed amount. Startup also creates invoices for historical appointments with recorded fees.

## Local regression check

Use a disposable local database named `ahmp_qa_...`. Seed it with `npm run db:seed` and start the app against that database. In a second terminal with the same `DB_*` and `PORT` settings, run `node tests/portal-integration.mjs`. The suite creates test accounts and appointments and briefly installs a database trigger to verify rollback when invoicing fails.

## Appointment risk tools

The appointment dashboard scores upcoming appointments using recorded attendance, booking lead time, specialty, and appointment day and time. Doctor-entered outcomes distinguish completed visits from no-shows. The separate Flask heart-risk experiment remains in `ml_service/`.
