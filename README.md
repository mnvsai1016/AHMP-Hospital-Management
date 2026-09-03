# Hospital Management System (HMS) with Integrated AI/ML Health Risk Analytics

An enterprise-grade **Hospital Management System (HMS)** built with PHP, MySQL, and an integrated **Machine Learning Disease Risk Stratification Engine** in Python.

---

## 🌟 Key Features

### 1. 🤖 Admin-Only AI Risk Analytics Dashboard (`/hms/admin/ai-dashboard.php`)
- **UCI Kaggle Clinical Dataset**: Trained on 1,025 patient records across 14 clinical attributes (BP, Cholesterol, ECG, Blood Sugar, Max HR, ST Depression, Chest Pain Type).
- **Automated Model Evaluation**: Features real-time visual graphs (Confusion Matrix, ROC Curve, Feature Importance) and model performance cards (**Accuracy: 79.55%, Precision: 95.45%, Recall: 72.41%, F1-Score: 82.35%, ROC-AUC: 87.93%**).
- **Interactive Risk Prediction**: Allows administrators/clinicians to run live risk assessments for registered patients.
- **Key Risk Drivers & What-If Simulator**: Identifies top clinical risk factors contributing to patient vulnerability.
- **Medical Decision-Support Disclaimer**: Prominently highlights that predictions are strictly decision-support tools and not direct diagnoses.

### 2. 🚨 Immediate Emergency High-Risk Alert System (`tbl_alerts`)
- If a patient's AI Health Risk Assessment indicates **Critical High Risk (>= 50% or >= 75%)**, the system automatically dispatches an **Immediate Emergency Health Alert**.
- Red warning banners are displayed on both the **Doctor Dashboard** and **Patient Dashboard** notifying them of urgent clinical follow-up requirements.
- Historical AI risk assessments are recorded in `tbl_ai_predictions` in the MySQL database.

### 3. 🛡️ Role-Based Access Control (RBAC) & Security
- **Admin Role**: System-wide management (Users, Doctors, Patients, Appointments, Session Logs) + Exclusive access to the **AI Risk Analytics Portal**.
- **Doctor Role**: Manage patient consultations, log medical records (`tblmedicalhistory`), view appointments, receive high-risk patient alerts.
- **Patient Role**: Book appointments, view history, access medical records, view emergency health notifications.

### 4. 📅 Appointment Conflict Prevention
- Real-time double-booking prevention ensures doctors cannot be booked at the exact same date and time slot.

---

## 🏗️ System Architecture

```
[ Frontend: HTML5 / Bootstrap / jQuery ]
               │
               ▼
[ Core Web App: PHP (Local Dev Server / Apache) ] <---> [ Database: MySQL (hms) ]
               │                                            ▲
               ▼ (HTTP REST API)                            │ (Saved Predictions & Alerts)
[ ML Microservice: Python 3.12 / Flask (Port 5000) ] ───────┘
  ├── Data: Kaggle UCI Heart Disease CSV
  ├── Model: scikit-learn RandomForest Classifier (model.pkl, scaler.pkl)
  └── Static: Confusion Matrix, ROC Curve, Feature Importance Graphs
```

---

## 🚀 Quick Start Setup Instructions

### 1. Database Setup (MySQL)
1. Start MySQL daemon via XAMPP Control Panel or command line:
   ```cmd
   C:\xampp\mysql\bin\mysqld.exe --defaults-file="C:\xampp\mysql\bin\my.ini"
   ```
2. Create database `hms` and import schema:
   ```powershell
   & "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS hms;"
   Get-Content "SQL File\hms.sql" | & "C:\xampp\mysql\bin\mysql.exe" -u root hms
   ```

### 2. Python Machine Learning API Service Setup
1. Train the ML model (generates `model.pkl`, `scaler.pkl`, `metrics.json`, and chart PNGs):
   ```bash
   python ml_service/train_model.py
   ```
2. Start the Flask ML REST API service (Port 5000):
   ```bash
   python ml_service/app.py
   ```

### 3. PHP Web Application Setup
Start PHP development server serving the `hospital` folder on Port 8000:
```cmd
C:\xampp\php\php.exe -S localhost:8000 -t "c:\Users\Mnvsai\Desktop\KLA Projects\Hospital Management System\hospital"
```

---

## 🌐 Application URLs & Credentials

| Module | URL | Default Credentials |
| :--- | :--- | :--- |
| **Landing Page** | [http://localhost:8000/index.html](http://localhost:8000/index.html) | N/A |
| **Admin Portal** | [http://localhost:8000/hms/admin/index.php](http://localhost:8000/hms/admin/index.php) | `admin` / `Test@12345` |
| **AI Analytics Dashboard** | [http://localhost:8000/hms/admin/ai-dashboard.php](http://localhost:8000/hms/admin/ai-dashboard.php) | Admin Only |
| **Doctor Portal** | [http://localhost:8000/hms/doctor/index.php](http://localhost:8000/hms/doctor/index.php) | `test@demo.com` / `Test@123` |
| **Patient Portal** | [http://localhost:8000/hms/user-login.php](http://localhost:8000/hms/user-login.php) | `test@gmail.com` / `Test@123` |

---

## 🔌 ML REST API Specification (Port 5000)

### `GET /health`
- **Response**: `{ "status": "online", "model_loaded": true }`

### `GET /api/metrics`
- **Response**: Model training evaluation metrics, dataset dimensions, feature importances, and disclaimer.

### `POST /api/predict`
- **Request Body**:
  ```json
  {
    "age": 58,
    "sex": 1,
    "cp": 0,
    "trestbps": 145,
    "chol": 260,
    "fbs": 0,
    "thalach": 130,
    "exang": 1,
    "oldpeak": 1.8,
    "ca": 1
  }
  ```
- **Response**:
  ```json
  {
    "status": "success",
    "prediction": 1,
    "risk_probability": 84.5,
    "risk_level": "Critical High Risk",
    "alert_triggered": true,
    "alert_message": "CRITICAL ALERT: High heart disease risk detected (>75%). Immediate clinical follow-up required!",
    "key_risk_drivers": ["Elevated Resting BP (145 mmHg)", "High Serum Cholesterol (260 mg/dl)"],
    "disclaimer": "DISCLAIMER: This Machine Learning health risk assessment is strictly an automated decision-support tool..."
  }
  ```

---

## ⚕️ Medical Decision-Support Disclaimer

> **DISCLAIMER**: The Machine Learning model integrated into this system is an automated clinical decision-support and administrative risk stratification tool. It is intended strictly for educational, analytical, and risk prioritization purposes. **It does NOT replace professional medical diagnosis, prescription, or clinical judgment.** All high-risk patient flags must be evaluated by a certified medical practitioner.
