<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$doc_id = intval($_SESSION['id']);

// Fetch Doctor Profile
$doc_q = mysqli_query($con, "SELECT doctorName, specilization, docEmail FROM doctors WHERE id='$doc_id'");
$doc_row = mysqli_fetch_array($doc_q);
$doctor_name = $doc_row ? htmlentities($doc_row['doctorName']) : 'Practicing Clinician';
$doctor_spec = $doc_row ? htmlentities($doc_row['specilization']) : 'General Medicine';

// Total Appointments
$tot_appts_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM appointment WHERE doctorId='$doc_id'");
$tot_appts_row = mysqli_fetch_array($tot_appts_q);
$total_appointments = $tot_appts_row ? intval($tot_appts_row['cnt']) : 0;

// Active / Confirmed Appointments
$act_appts_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM appointment WHERE doctorId='$doc_id' AND userStatus='1' AND doctorStatus='1'");
$act_appts_row = mysqli_fetch_array($act_appts_q);
$active_appointments = $act_appts_row ? intval($act_appts_row['cnt']) : 0;

// Managed Patients
$patients_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tblpatient WHERE Docid='$doc_id'");
$patients_row = mysqli_fetch_array($patients_q);
$total_patients = $patients_row ? intval($patients_row['cnt']) : 0;

