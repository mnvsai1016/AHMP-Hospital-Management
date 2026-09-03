<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$p_id = intval($_SESSION['id']);

// Fetch Patient Info
$u_query = mysqli_query($con, "SELECT fullName, email, regDate FROM users WHERE id='$p_id'");
$user_data = mysqli_fetch_array($u_query);
$patient_name = $user_data ? htmlentities($user_data['fullName']) : 'Valued Patient';
$patient_email = $user_data ? $user_data['email'] : '';

// Count Stats
$total_appts_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM appointment WHERE userId='$p_id'");
$total_appts_row = mysqli_fetch_array($total_appts_q);
$total_appointments = $total_appts_row ? intval($total_appts_row['cnt']) : 0;

$active_appts_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM appointment WHERE userId='$p_id' AND userStatus='1' AND doctorStatus='1'");
$active_appts_row = mysqli_fetch_array($active_appts_q);
$active_appointments = $active_appts_row ? intval($active_appts_row['cnt']) : 0;

$med_hist_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tblmedicalhistory JOIN tblpatient ON tblmedicalhistory.PatientID=tblpatient.ID WHERE tblpatient.PatientEmail='$patient_email'");
$med_hist_row = mysqli_fetch_array($med_hist_q);
$med_records_count = $med_hist_row ? intval($med_hist_row['cnt']) : 0;

$msg = "";
if (isset($_POST['confirm_attendance'])) {
    $c_alert_id = intval($_POST['confirmed_alert_id']);
    mysqli_query($con, "UPDATE tbl_alerts SET is_read=1 WHERE id='$c_alert_id' AND patient_id='$p_id'");
    mysqli_query($con, "UPDATE tbl_noshow_predictions SET patient_confirmed=1 WHERE patient_id='$p_id'");
    $msg = "Thank you! Your appointment attendance has been successfully confirmed with our clinic.";
}

