# AHMP (Advanced Hospital Management Portal) — Production Deployment Guide

This guide provides instructions to deploy the **AHMP (Advanced Hospital Management Portal)** on any live web hosting environment, cloud server, or on-premises hospital infrastructure.

---

## 📁 Pre-Packaged Production Files
* **Source Code Directory:** `hospital/`
* **Complete Production Database Dump:** `hospital/hms_production.sql`
  * Includes: 25 Indian Doctors across 12 Specializations, 150 Indian Patients, 120 Clinical Appointments, 291 Medical History Logs, Ward Bed Allocations, and Active Administrator Accounts.

---

## 🔑 Master Credentials Reference

| Role | Portal URL | Username / Email | Password |
|---|---|---|---|
| **🛡️ Administrator** | `/hms/admin/index.php` | `mnvsai1016` | `mnvs@1016` |
| **🛡️ Backup Admin** | `/hms/admin/index.php` | `admin` | `Test@12345` |
| **👨‍⚕️ Doctor** | `/hms/doctor/index.php` | `rajesh.sharma@medicare.in` *(or any doctor)* | `Test@123` |
| **👤 Patient** | `/hms/user-login.php` | `test@gmail.com` *(or any patient)* | `Test@123` |

---

## Option 1: Deploy on cPanel / Shared Web Hosting (Hostinger, GoDaddy, Bluehost, etc.)

### Step 1: Create Database & Import Data
1. Log in to your **cPanel** and open **MySQL Database Wizard**.
2. Create a new database named `hms` (or `username_hms`).
3. Create a MySQL user, assign a password, and grant **ALL PRIVILEGES**.
4. Open **phpMyAdmin** from cPanel, select your newly created database, click **Import**, choose `hms_production.sql`, and click **Go**.

### Step 2: Configure Database Credentials in PHP
Update the database connection details in these 3 files:
1. `hms/include/config.php`
2. `hms/doctor/include/config.php`
3. `hms/admin/include/config.php`

```php
define('DB_SERVER', 'localhost');
define('DB_USER', 'your_cpanel_db_username');
define('DB_PASS', 'your_cpanel_db_password');
define('DB_NAME', 'your_cpanel_db_name');
```

### Step 3: Upload Files via File Manager or FTP
1. Open **cPanel File Manager** and navigate to `public_html/`.
2. Upload all files from the `hospital/` folder into `public_html/`.
3. Ensure file permissions are set to `644` for files and `755` for directories.
4. Visit your domain `https://yourhospitaldomain.com/index.html` to verify the site is live!

---

## Option 2: Deploy on Linux Cloud VPS (Ubuntu / Debian / AWS EC2 / DigitalOcean)

### Step 1: Install Required Software Stack (LAMP)
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install apache2 mysql-server php php-mysql libapache2-mod-php php-mbstring php-xml php-curl -y
sudo systemctl enable apache2 mysql
```

### Step 2: Import MySQL Database
```bash
sudo mysql -u root -e "CREATE DATABASE hms CHARACTER SET utf8 COLLATE utf8_general_ci;"
sudo mysql -u root -e "CREATE USER 'hms_user'@'localhost' IDENTIFIED BY 'StrongPassword@123';"
sudo mysql -u root -e "GRANT ALL PRIVILEGES ON hms.* TO 'hms_user'@'localhost'; FLUSH PRIVILEGES;"
sudo mysql -u hms_user -pStrongPassword@123 hms < /path/to/hospital/hms_production.sql
```

### Step 3: Deploy Application Files
```bash
sudo cp -r /path/to/hospital/* /var/www/html/
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 755 /var/www/html/
```

### Step 4: Configure Apache VirtualHost
```apache
<VirtualHost *:80>
    ServerAdmin admin@yourhospitaldomain.com
    DocumentRoot /var/www/html
    ServerName yourhospitaldomain.com

    <Directory /var/www/html>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/hms_error.log
    CustomLog ${APACHE_LOG_DIR}/hms_access.log combined
</VirtualHost>
```

Enable Apache Rewrite & Restart:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

---

## Option 3: Local / On-Premises Server Deployment (XAMPP / Windows Server)

1. Copy the `hospital/` directory into `C:\xampp\htdocs\hospital\`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Import `hms_production.sql` via `http://localhost/phpmyadmin`.
4. Access the portal at: `http://localhost/hospital/index.html`.

---

## 🔒 Security Best Practices for Production
1. **Enable HTTPS / SSL**: Install a free Let's Encrypt certificate using `certbot --apache`.
2. **Restrict Directory Listing**: Ensure `Options -Indexes` is set in Apache configuration.
3. **Database Passwords**: Ensure a dedicated MySQL user is created with a strong password (do not use default `root` with no password in production).