// Alerts
$doc_alert_chk = mysqli_query($con, "SELECT * FROM tbl_alerts WHERE doctor_id='$doc_id' OR doctor_id=0 ORDER BY id DESC LIMIT 2");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor Dashboard — MediCare HMS</title>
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
                            <i class="fa fa-stethoscope" style="color:#0f4c81; margin-right:8px;"></i>Doctor Clinical Dashboard
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Overview of your clinical appointments, patient consults, and priority alerts</span>
                    </div>

                    <!-- Welcome Hero Banner -->
                    <div class="hms-hero-card">
                        <div style="position:relative; z-index:2;">
                            <span style="display:inline-flex; align-items:center; gap:6px; background:rgba(59,130,246,0.2); border:1px solid rgba(59,130,246,0.4); color:#93c5fd; font-size:11px; font-weight:700; padding:4px 12px; border-radius:20px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:12px;">
                                <i class="fa fa-user-md"></i> Department of <?php echo $doctor_spec; ?>
                            </span>
                            <h2>Welcome back, Dr. <?php echo $doctor_name; ?>! 🩺</h2>
                            <p>You have <strong><?php echo $active_appointments; ?> confirmed patient consultation(s)</strong> awaiting your attention.</p>
                            
                            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                <a href="appointment-history.php" class="btn btn-primary" style="background:linear-gradient(135deg,#0f4c81,#1e88e5)!important; border-radius:8px!important; font-weight:700; padding:10px 20px; box-shadow:0 4px 14px rgba(15,76,129,0.4);">
                                    <i class="fa fa-calendar-check-o"></i> View Appointments
                                </a>
                                <a href="add-patient.php" class="btn btn-success" style="background:linear-gradient(135deg,#00897b,#00c9a7)!important; border-radius:8px!important; font-weight:700; padding:10px 20px; box-shadow:0 4px 14px rgba(0,201,167,0.4);">
                                    <i class="fa fa-user-plus"></i> Add New Patient
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Clinical Risk Alerts (if any) -->
                    <?php 
                    while ($d_alert = mysqli_fetch_array($doc_alert_chk)) {
                        $target_pat_id = intval($d_alert['patient_id']) > 0 ? intval($d_alert['patient_id']) : 1;
                    ?>
                    <div style="background:linear-gradient(135deg,#fef2f2,#fee2e2); border:1px solid #fca5a5; border-left:5px solid #ef4444; border-radius:12px; padding:18px 22px; margin-bottom:24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; box-shadow:0 4px 15px rgba(239,68,68,0.12);">
                        <div style="display:flex; align-items:flex-start; gap:14px; flex:1; min-width:280px;">
                            <div style="width:42px; height:42px; border-radius:50%; background:#fee2e2; border:2px solid #ef4444; display:flex; align-items:center; justify-content:center; color:#ef4444; font-size:18px; flex-shrink:0;">
                                <i class="fa fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <h4 style="margin:0 0 4px; color:#991b1b; font-size:15px; font-weight:700;">
                                    <?php echo htmlentities($d_alert['title']); ?>
                                </h4>
                                <p style="margin:0 0 6px; color:#b91c1c; font-size:13.5px; line-height:1.5;">
                                    <?php echo htmlentities($d_alert['message']); ?>
                                </p>
                                <span style="font-size:11.5px; color:#ef4444; font-weight:600;">
                                    <i class="fa fa-clock-o"></i> Reported on: <?php echo htmlentities($d_alert['created_at']); ?>
                                </span>
                            </div>
                        </div>
                        <div>
                            <a href="view-patient.php?viewid=<?php echo $target_pat_id; ?>" class="btn btn-danger" style="background:linear-gradient(135deg,#b91c1c,#ef4444); padding:9px 18px; font-size:13px; font-weight:700; border-radius:8px; box-shadow:0 3px 10px rgba(239,68,68,0.3);">
                                <i class="fa fa-heartbeat"></i> Open Patient Chart & Prescribe
                            </a>
                        </div>
                    </div>
                    <?php } ?>

                    <!-- KPI Stat Cards Row -->
                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box blue">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_appointments; ?></div>
                                    <div class="kpi-label">Total Appointments</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <div class="kpi-stat-card teal">
                                <div class="kpi-icon-box teal">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_patients; ?></div>
                                    <div class="kpi-label">Registered Patients</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <div class="kpi-stat-card amber">
                                <div class="kpi-icon-box amber">
                                    <i class="fa fa-heartbeat"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $active_appointments; ?></div>
                                    <div class="kpi-label">Active Consultations</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Clinical Actions -->
                    <div style="margin-top:10px; margin-bottom:24px;">
                        <h3 style="font-size:16px; font-weight:700; color:#1e293b; margin-bottom:16px;">
                            <i class="fa fa-bolt" style="color:#f59e0b; margin-right:8px;"></i>Clinical Practice Shortcuts
                        </h3>

                        <div class="row">
                            <!-- Action 1: Appointment History -->
                            <div class="col-md-4 col-sm-6">
                                <a href="appointment-history.php" class="action-box-card">
                                    <div class="action-icon-circle blue">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <h4 class="action-title">Appointments</h4>
                                    <p class="action-desc">Review your scheduled consultations, patient timeslots, and appointment statuses.</p>
                                    <span class="action-btn blue">
                                        <i class="fa fa-list"></i> View Appointments
                                    </span>
                                </a>
                            </div>

                            <!-- Action 2: Add Patient -->
                            <div class="col-md-4 col-sm-6">
                                <a href="add-patient.php" class="action-box-card">
                                    <div class="action-icon-circle teal">
                                        <i class="fa fa-user-plus"></i>
                                    </div>
                                    <h4 class="action-title">Add Patient</h4>
                                    <p class="action-desc">Register a new patient into your clinical roster and record their initial medical history.</p>
                                    <span class="action-btn teal">
                                        <i class="fa fa-plus-circle"></i> Add Patient
                                    </span>
                                </a>
                            </div>

                            <!-- Action 3: Manage Patients -->
                            <div class="col-md-4 col-sm-6">
                                <a href="manage-patient.php" class="action-box-card">
                                    <div class="action-icon-circle amber">
                                        <i class="fa fa-users"></i>
                                    </div>
                                    <h4 class="action-title">My Patients</h4>
                                    <p class="action-desc">Manage existing patient charts, update medical logs, and prescribe treatments.</p>
                                    <span class="action-btn amber">
                                        <i class="fa fa-folder-open"></i> Manage Roster
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Appointments Table -->
                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-clock-o" style="color:#0f4c81;"></i> Recent Patient Appointments
                            </h4>
                            <a href="appointment-history.php" class="btn btn-sm btn-default" style="font-weight:600; font-size:12px;">
                                View All &rarr;
                            </a>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th>Patient Name</th>
                                        <th>Consultation Fee</th>
                                        <th>Date & Time</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recent_sql = mysqli_query($con, "SELECT users.fullName as pname, appointment.* FROM appointment JOIN users ON users.id=appointment.userId WHERE appointment.doctorId='$doc_id' ORDER BY appointment.id DESC LIMIT 5");
                                    $has_records = false;
                                    while ($row = mysqli_fetch_array($recent_sql)) {
                                        $has_records = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:600; color:#1e293b;">
                                            <i class="fa fa-user" style="color:#00c9a7; margin-right:6px;"></i>
                                            <?php echo htmlentities($row['pname']); ?>
                                        </td>
                                        <td style="font-weight:600; color:#059669;">$<?php echo htmlentities($row['consultancyFees']); ?></td>
                                        <td>
                                            <span style="color:#1e293b; font-weight:500;"><?php echo htmlentities($row['appointmentDate']); ?></span>
                                            <small style="color:#94a3b8; display:block;"><?php echo htmlentities($row['appointmentTime']); ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                            if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 1)) {
                                                echo '<span class="hms-badge active"><i class="fa fa-check"></i> Confirmed</span>';
                                            } else if (($row['userStatus'] == 0) && ($row['doctorStatus'] == 1)) {
                                                echo '<span class="hms-badge cancelled"><i class="fa fa-times"></i> Cancelled by Patient</span>';
                                            } else if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 0)) {
                                                echo '<span class="hms-badge cancelled"><i class="fa fa-times"></i> Cancelled by You</span>';
                                            } else {
                                                echo '<span class="hms-badge pending"><i class="fa fa-clock-o"></i> Pending</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="appointment-history.php" class="btn btn-sm btn-default" style="padding:4px 10px; font-size:11.5px;">
                                                Manage
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>

                                    <?php if (!$has_records) { ?>
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:32px 16px; color:#94a3b8;">
                                            <i class="fa fa-calendar-o" style="font-size:32px; color:#cbd5e1; display:block; margin-bottom:10px;"></i>
                                            No appointments scheduled yet.
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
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