// Fetch Alerts
$alert_chk = mysqli_query($con, "SELECT * FROM tbl_alerts WHERE patient_id='$p_id' AND is_read=0 ORDER BY id DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Dashboard — MediCare HMS</title>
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
                    
                    <!-- Page Header Title (No Breadcrumb) -->
                    <div style="margin-bottom:24px;">
                        <h1 style="font-size:22px; font-weight:800; color:#1e293b; margin:0 0 4px; letter-spacing:-0.3px;">
                            <i class="fa fa-th-large" style="color:#00c9a7; margin-right:8px;"></i>Patient Dashboard
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Overview of your appointments, medical records, and health alerts</span>
                    </div>

                    <?php if ($msg != "") { ?>
                        <div style="background:#f0fdf4; border:1px solid #86efac; border-left:5px solid #10b981; border-radius:10px; padding:14px 18px; margin-bottom:20px; color:#166534; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:10px;">
                            <i class="fa fa-check-circle" style="font-size:18px; color:#10b981;"></i>
                            <?php echo htmlentities($msg); ?>
                        </div>
                    <?php } ?>

                    <!-- Welcome Hero Banner -->
                    <div class="hms-hero-card">
                        <div style="position:relative; z-index:2;">
                            <span style="display:inline-flex; align-items:center; gap:6px; background:rgba(0,201,167,0.2); border:1px solid rgba(0,201,167,0.4); color:#7fffd4; font-size:11px; font-weight:700; padding:4px 12px; border-radius:20px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:12px;">
                                <i class="fa fa-check-circle"></i> Patient Portal Active
                            </span>
                            <h2>Welcome back, <?php echo $patient_name; ?>! 👋</h2>
                            <p>Here is your daily medical care overview. You have <strong><?php echo $active_appointments; ?> confirmed appointment(s)</strong> scheduled.</p>
                            
                            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                <a href="book-appointment.php" class="btn btn-primary" style="background:linear-gradient(135deg,#00897b,#00c9a7)!important; border-radius:8px!important; font-weight:700; padding:10px 20px; box-shadow:0 4px 14px rgba(0,201,167,0.4);">
                                    <i class="fa fa-calendar"></i> Book New Appointment
                                </a>
                                <a href="appointment-history.php" class="btn btn-default" style="background:rgba(255,255,255,0.12)!important; color:#fff!important; border:1px solid rgba(255,255,255,0.3)!important; border-radius:8px!important; font-weight:600; padding:10px 18px;">
                                    <i class="fa fa-list-alt"></i> View History
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Health Risk & Appointment Confirmation Alerts (if any exist) -->
                    <?php 
                    while ($alert_row = mysqli_fetch_array($alert_chk)) {
                        $is_reminder = ($alert_row['alert_type'] == 'APPOINTMENT_REMINDER');
                    ?>
                    <?php if ($is_reminder) { ?>
                        <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe); border:1px solid #93c5fd; border-left:5px solid #3b82f6; border-radius:12px; padding:18px 22px; margin-bottom:22px; display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:14px; box-shadow:0 4px 15px rgba(59,130,246,0.12);">
                            <div style="display:flex; align-items:flex-start; gap:14px; flex:1; min-width:280px;">
                                <div style="width:40px; height:40px; border-radius:50%; background:#dbeafe; border:2px solid #3b82f6; display:flex; align-items:center; justify-content:center; color:#1d4ed8; font-size:18px; flex-shrink:0;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div>
                                    <span style="display:inline-block; font-size:11px; font-weight:800; background:#3b82f6; color:#fff; padding:2px 8px; border-radius:12px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px;">
                                        Action Required
                                    </span>
                                    <h4 style="margin:0 0 4px; color:#1e40af; font-size:15px; font-weight:800;">
                                        <?php echo htmlentities($alert_row['title']); ?>
                                    </h4>
                                    <p style="margin:0 0 8px; color:#1e3a8a; font-size:13.5px; line-height:1.5;">
                                        <?php echo htmlentities($alert_row['message']); ?>
                                    </p>
                                    <span style="font-size:11.5px; color:#60a5fa; font-weight:600;">
                                        <i class="fa fa-clock-o"></i> Dispatched: <?php echo htmlentities($alert_row['created_at']); ?>
                                    </span>
                                </div>
                            </div>
                            <div style="align-self:center;">
                                <form method="post">
                                    <input type="hidden" name="confirmed_alert_id" value="<?php echo $alert_row['id']; ?>">
                                    <button type="submit" name="confirm_attendance" class="btn btn-primary" style="background:linear-gradient(135deg,#2563eb,#3b82f6)!important; border:none; padding:10px 20px; font-size:13px; font-weight:700; border-radius:8px; box-shadow:0 3px 10px rgba(37,99,235,0.3);">
                                        <i class="fa fa-check"></i> I Confirm My Attendance
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div style="background:linear-gradient(135deg,#fef2f2,#fee2e2); border:1px solid #fca5a5; border-left:5px solid #ef4444; border-radius:12px; padding:16px 20px; margin-bottom:22px; display:flex; align-items:flex-start; gap:14px; box-shadow:0 4px 15px rgba(239,68,68,0.12);">
                            <div style="width:38px; height:38px; border-radius:50%; background:#fee2e2; border:2px solid #ef4444; display:flex; align-items:center; justify-content:center; color:#ef4444; font-size:16px; flex-shrink:0;">
                                <i class="fa fa-bell"></i>
                            </div>
                            <div style="flex:1;">
                                <h4 style="margin:0 0 4px; color:#991b1b; font-size:15px; font-weight:700;">
                                    <?php echo htmlentities($alert_row['title']); ?>
                                </h4>
                                <p style="margin:0 0 6px; color:#b91c1c; font-size:13.5px; line-height:1.5;">
                                    <?php echo htmlentities($alert_row['message']); ?>
                                </p>
                                <span style="font-size:11.5px; color:#ef4444; font-weight:600;">
                                    <i class="fa fa-clock-o"></i> Issued: <?php echo htmlentities($alert_row['created_at']); ?>
                                </span>
                            </div>
                        </div>
                    <?php } ?>
                    <?php } ?>

                    <!-- KPI Stat Cards Row -->
                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box teal">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_appointments; ?></div>
                                    <div class="kpi-label">Total Appointments</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <div class="kpi-stat-card blue">
                                <div class="kpi-icon-box blue">
                                    <i class="fa fa-heartbeat"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $med_records_count; ?></div>
                                    <div class="kpi-label">Medical Records Logged</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <div class="kpi-stat-card amber">
                                <div class="kpi-icon-box amber">
                                    <i class="fa fa-user"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num">Active</div>
                                    <div class="kpi-label">Patient Profile Status</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Action Cards -->
                    <div style="margin-top:10px; margin-bottom:24px;">
                        <h3 style="font-size:16px; font-weight:700; color:#1e293b; margin-bottom:16px;">
                            <i class="fa fa-bolt" style="color:#f59e0b; margin-right:8px;"></i>Quick Healthcare Actions
                        </h3>

                        <div class="row">
                            <!-- Action 1: My Profile -->
                            <div class="col-md-4 col-sm-6">
                                <a href="edit-profile.php" class="action-box-card">
                                    <div class="action-icon-circle amber">
                                        <i class="fa fa-user"></i>
                                    </div>
                                    <h4 class="action-title">My Profile</h4>
                                    <p class="action-desc">Update your contact details, residential address, and profile credentials.</p>
                                    <span class="action-btn amber">
                                        <i class="fa fa-pencil"></i> Edit Profile
                                    </span>
                                </a>
                            </div>

                            <!-- Action 2: My Appointments -->
                            <div class="col-md-4 col-sm-6">
                                <a href="appointment-history.php" class="action-box-card">
                                    <div class="action-icon-circle blue">
                                        <i class="fa fa-list-alt"></i>
                                    </div>
                                    <h4 class="action-title">Appointment History</h4>
                                    <p class="action-desc">Track consultation status, doctor details, and past appointment logs.</p>
                                    <span class="action-btn blue">
                                        <i class="fa fa-list"></i> View History
                                    </span>
                                </a>
                            </div>

                            <!-- Action 3: Book Appointment -->
                            <div class="col-md-4 col-sm-6">
                                <a href="book-appointment.php" class="action-box-card">
                                    <div class="action-icon-circle teal">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <h4 class="action-title">Book Appointment</h4>
                                    <p class="action-desc">Choose a doctor by specialization, pick an available slot, and book instantly.</p>
                                    <span class="action-btn teal">
                                        <i class="fa fa-plus-circle"></i> Book Now
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Appointments Overview -->
                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-clock-o" style="color:#00c9a7;"></i> Recent Appointments
                            </h4>
                            <a href="appointment-history.php" class="btn btn-sm btn-default" style="font-weight:600; font-size:12px;">
                                View All &rarr;
                            </a>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th>Doctor Name</th>
                                        <th>Specialization</th>
                                        <th>Consultation Fee</th>
                                        <th>Date & Time</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recent_sql = mysqli_query($con, "SELECT doctors.doctorName as docname, appointment.* FROM appointment JOIN doctors ON doctors.id=appointment.doctorId WHERE appointment.userId='$p_id' ORDER BY appointment.id DESC LIMIT 5");
                                    $has_records = false;
                                    while ($row = mysqli_fetch_array($recent_sql)) {
                                        $has_records = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:600; color:#1e293b;">
                                            <i class="fa fa-user-md" style="color:#0f4c81; margin-right:6px;"></i>
                                            Dr. <?php echo htmlentities($row['docname']); ?>
                                        </td>
                                        <td><span style="color:#64748b;"><?php echo htmlentities($row['doctorSpecialization']); ?></span></td>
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
                                                echo '<span class="hms-badge cancelled"><i class="fa fa-times"></i> Cancelled by You</span>';
                                            } else if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 0)) {
                                                echo '<span class="hms-badge cancelled"><i class="fa fa-times"></i> Cancelled by Doctor</span>';
                                            } else {
                                                echo '<span class="hms-badge pending"><i class="fa fa-clock-o"></i> Pending</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="appointment-history.php" class="btn btn-sm btn-default" style="padding:4px 10px; font-size:11.5px;">
                                                Details
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>

                                    <?php if (!$has_records) { ?>
                                    <tr>
                                        <td colspan="6" style="text-align:center; padding:32px 16px; color:#94a3b8;">
                                            <i class="fa fa-calendar-o" style="font-size:32px; color:#cbd5e1; display:block; margin-bottom:10px;"></i>
                                            No appointment history yet. <a href="book-appointment.php" style="color:#00c9a7; font-weight:600;">Book your first appointment</a>!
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
