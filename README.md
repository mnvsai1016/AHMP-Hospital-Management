# AHMP — Advanced Hospital Management Portal

A full-stack hospital management web application built with PHP, MySQL, and Docker. It helps hospitals manage day-to-day operations smoothly across three main user roles: **Patients**, **Doctors**, and **Administrators**, while including an automated AI risk analysis engine to flag appointment no-shows and manage inpatient room allocations.

🌐 **Live Demo:** [https://ahmp-hospital.onrender.com/index.html](https://ahmp-hospital.onrender.com/index.html)  
📦 **GitHub Repository:** [https://github.com/mnvsai1016/AHMP-Hospital-Management](https://github.com/mnvsai1016/AHMP-Hospital-Management)

---

## 💡 Why This Project?

Traditional hospital management systems can feel fragmented and cumbersome. I designed AHMP to bring everything into one unified, easy-to-use interface:
1. **Patients** can self-register, find specialists, book consultations, review their medical history, and check their allocated bed/room details.
2. **Doctors** have a clean daily workspace to view their appointment schedule, review patient history, log vitals (blood pressure, blood sugar, weight), and write digital prescriptions.
3. **Administrators** can oversee hospital staff, manage clinical departments, monitor real-time bed occupancy across wards, and run the automated **Appointment No-Show Risk Engine**.

---

## 🚀 Key Modules & Features

### 1. 🤖 AI Appointment No-Show Risk Engine
* Analyzes upcoming patient consultations in the background.
* Calculates a risk score from **0% to 100%** using factors such as:
  * Patient's past attendance and missed appointment history
  * Advance booking lead time (days between booking and consultation)
  * Appointment time slot (early morning, late evening) and day of the week
  * Clinical department type
* Classifies appointments into **Low Risk**, **Moderate Risk**, and **High Risk**.
* Gives administrators a **1-click button to auto-dispatch reminders** directly to at-risk patients' dashboards.
* Patients can confirm their attendance with a single click.

### 2. 🛏️ Hospital Bed & Room Allocation Center
* Visual, color-coded bed matrix showing live occupancy across different hospital wards:
  * **Intensive Care Unit (ICU)**
  * **Cardiology Special Care Ward**
  * **Executive Deluxe Suite Wing**
  * **General Medical Ward**
* Green indicators for **Available** beds, Red for **Occupied** beds (displaying patient name and admission date).
* Seamless patient admission and 1-click discharge workflows.
* Inpatients can log into their portal to view their assigned ward, room number, daily rate, attending physician, and nurse station contact.

### 3. 👥 Pre-Loaded Practical Indian Dataset
To make testing realistic right out of the box, the database comes pre-populated with:
* **25 Doctors** across 12 medical specializations (Cardiology, Neurology, Pediatrics, Orthopedics, General Medicine, Dermatology, etc.)
* **150 Patients** with authentic demographic details, addresses, and blood groups
* **120 Appointments** distributed across completed and upcoming visits
* **291 Medical History & Vitals Records**

---

## 🔑 Login Credentials for Testing

| Portal | Login Page | Username / Email | Password |
|---|---|---|---|
| **🛡️ Administrator** | [`/hms/admin/index.php`](https://ahmp-hospital.onrender.com/hms/admin/index.php) | `mnvsai1016` | `mnvs@1016` |
| **🛡️ Backup Admin** | [`/hms/admin/index.php`](https://ahmp-hospital.onrender.com/hms/admin/index.php) | `admin` | `Test@12345` |
| **👨‍⚕️ Doctor Portal** | [`/hms/doctor/index.php`](https://ahmp-hospital.onrender.com/hms/doctor/index.php) | `rajesh.sharma@medicare.in` *(or any doctor)* | `Test@123` |
| **👤 Patient Portal** | [`/hms/user-login.php`](https://ahmp-hospital.onrender.com/hms/user-login.php) | `test@gmail.com` *(or any patient)* | `Test@123` |

---

## 🛠️ Technology Stack

* **Frontend:** HTML5, Modern CSS Design System, Responsive Bootstrap, Custom Vector SVG Icons
* **Backend:** PHP 8.2 (Apache)
* **Database:** MySQL 8.0 (with SSL cloud support on Aiven)
* **Deployment & Containerization:** Docker on Render.com with automated CI/CD from GitHub

---

## 💻 Running the Project Locally

If you want to run this project on your local machine using XAMPP:

### 1. Database Setup
1. Start MySQL in your XAMPP control panel.
2. Open phpMyAdmin or your MySQL terminal, create a database named `hms`, and import the file:
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS hms;"
   mysql -u root hms < hospital/hms_production.sql
   ```

### 2. Start the PHP Server
Navigate to the project root and run:
```bash
php -S localhost:8000 -t hospital/
```
Open **`http://localhost:8000/index.html`** in your browser.

---

## 📞 Support & Emergency Desk
The landing page includes interactive quick-access modals for:
* **Help & Knowledge Base:** Step-by-step role guides for Patients, Doctors, and Staff
* **24/7 Support Desk:** Inquiries form and hospital desk contact details
* **Emergency (108):** Direct trauma helpline and ambulance dispatch info

---

Developed by **M.N.V. Sai** as a comprehensive Hospital Management Platform.
