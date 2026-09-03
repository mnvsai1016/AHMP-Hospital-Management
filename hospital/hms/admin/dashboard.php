<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Count Metrics
$total_users_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM users");
$total_users = ($r = mysqli_fetch_array($total_users_q)) ? intval($r['cnt']) : 0;

$total_doctors_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM doctors");
$total_doctors = ($r = mysqli_fetch_array($total_doctors_q)) ? intval($r['cnt']) : 0;

$total_appts_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM appointment");
$total_appts = ($r = mysqli_fetch_array($total_appts_q)) ? intval($r['cnt']) : 0;

$total_patients_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tblpatient");
$total_patients = ($r = mysqli_fetch_array($total_patients_q)) ? intval($r['cnt']) : 0;

$unread_queries_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tblcontactus WHERE IsRead IS NULL OR IsRead=0");
$unread_queries = ($r = mysqli_fetch_array($unread_queries_q)) ? intval($r['cnt']) : 0;

$system_alerts_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tbl_alerts WHERE is_read=0");
$system_alerts = ($r = mysqli_fetch_array($system_alerts_q)) ? intval($r['cnt']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard — MediCare HMS</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/hms-modern.css">
    <style>
        body { padding-top: 0 !important; margin: 0 !important; }
        .hms-hero-card.admin {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 100%) !important;
            box-shadow: 0 10px 30px rgba(67, 56, 202, 0.25) !important;
        }
    </style>
