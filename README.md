# 🏥 AHMP — Advanced Hospital Management Portal

[![Live Demo](https://img.shields.io/badge/Live%20Demo-Render-00c9a7?style=for-the-badge&logo=render)](https://ahmp-hospital.onrender.com/index.html)
[![PHP](https://img.shields.io/badge/PHP-8.2-777bb4?style=for-the-badge&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Cloud%20Database-4479a1?style=for-the-badge&logo=mysql)](https://aiven.io/)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ed?style=for-the-badge&logo=docker)](https://www.docker.com/)

An enterprise-grade, cloud-native **Advanced Hospital Management Portal (AHMP)** built with modern PHP, Apache, MySQL, Docker, and integrated **AI Behavioral Risk Analytics**.

🌐 **Live Website:** [https://ahmp-hospital.onrender.com/index.html](https://ahmp-hospital.onrender.com/index.html)

---

## 🌟 Key Features & Modules

### 1. 🤖 AI Appointment No-Show Risk & Patient Reminder Engine (`/hms/admin/ai-dashboard.php`)
- **Automated Hospital-Wide Triage Queue**: Evaluates every consultation in real-time based on historical attendance rates, scheduling lead days, appointment time slots (early morning, late evening), day of week, and clinical departments.
- **Dynamic 0–100% Risk Scoring**: Stratifies appointments into **Low Risk (0–30%)**, **Moderate Risk (31–60%)**, and **High Risk (61–100%)**.
- **⚡ 1-Click Auto-Dispatch Reminder**: Admin can batch-send personalized confirmation notifications to all at-risk patients at once.
- **Direct Patient Confirmation**: At-risk patients receive interactive confirmation cards on their dashboard to confirm attendance with 1 click.

### 2. 🛏️ Hospital Bed & Inpatient Room Allocation System (`/hms/admin/manage-beds.php` & `/hms/my-bed.php`)
- **Live Visual Ward Bed Matrix**: Color-coded interactive bed map across ICU, Cardiology Ward, Deluxe Suite Wing, and General Ward (🟢 Available, 🔴 Occupied with Patient Name & Length of Stay).
- **Inpatient Admission & Discharge Workflows**: Allocate beds to registered patients with admission timestamps, daily rates ($/day), and attending physicians. 1-click discharge frees beds immediately.
- **Patient "My Bed & Room" Portal**: Inpatients view their allocated room, bed number, attending care team, nurse duty station, and daily rate.

### 3. 🛡️ Role-Based Portals (Admin, Doctor, Patient)
- **Administrator Portal (`/hms/admin/`)**: Complete hospital oversight — staff credentials, clinical departments, patient directory, date-range audit reports, session logs, bed matrix, and AI Risk Engine.
- **Doctor Portal (`/hms/doctor/`)**: Daily consultation queues, patient medical charts, vitals logging (BP, Blood Sugar, Temp, Weight), digital prescriptions, and emergency health risk alerts.
- **Patient Portal (`/hms/`)**: Book consultations, review medical history, manage profiles, confirm appointment reminders, and view inpatient room assignments.

### 4. 🚑 24/7 Clinical Support, Help Center & Emergency Protocol (108)
- **Knowledge Base & Help Guide**: Role-specific walkthroughs and FAQs for Patients, Clinicians, and Administrators.
- **24/7 Clinical Helpdesk**: Toll-free inquiry lines (`1800-123-AHMP`), direct hospital desk submission forms, and department extensions.
- **Emergency Center**: 1-click direct dialing for national ambulance dispatch (`108` / `102`) and casualty trauma desks.

---

## 👥 Pre-Loaded Clinical Dataset

* **25 Indian Doctors** across 12 clinical specializations (*Cardiology, Neurology, Orthopedics, Pediatrics, Dermatology, General Medicine, Gynecology, Gastroenterology, Oncology, Ophthalmology, ENT, Pulmonology*).
* **150 Registered Indian Patients** with complete clinical profiles, addresses, blood groups, and phone numbers.
* **120 Clinical Consultations** categorized across past completed visits and upcoming consultations.
* **291 Medical History & Vitals Records** logged.

---

## 🔑 Login Credentials Reference

| Role | Portal URL | Username / Email | Password |
|---|---|---|---|
| **🛡️ Administrator** | [`/hms/admin/index.php`](https://ahmp-hospital.onrender.com/hms/admin/index.php) | `mnvsai1016` | `mnvs@1016` |
| **🛡️ Backup Admin** | [`/hms/admin/index.php`](https://ahmp-hospital.onrender.com/hms/admin/index.php) | `admin` | `Test@12345` |
| **👨‍⚕️ Doctor** | [`/hms/doctor/index.php`](https://ahmp-hospital.onrender.com/hms/doctor/index.php) | `rajesh.sharma@medicare.in` *(or any doctor)* | `Test@123` |
| **👤 Patient** | [`/hms/user-login.php`](https://ahmp-hospital.onrender.com/hms/user-login.php) | `test@gmail.com` *(or any patient)* | `Test@123` |

---

## 🏗️ System Architecture

```
[ Frontend: HTML5 / Modern CSS Design System / SVG Icons / Bootstrap ]
                               │
                               ▼
     [ Core Application: PHP 8.2 Apache Docker Container ]
                               │
        ┌──────────────────────┴──────────────────────┐
        ▼                                             ▼
[ Cloud MySQL: Aiven SSL Engine ]          [ AI Dynamic Scoring Engine ]
   ├── users (150 patients)                    ├── Behavioral Attendance
   ├── doctors (25 specialists)                ├── Lead Time Dynamics
   ├── appointment (120 visits)                ├── Slot & Department Factors
   ├── tbl_beds & allocations                  └── Real-Time Triage Queue
   └── tbl_alerts & predictions
```

---

## 🚀 Local Setup Instructions

### 1. Database Setup (XAMPP / MySQL)
1. Start MySQL daemon via XAMPP Control Panel.
2. Import `hospital/hms_production.sql`:
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS hms;"
   mysql -u root hms < hospital/hms_production.sql
   ```

### 2. Run Local PHP Server
```bash
php -S localhost:8000 -t hospital/
```
Open **`http://localhost:8000/index.html`** in your browser.

---

## 📄 License
This project is developed for educational, clinical research, and hospital operational management purposes.
