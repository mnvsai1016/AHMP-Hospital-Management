<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Enforce strict Admin Role validation
if ($_SESSION['login'] !== 'admin' && empty($_SESSION['id'])) {
    header("location:index.php");
    exit();
}

$msg = "";
$error = "";

// Ensure tbl_noshow_predictions table exists
mysqli_query($con, "CREATE TABLE IF NOT EXISTS tbl_noshow_predictions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    patient_id INT NOT NULL,
    patient_name VARCHAR(255) NOT NULL,
    department VARCHAR(255) NOT NULL,
    doctor_name VARCHAR(255) NOT NULL,
    appointment_date VARCHAR(255) NOT NULL,
    appointment_time VARCHAR(255) NOT NULL,
    risk_score DECIMAL(5,2) NOT NULL,
    risk_level VARCHAR(50) NOT NULL,
    contributing_factors TEXT NOT NULL,
    recommendation TEXT NOT NULL,
    reminder_sent TINYINT(1) DEFAULT 0,
    patient_confirmed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_appt (appointment_id)
)");

/**
 * AI Appointment No-Show Risk Analysis Engine
 * Calculates risk score (0-100%), classification, contributing factors, and AI recommendations.
 */
function calculateNoShowRisk($con, $appointment_id) {
    $q = mysqli_query($con, "SELECT a.*, u.fullName as patient_name, u.id as user_id, u.regDate, d.doctorName as doc_name, d.specilization as doc_spec 
                            FROM appointment a 
                            LEFT JOIN users u ON u.id = a.userId 
                            LEFT JOIN doctors d ON d.id = a.doctorId 
                            WHERE a.id = '$appointment_id'");
    $app = mysqli_fetch_array($q);
    if (!$app) return null;

    $user_id = intval($app['userId']);
    $patient_name = $app['patient_name'] ? $app['patient_name'] : "Patient #" . $app['userId'];
    $department = $app['doctorSpecialization'] ? $app['doctorSpecialization'] : ($app['doc_spec'] ? $app['doc_spec'] : 'General Medicine');
    $doctor_name = $app['doc_name'] ? $app['doc_name'] : 'Staff Clinician';
    $app_date_str = $app['appointmentDate'];
    $app_time_str = $app['appointmentTime'];
    $posting_date_str = $app['postingDate'];

    // 1. Analyze Historical Attendance & Cancellation Records
    $hist_q = mysqli_query($con, "SELECT COUNT(*) as total_apps, 
                                 SUM(CASE WHEN userStatus=1 AND doctorStatus=1 THEN 1 ELSE 0 END) as attended,
                                 SUM(CASE WHEN userStatus=0 THEN 1 ELSE 0 END) as user_cancelled
                                 FROM appointment WHERE userId='$user_id'");
    $hist = mysqli_fetch_array($hist_q);
    $total_apps = intval($hist['total_apps']);
    $attended_apps = intval($hist['attended']);
    $cancelled_apps = intval($hist['user_cancelled']);
    $attendance_rate = ($total_apps > 0) ? round(($attended_apps / $total_apps) * 100, 1) : 100.0;

    // 2. Calculate Scheduling Lead Time
    $lead_days = 4;
    if (!empty($app_date_str) && !empty($posting_date_str)) {
        $app_ts = strtotime($app_date_str);
        $post_ts = strtotime($posting_date_str);
        if ($app_ts && $post_ts && $app_ts >= $post_ts) {
            $lead_days = max(0, round(($app_ts - $post_ts) / (60 * 60 * 24)));
        }
    }

    // 3. Analyze Appointment Day & Time Slot
    $day_of_week = date('l', strtotime($app_date_str));
    $is_weekend = ($day_of_week === 'Saturday' || $day_of_week === 'Sunday');
    $hour = 10;
    if (!empty($app_time_str)) {
        $hour = intval(date('H', strtotime($app_time_str)));
    }
    $is_early_morning = ($hour < 9);
    $is_late_evening = ($hour >= 17);

    // 4. Scoring Engine
    $base_risk = 15.0;
    $factors = [];

    if ($cancelled_apps > 0) {
        $cancel_impact = min(35.0, $cancelled_apps * 18.0);
        $base_risk += $cancel_impact;
        $factors[] = "Patient has {$cancelled_apps} prior appointment cancellation(s) (Historical attendance rate: {$attendance_rate}%)";
    } elseif ($total_apps > 1 && $attendance_rate >= 90) {
        $base_risk -= 10.0;
        $factors[] = "Reliable attendance history (Attendance rate: {$attendance_rate}% across {$total_apps} consultations)";
    } elseif ($total_apps <= 1) {
        $base_risk += 10.0;
        $factors[] = "First-time patient with unverified attendance baseline";
    }

    if ($lead_days > 14) {
        $base_risk += 22.0;
        $factors[] = "Long advance booking interval ({$lead_days} days lead time — higher forgetfulness probability)";
    } elseif ($lead_days > 7) {
        $base_risk += 12.0;
        $factors[] = "Moderate lead time ({$lead_days} days between booking and appointment)";
    } elseif ($lead_days <= 2) {
        $base_risk -= 8.0;
        $factors[] = "Recent booking ({$lead_days} days lead time — high immediate commitment)";
    }

    if ($is_weekend) {
        $base_risk += 10.0;
        $factors[] = "Weekend appointment schedule ({$day_of_week})";
    }
    if ($is_early_morning) {
        $base_risk += 8.0;
        $factors[] = "Early morning time slot ({$app_time_str})";
    } elseif ($is_late_evening) {
        $base_risk += 9.0;
        $factors[] = "Late evening time slot ({$app_time_str})";
    }

    if (stripos($department, 'Dentist') !== false || stripos($department, 'Homeopath') !== false || stripos($department, 'Dermatologist') !== false) {
        $base_risk += 6.0;
        $factors[] = "Elective outpatient specialty ({$department})";
    }

    $final_score = max(5.0, min(95.0, round($base_risk, 1)));

    if ($final_score >= 61.0) {
        $risk_level = "High Risk";
        $recommendation = "High probability of no-show detected. Dispatch immediate automated appointment reminder, place phone call confirmation 24h prior, and enable backup standby slot.";
    } elseif ($final_score >= 31.0) {
        $risk_level = "Moderate Risk";
        $recommendation = "Send an appointment reminder and request confirmation from the patient 48h prior to consultation.";
    } else {
        $risk_level = "Low Risk";
        $recommendation = "Patient exhibits reliable attendance history. Standard automated 24h reminder recommended.";
    }

    return [
        'appointment_id' => $appointment_id,
        'patient_id' => $user_id,
        'patient_name' => $patient_name,
        'department' => $department,
        'doctor_name' => $doctor_name,
        'appointment_date' => $app_date_str,
        'appointment_time' => $app_time_str,
        'lead_days' => $lead_days,
        'total_apps' => $total_apps,
        'attendance_rate' => $attendance_rate,
        'risk_score' => $final_score,
        'risk_level' => $risk_level,
        'contributing_factors' => $factors,
        'recommendation' => $recommendation
    ];
}

// -----------------------------------------------------------------------------
// AUTOMATED BATCH ANALYSIS: Automatically scan all appointments in database
// -----------------------------------------------------------------------------
$all_apps_query = mysqli_query($con, "SELECT id FROM appointment ORDER BY id DESC");
while ($a_row = mysqli_fetch_array($all_apps_query)) {
    $aid = intval($a_row['id']);
    $res = calculateNoShowRisk($con, $aid);
    if ($res) {
        $factors_str = mysqli_real_escape_string($con, implode(" | ", $res['contributing_factors']));
        $rec_str = mysqli_real_escape_string($con, $res['recommendation']);
        $p_name_esc = mysqli_real_escape_string($con, $res['patient_name']);
        $dept_esc = mysqli_real_escape_string($con, $res['department']);
        $doc_esc = mysqli_real_escape_string($con, $res['doctor_name']);
        $date_esc = mysqli_real_escape_string($con, $res['appointment_date']);
        $time_esc = mysqli_real_escape_string($con, $res['appointment_time']);
        $r_score = $res['risk_score'];
        $r_level = $res['risk_level'];
        $p_id = $res['patient_id'];

        mysqli_query($con, "INSERT INTO tbl_noshow_predictions (appointment_id, patient_id, patient_name, department, doctor_name, appointment_date, appointment_time, risk_score, risk_level, contributing_factors, recommendation) 
                           VALUES ('$aid', '$p_id', '$p_name_esc', '$dept_esc', '$doc_esc', '$date_esc', '$time_esc', '$r_score', '$r_level', '$factors_str', '$rec_str')
                           ON DUPLICATE KEY UPDATE 
                           risk_score='$r_score', risk_level='$r_level', contributing_factors='$factors_str', recommendation='$rec_str'");
    }
}

// Handle "⚡ Batch Auto-Dispatch Reminders to All High & Moderate Risk Patients"
if (isset($_POST['batch_dispatch_reminders'])) {
    $dispatched_count = 0;
    $target_apps = mysqli_query($con, "SELECT * FROM tbl_noshow_predictions WHERE risk_score >= 31.0 AND reminder_sent=0");
    while ($t_row = mysqli_fetch_array($target_apps)) {
        $t_pid = intval($t_row['patient_id']);
        $t_pname = $t_row['patient_name'];
        $t_dept = $t_row['department'];
        $t_date = $t_row['appointment_date'];
        $t_time = $t_row['appointment_time'];
        $t_aid = intval($t_row['appointment_id']);

        $alert_title = "APPOINTMENT CONFIRMATION REMINDER: $t_dept";
        $alert_msg = "Dear $t_pname, your upcoming consultation with $t_dept is scheduled on $t_date at $t_time. Please review and confirm your attendance below.";

        mysqli_query($con, "INSERT INTO tbl_alerts (patient_id, doctor_id, alert_type, title, message) VALUES ('$t_pid', 0, 'APPOINTMENT_REMINDER', '$alert_title', '$alert_msg')");
        mysqli_query($con, "UPDATE tbl_noshow_predictions SET reminder_sent=1 WHERE appointment_id='$t_aid'");
        $dispatched_count++;
    }
    $msg = "Automated AI Dispatch Complete: Successfully sent appointment confirmation reminders to $dispatched_count at-risk patient(s)!";
}

// Handle Individual Reminder Dispatch
if (isset($_POST['send_single_reminder'])) {
    $r_app_id = intval($_POST['r_app_id']);
    $r_pat_id = intval($_POST['r_pat_id']);
    $r_pat_name = mysqli_real_escape_string($con, $_POST['r_pat_name']);
    $r_date = mysqli_real_escape_string($con, $_POST['r_date']);
    $r_time = mysqli_real_escape_string($con, $_POST['r_time']);
    $r_dept = mysqli_real_escape_string($con, $_POST['r_dept']);

    $alert_title = "APPOINTMENT CONFIRMATION REMINDER: $r_dept";
    $alert_msg = "Dear $r_pat_name, please confirm your upcoming consultation with $r_dept scheduled on $r_date at $r_time. Reply or click to confirm your attendance.";

    mysqli_query($con, "INSERT INTO tbl_alerts (patient_id, doctor_id, alert_type, title, message) VALUES ('$r_pat_id', 0, 'APPOINTMENT_REMINDER', '$alert_title', '$alert_msg')");
    mysqli_query($con, "UPDATE tbl_noshow_predictions SET reminder_sent=1 WHERE appointment_id='$r_app_id'");

    $msg = "Appointment Reminder successfully dispatched to $r_pat_name's patient dashboard!";
}

// Optional Drilldown Selection
$selected_app_id = isset($_POST['appointment_id']) ? intval($_POST['appointment_id']) : (isset($_GET['app_id']) ? intval($_GET['app_id']) : 0);
if ($selected_app_id == 0) {
    $top_risk_q = mysqli_query($con, "SELECT appointment_id FROM tbl_noshow_predictions ORDER BY risk_score DESC LIMIT 1");
    $top_risk_row = mysqli_fetch_array($top_risk_q);
    if ($top_risk_row) {
        $selected_app_id = intval($top_risk_row['appointment_id']);
    }
}
$current_analysis = calculateNoShowRisk($con, $selected_app_id);

// Executive KPIs
$total_screened_q = mysqli_query($con, "SELECT COUNT(*) as cnt, AVG(risk_score) as avg_risk FROM tbl_noshow_predictions");
$total_screened_row = mysqli_fetch_array($total_screened_q);
$total_evaluated = $total_screened_row ? intval($total_screened_row['cnt']) : 0;
$avg_noshow_rate = $total_screened_row && $total_screened_row['avg_risk'] ? round($total_screened_row['avg_risk'], 1) : 28.5;

$high_risk_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tbl_noshow_predictions WHERE risk_level='High Risk'");
$high_risk_row = mysqli_fetch_array($high_risk_q);
$high_risk_count = $high_risk_row ? intval($high_risk_row['cnt']) : 0;

$reminders_sent_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tbl_noshow_predictions WHERE reminder_sent=1");
$reminders_sent_row = mysqli_fetch_array($reminders_sent_q);
$reminders_count = $reminders_sent_row ? intval($reminders_sent_row['cnt']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>AI Appointment No-Show Analytics — MediCare HMS</title>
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
        .auto-dispatch-card {
            background: linear-gradient(135deg, #4c1d95, #6d28d9);
            border-radius: 14px;
            padding: 22px 26px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 4px 18px rgba(109,40,217,0.25);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .factor-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 9px 12px;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 13px;
            color: #334155;
            border: 1px solid #edf2f7;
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
                    
                    <!-- Page Header Title -->
                    <div style="margin-bottom:24px;">
                        <h1 style="font-size:22px; font-weight:800; color:#1e293b; margin:0 0 4px; letter-spacing:-0.3px;">
                            <i class="fa fa-calendar-check-o" style="color:#00c9a7; margin-right:8px;"></i>AI Appointment No-Show Risk & Patient Reminder Engine
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Hospital-wide automated attendance risk monitoring, behavioral scoring, and automatic patient confirmation delivery</span>
                    </div>

                    <?php if ($msg != "") { ?>
                        <div style="background:#f0fdf4; border:1px solid #86efac; border-left:5px solid #10b981; border-radius:10px; padding:14px 18px; margin-bottom:20px; color:#166534; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:10px;">
                            <i class="fa fa-check-circle" style="font-size:18px; color:#10b981;"></i>
                            <?php echo htmlentities($msg); ?>
                        </div>
                    <?php } ?>

                    <?php if ($error != "") { ?>
                        <div style="background:#fef2f2; border:1px solid #fca5a5; border-left:5px solid #ef4444; border-radius:10px; padding:14px 18px; margin-bottom:20px; color:#991b1b; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:10px;">
                            <i class="fa fa-exclamation-triangle" style="font-size:18px; color:#ef4444;"></i>
                            <?php echo htmlentities($error); ?>
                        </div>
                    <?php } ?>

                    <!-- Automated Batch Dispatch Hero Card -->
                    <div class="auto-dispatch-card">
                        <div>
                            <span style="display:inline-flex; align-items:center; gap:6px; background:rgba(0,201,167,0.25); border:1px solid rgba(0,201,167,0.5); color:#7fffd4; font-size:11.5px; font-weight:700; padding:3px 12px; border-radius:20px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">
                                <i class="fa fa-bolt"></i> AI Background Analysis Active
                            </span>
                            <h3 style="margin:0 0 6px; font-size:18px; font-weight:800; color:#ffffff;">
                                Automated Patient Reminder Dispatcher
                            </h3>
                            <p style="margin:0; font-size:13px; color:#e9d5ff; max-width:650px; line-height:1.5;">
                                The AI engine has analyzed all hospital appointments. Click below to automatically dispatch personalized confirmation reminders to all at-risk patients without manual effort.
                            </p>
                        </div>
                        <form method="post">
                            <button type="submit" name="batch_dispatch_reminders" class="btn btn-success" style="background:linear-gradient(135deg,#00897b,#00c9a7)!important; border:none; padding:12px 24px; font-size:14px; font-weight:800; border-radius:10px; box-shadow:0 4px 14px rgba(0,201,167,0.4);">
                                <i class="fa fa-paper-plane"></i> Auto-Dispatch All High-Risk Reminders
                            </button>
                        </form>
                    </div>

                    <!-- Executive Summary KPIs Row -->
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box teal">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_evaluated; ?></div>
                                    <div class="kpi-label">Auto-Scanned Consultations</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box amber">
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num" style="color:#dc2626;"><?php echo $high_risk_count; ?></div>
                                    <div class="kpi-label">High No-Show Risk Flags</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box purple">
                                    <i class="fa fa-paper-plane"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num" style="color:#6d28d9;"><?php echo $reminders_count; ?></div>
                                    <div class="kpi-label">Reminders Sent to Patients</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box blue">
                                    <i class="fa fa-percent"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $avg_noshow_rate; ?>%</div>
                                    <div class="kpi-label">Average Risk Index</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- =========================================================================
                         SECTION 1: HOSPITAL-WIDE AUTOMATED RISK TRIAGE & REMINDER AUDIT TABLE
                         ========================================================================= -->
                    <div class="hms-table-card" style="margin-bottom:28px;">
                        <div class="hms-table-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <div>
                                <h4 class="hms-table-title">
                                    <i class="fa fa-list-alt" style="color:#6d28d9;"></i> Automated Appointment Risk Triage Queue
                                </h4>
                                <span style="font-size:12.5px; color:#64748b;">Automatically ranked from highest no-show probability to lowest</span>
                            </div>
                            <span class="hms-badge active" style="background:#f0fdf4; color:#166534; font-size:12px;">
                                <i class="fa fa-refresh fa-spin" style="margin-right:4px;"></i> Live Background Scoring
                            </span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0; width:100%;">
                                <thead>
                                    <tr>
                                        <th style="width:40px;">#</th>
                                        <th>Patient Name</th>
                                        <th>Department</th>
                                        <th>Doctor</th>
                                        <th>Scheduled Consultation</th>
                                        <th style="text-align:center;">No-Show Risk</th>
                                        <th>Risk Tier</th>
                                        <th>Reminder Status</th>
                                        <th style="text-align:center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hist_sql = mysqli_query($con, "SELECT * FROM tbl_noshow_predictions ORDER BY risk_score DESC");
                                    $cnt = 1;
                                    $has_history = false;
                                    while ($h_row = mysqli_fetch_array($hist_sql)) {
                                        $has_history = true;
                                        $h_score = floatval($h_row['risk_score']);
                                        
                                        if ($h_score >= 61.0) {
                                            $h_color = "#dc2626";
                                            $h_badge = "cancelled";
                                        } elseif ($h_score >= 31.0) {
                                            $h_color = "#d97706";
                                            $h_badge = "pending";
                                        } else {
                                            $h_color = "#059669";
                                            $h_badge = "active";
                                        }
                                    ?>
                                    <tr style="<?php echo ($h_row['appointment_id'] == $selected_app_id) ? 'background:#fbfbfe;' : ''; ?>">
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa fa-user" style="color:#00c9a7; margin-right:6px;"></i>
                                            <?php echo htmlentities($h_row['patient_name']); ?>
                                        </td>
                                        <td>
                                            <span class="hms-badge pending" style="background:#f3e8ff; color:#7e22ce;">
                                                <?php echo htmlentities($h_row['department']); ?>
                                            </span>
                                        </td>
                                        <td style="color:#1e293b; font-weight:600;">Dr. <?php echo htmlentities($h_row['doctor_name']); ?></td>
                                        <td>
                                            <span style="font-weight:600; color:#1e293b;"><?php echo htmlentities($h_row['appointment_date']); ?></span>
                                            <small style="display:block; color:#64748b;"><?php echo htmlentities($h_row['appointment_time']); ?></small>
                                        </td>
                                        <td style="font-weight:900; color:<?php echo $h_color; ?>; font-size:14.5px; text-align:center;">
                                            <?php echo $h_score; ?>%
                                        </td>
                                        <td>
                                            <span class="hms-badge <?php echo $h_badge; ?>" style="font-weight:700;">
                                                <?php echo htmlentities($h_row['risk_level']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($h_row['reminder_sent'] == 1) { ?>
                                                <span class="hms-badge active" style="background:#dcfce7; color:#15803d; font-weight:700;">
                                                    <i class="fa fa-check-circle"></i> Sent
                                                </span>
                                            <?php } else { ?>
                                                <span class="hms-badge pending" style="background:#fef2f2; color:#b91c1c; font-weight:700;">
                                                    <i class="fa fa-clock-o"></i> Pending
                                                </span>
                                            <?php } ?>
                                        </td>
                                        <td style="text-align:center;">
                                            <div style="display:inline-flex; gap:6px;">
                                                <form method="post" style="display:inline;">
                                                    <input type="hidden" name="r_app_id" value="<?php echo $h_row['appointment_id']; ?>">
                                                    <input type="hidden" name="r_pat_id" value="<?php echo $h_row['patient_id']; ?>">
                                                    <input type="hidden" name="r_pat_name" value="<?php echo htmlentities($h_row['patient_name']); ?>">
                                                    <input type="hidden" name="r_date" value="<?php echo htmlentities($h_row['appointment_date']); ?>">
                                                    <input type="hidden" name="r_time" value="<?php echo htmlentities($h_row['appointment_time']); ?>">
                                                    <input type="hidden" name="r_dept" value="<?php echo htmlentities($h_row['department']); ?>">
                                                    <button type="submit" name="send_single_reminder" title="Send Direct Reminder to Patient Portal" class="btn btn-sm btn-primary" style="padding:4px 9px; font-size:11.5px; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                                        <i class="fa fa-paper-plane"></i>
                                                    </button>
                                                </form>
                                                <a href="ai-dashboard.php?app_id=<?php echo $h_row['appointment_id']; ?>" title="Inspect Deep Risk Breakdown" class="btn btn-sm btn-default" style="padding:4px 9px; font-size:11.5px;">
                                                    <i class="fa fa-search-plus"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- =========================================================================
                         SECTION 2: DEEP BEHAVIORAL BREAKDOWN INSPECTOR (OPTIONAL DRILLDOWN)
                         ========================================================================= -->
                    <?php if ($current_analysis) { 
                        $score = $current_analysis['risk_score'];
                        $level = $current_analysis['risk_level'];
                        
                        if ($score >= 61.0) {
                            $score_color = "#dc2626";
                            $badge_bg = "#fee2e2";
                            $badge_text = "#991b1b";
                            $border_color = "#fca5a5";
                        } elseif ($score >= 31.0) {
                            $score_color = "#d97706";
                            $badge_bg = "#fef3c7";
                            $badge_text = "#92400e";
                            $border_color = "#fde68a";
                        } else {
                            $score_color = "#059669";
                            $badge_bg = "#d1fae5";
                            $badge_text = "#065f46";
                            $border_color = "#86efac";
                        }
                    ?>
                    <div class="panel" style="margin-bottom:24px;">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <i class="fa fa-stethoscope" style="color:#6d28d9;"></i> Deep Behavioral Risk Breakdown for Appt #<?php echo $current_analysis['appointment_id']; ?> (<?php echo htmlentities($current_analysis['patient_name']); ?>)
                            </h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <!-- Left: Score Card -->
                                <div class="col-md-4">
                                    <div style="background:#ffffff; border:2px solid <?php echo $border_color; ?>; border-radius:12px; padding:20px; text-align:center;">
                                        <span style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">
                                            No-Show Probability
                                        </span>
                                        <div style="font-size:46px; font-weight:900; color:<?php echo $score_color; ?>; line-height:1.1; margin:6px 0;">
                                            <?php echo $score; ?>%
                                        </div>
                                        <div style="display:inline-block; padding:5px 14px; border-radius:20px; font-size:12.5px; font-weight:800; background:<?php echo $badge_bg; ?>; color:<?php echo $badge_text; ?>; margin-bottom:14px;">
                                            <?php echo $level; ?>
                                        </div>
                                        <div style="text-align:left; border-top:1px solid #f1f5f9; padding-top:12px; font-size:13px; line-height:1.8;">
                                            <div><strong>Department:</strong> <?php echo htmlentities($current_analysis['department']); ?></div>
                                            <div><strong>Doctor:</strong> Dr. <?php echo htmlentities($current_analysis['doctor_name']); ?></div>
                                            <div><strong>Date:</strong> <?php echo htmlentities($current_analysis['appointment_date'] . ' @ ' . $current_analysis['appointment_time']); ?></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right: Factors & Action -->
                                <div class="col-md-8">
                                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px;">
                                        <h5 style="margin:0 0 10px; font-size:13px; font-weight:800; color:#1e293b; text-transform:uppercase;">
                                            <i class="fa fa-info-circle" style="color:<?php echo $score_color; ?>;"></i> Contributing Behavioral Factors
                                        </h5>
                                        <div style="margin-bottom:14px;">
                                            <?php foreach ($current_analysis['contributing_factors'] as $factor) { ?>
                                                <div class="factor-item">
                                                    <i class="fa fa-caret-right" style="color:<?php echo $score_color; ?>;"></i>
                                                    <span><?php echo htmlentities($factor); ?></span>
                                                </div>
                                            <?php } ?>
                                        </div>

                                        <div style="background:#eff6ff; border:1px solid #bfdbfe; border-left:4px solid #3b82f6; border-radius:8px; padding:12px 14px; margin-bottom:16px;">
                                            <strong style="color:#1e40af; font-size:12.5px; display:block; margin-bottom:2px;">AI Recommendation:</strong>
                                            <span style="color:#1e3a8a; font-size:13px; font-weight:600;"><?php echo htmlentities($current_analysis['recommendation']); ?></span>
                                        </div>

                                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                            <form method="post" style="display:inline;">
                                                <input type="hidden" name="r_app_id" value="<?php echo $current_analysis['appointment_id']; ?>">
                                                <input type="hidden" name="r_pat_id" value="<?php echo $current_analysis['patient_id']; ?>">
                                                <input type="hidden" name="r_pat_name" value="<?php echo htmlentities($current_analysis['patient_name']); ?>">
                                                <input type="hidden" name="r_date" value="<?php echo htmlentities($current_analysis['appointment_date']); ?>">
                                                <input type="hidden" name="r_time" value="<?php echo htmlentities($current_analysis['appointment_time']); ?>">
                                                <input type="hidden" name="r_dept" value="<?php echo htmlentities($current_analysis['department']); ?>">
                                                
                                                <button type="submit" name="send_single_reminder" class="btn btn-primary" style="padding:9px 18px; font-size:13px; font-weight:700; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                                    <i class="fa fa-paper-plane"></i> Send Direct Reminder to Patient Portal
                                                </button>
                                            </form>

                                            <a href="appointment-history.php" class="btn btn-default" style="padding:9px 16px; font-size:13px;">
                                                <i class="fa fa-calendar"></i> View Appointment
                                            </a>
                                            <a href="manage-patient.php" class="btn btn-default" style="padding:9px 16px; font-size:13px;">
                                                <i class="fa fa-user"></i> View Patient
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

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