</head>
<body>
    <div id="app">		
        <?php include('include/sidebar.php');?>
        <div class="app-content">
            <?php include('include/header.php');?>
            
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    
                    <!-- Page Header Title (No Breadcrumbs) -->
                    <div style="margin-bottom:24px;">
                        <h1 style="font-size:22px; font-weight:800; color:#1e293b; margin:0 0 4px; letter-spacing:-0.3px;">
                            <i class="fa fa-shield" style="color:#6d28d9; margin-right:8px;"></i>Executive Administration Center
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Hospital-wide operations monitoring, clinician staffing, patient rosters, and AI risk engines</span>
                    </div>

                    <!-- Welcome Hero Banner -->
                    <div class="hms-hero-card admin">
                        <div style="position:relative; z-index:2;">
                            <span style="display:inline-flex; align-items:center; gap:6px; background:rgba(192,132,252,0.2); border:1px solid rgba(192,132,252,0.4); color:#e9d5ff; font-size:11px; font-weight:700; padding:4px 12px; border-radius:20px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:12px;">
                                <i class="fa fa-lock"></i> Superuser Administrator
                            </span>
                            <h2>Welcome back, Administrator! ⚡</h2>
                            <p>Hospital services are operating nominally with <strong><?php echo $total_doctors; ?> active medical specialists</strong> and <strong><?php echo $total_patients; ?> registered patients</strong>.</p>
                            
                            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                <a href="ai-dashboard.php" class="btn btn-success" style="background:linear-gradient(135deg,#00897b,#00c9a7)!important; border-radius:8px!important; font-weight:700; padding:10px 20px; box-shadow:0 4px 14px rgba(0,201,167,0.4);">
                                    <i class="fa fa-heartbeat"></i> AI Disease Risk Engine
                                </a>
                                <a href="manage-doctors.php" class="btn btn-primary" style="background:linear-gradient(135deg,#4f46e5,#6366f1)!important; border-radius:8px!important; font-weight:700; padding:10px 20px; box-shadow:0 4px 14px rgba(79,70,229,0.4);">
                                    <i class="fa fa-user-md"></i> Manage Doctors
                                </a>
                                <a href="manage-patient.php" class="btn btn-default" style="background:rgba(255,255,255,0.12)!important; border:1px solid rgba(255,255,255,0.3)!important; color:#fff!important; border-radius:8px!important; font-weight:700; padding:10px 20px;">
                                    <i class="fa fa-users"></i> Patient Roster
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Critical Alert Banner (if any) -->
                    <?php if ($system_alerts > 0) { ?>
                    <div style="background:linear-gradient(135deg,#fef2f2,#fee2e2); border:1px solid #fca5a5; border-left:5px solid #ef4444; border-radius:12px; padding:16px 20px; margin-bottom:22px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; box-shadow:0 4px 15px rgba(239,68,68,0.12);">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div style="width:38px; height:38px; border-radius:50%; background:#fee2e2; border:2px solid #ef4444; display:flex; align-items:center; justify-content:center; color:#ef4444; font-size:16px;">
                                <i class="fa fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <h4 style="margin:0 0 2px; color:#991b1b; font-size:14.5px; font-weight:700;">
                                    Clinical Risk Engine Flagged Priority Alerts (<?php echo $system_alerts; ?>)
                                </h4>
                                <span style="font-size:12.5px; color:#b91c1c;">Automated cardiac and disease risk engine identified high-risk clinical scores.</span>
                            </div>
                        </div>
                        <a href="ai-dashboard.php" class="btn btn-danger" style="padding:7px 16px; font-size:12.5px; font-weight:700;">
                            Review AI Alerts &rarr;
                        </a>
                    </div>
                    <?php } ?>

                    <!-- KPI Stat Cards Row -->
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box teal">
                                    <i class="fa fa-user-md"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_doctors; ?></div>
                                    <div class="kpi-label">Active Doctors</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box blue">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_patients; ?></div>
                                    <div class="kpi-label">Registered Patients</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box amber">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_appts; ?></div>
                                    <div class="kpi-label">Consultations</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box purple">
                                    <i class="fa fa-envelope-o"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $unread_queries; ?></div>
                                    <div class="kpi-label">Support Queries</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Administration Shortcuts -->
                    <div style="margin-top:10px; margin-bottom:24px;">
                        <h3 style="font-size:16px; font-weight:700; color:#1e293b; margin-bottom:16px;">
                            <i class="fa fa-th-large" style="color:#6d28d9; margin-right:8px;"></i>System Management Modules
                        </h3>

                        <div class="row">
                            <!-- Action 1: Manage Doctors -->
                            <div class="col-md-3 col-sm-6">
                                <a href="manage-doctors.php" class="action-box-card">
                                    <div class="action-icon-circle teal">
                                        <i class="fa fa-user-md"></i>
                                    </div>
                                    <h4 class="action-title">Doctor Staff</h4>
                                    <p class="action-desc">Add doctors, adjust consult fees, and manage departmental assignments.</p>
                                    <span class="action-btn teal">
                                        <i class="fa fa-list"></i> Manage Doctors
                                    </span>
                                </a>
                            </div>

                            <!-- Action 2: Manage Patients -->
                            <div class="col-md-3 col-sm-6">
                                <a href="manage-patient.php" class="action-box-card">
                                    <div class="action-icon-circle blue">
                                        <i class="fa fa-users"></i>
                                    </div>
                                    <h4 class="action-title">Patient Roster</h4>
                                    <p class="action-desc">Inspect hospital-wide patient medical charts, vitals history, and consults.</p>
                                    <span class="action-btn blue">
                                        <i class="fa fa-folder-open"></i> Manage Patients
                                    </span>
                                </a>
                            </div>

                            <!-- Action 3: AI Engine -->
                            <div class="col-md-3 col-sm-6">
                                <a href="ai-dashboard.php" class="action-box-card">
                                    <div class="action-icon-circle amber">
                                        <i class="fa fa-heartbeat"></i>
                                    </div>
                                    <h4 class="action-title">AI Risk Engine</h4>
                                    <p class="action-desc">Evaluate disease risk scores with real-time ML inference and vital alerts.</p>
                                    <span class="action-btn amber">
                                        <i class="fa fa-bolt"></i> Risk Analytics
                                    </span>
                                </a>
                            </div>

                            <!-- Action 4: Reports & Logs -->
                            <div class="col-md-3 col-sm-6">
                                <a href="between-dates-reports.php" class="action-box-card">
                                    <div class="action-icon-circle purple">
                                        <i class="fa fa-bar-chart"></i>
                                    </div>
                                    <h4 class="action-title">Audit Reports</h4>
                                    <p class="action-desc">Generate date-range appointment reports and review staff session logs.</p>
                                    <span class="action-btn purple" style="background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                        <i class="fa fa-file-text"></i> View Reports
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent System Appointments & Active Doctors Grid -->
                    <div class="row">
                        <!-- Left: Latest Appointments -->
                        <div class="col-md-7">
                            <div class="hms-table-card">
                                <div class="hms-table-header">
                                    <h4 class="hms-table-title">
                                        <i class="fa fa-calendar-check-o" style="color:#0f4c81;"></i> Latest Hospital Consultations
                                    </h4>
                                    <a href="appointment-history.php" class="btn btn-sm btn-default" style="font-weight:600; font-size:12px;">
                                        View All &rarr;
                                    </a>
                                </div>
                                <div style="overflow-x:auto;">
                                    <table class="table table-hover" style="margin:0;">
                                        <thead>
                                            <tr>
                                                <th>Doctor</th>
                                                <th>Patient</th>
                                                <th>Fee</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $app_q = mysqli_query($con, "SELECT appointment.*, doctors.doctorName as docName, users.fullName as patName FROM appointment JOIN doctors ON doctors.id=appointment.doctorId JOIN users ON users.id=appointment.userId ORDER BY appointment.id DESC LIMIT 5");
                                            $has_app = false;
                                            while ($row = mysqli_fetch_array($app_q)) {
                                                $has_app = true;
                                            ?>
                                            <tr>
                                                <td style="font-weight:600; color:#1e293b;">Dr. <?php echo htmlentities($row['docName']); ?></td>
                                                <td><?php echo htmlentities($row['patName']); ?></td>
                                                <td style="font-weight:700; color:#059669;">$<?php echo htmlentities($row['consultancyFees']); ?></td>
                                                <td><?php echo htmlentities($row['appointmentDate']); ?></td>
                                                <td>
                                                    <?php 
                                                    if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 1)) {
                                                        echo '<span class="hms-badge active">Confirmed</span>';
                                                    } else {
                                                        echo '<span class="hms-badge cancelled">Cancelled</span>';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php } ?>

                                            <?php if (!$has_app) { ?>
                                            <tr>
                                                <td colspan="5" style="text-align:center; padding:24px 16px; color:#94a3b8;">
                                                    No appointments recorded yet.
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Active Doctor Staff -->
                        <div class="col-md-5">
                            <div class="hms-table-card">
                                <div class="hms-table-header">
                                    <h4 class="hms-table-title">
                                        <i class="fa fa-user-md" style="color:#6d28d9;"></i> Medical Specialists
                                    </h4>
                                    <a href="manage-doctors.php" class="btn btn-sm btn-default" style="font-weight:600; font-size:12px;">
                                        All Doctors &rarr;
                                    </a>
                                </div>
                                <div style="overflow-x:auto;">
                                    <table class="table table-hover" style="margin:0;">
                                        <thead>
                                            <tr>
                                                <th>Doctor Name</th>
                                                <th>Specialty</th>
                                                <th>Fee</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $doc_list_q = mysqli_query($con, "SELECT doctorName, specilization, docFees FROM doctors ORDER BY id DESC LIMIT 5");
                                            while ($d = mysqli_fetch_array($doc_list_q)) {
                                            ?>
                                            <tr>
                                                <td style="font-weight:700; color:#1e293b;">
                                                    <i class="fa fa-stethoscope" style="color:#6d28d9; margin-right:6px;"></i>
                                                    Dr. <?php echo htmlentities($d['doctorName']); ?>
                                                </td>
                                                <td><span class="hms-badge pending" style="background:#f3e8ff; color:#7e22ce;"><?php echo htmlentities($d['specilization']); ?></span></td>
                                                <td style="font-weight:700; color:#059669;">$<?php echo htmlentities($d['docFees']); ?></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <?php include('include/footer.php');?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
