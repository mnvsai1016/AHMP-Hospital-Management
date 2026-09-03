<?php
error_reporting(0);
$doc_id = isset($_SESSION['id']) ? intval($_SESSION['id']) : 0;

// Get doctor name and specialty
$doc_q = mysqli_query($con, "SELECT doctorName, specilization FROM doctors WHERE id='$doc_id'");
$doc_row = mysqli_fetch_array($doc_q);
$doctor_name = $doc_row ? htmlentities($doc_row['doctorName']) : 'Doctor';
$doctor_spec = $doc_row ? htmlentities($doc_row['specilization']) : '';
$initials = strtoupper(substr($doctor_name, 0, 1));

// Count critical alerts for this doctor
$dalert_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tbl_alerts WHERE (doctor_id='$doc_id' OR doctor_id=0) AND is_read=0");
$dalert_row = mysqli_fetch_array($dalert_q);
$doc_alerts = $dalert_row ? intval($dalert_row['cnt']) : 0;
?>
<header class="navbar navbar-default navbar-static-top">
    <div class="navbar-header" style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:13.5px; font-weight:700; color:#0f4c81; background:#f0f6ff; border:1px solid #bfdbfe; padding:6px 14px; border-radius:20px; display:inline-flex; align-items:center; gap:8px;">
            <i class="fa fa-stethoscope" style="color:#0f4c81; font-size:15px;"></i>Clinical Care Department
        </span>
    </div>

    <div class="navbar-collapse collapse">
        <ul class="nav navbar-right" style="display:flex;align-items:center;gap:12px;margin:0;padding:0;float:right;">

            <li class="hidden-xs">
                <span style="font-size:12px;color:#0f4c81;background:rgba(15,76,129,0.1);border:1px solid rgba(15,76,129,0.25);font-weight:700;padding:5px 14px;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px;">
                    <i class="fa fa-user-md" style="margin-right:4px;"></i> Doctor Portal
                </span>
            </li>

            <!-- Alert Bell -->
            <li>
                <a href="appointment-history.php" class="notif-bell-btn" title="Patient Alerts">
                    <i class="fa fa-bell"></i>
                    <?php if ($doc_alerts > 0): ?>
                    <span class="notif-badge-dot"><?php echo $doc_alerts; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Add Patient Quick Link -->
            <li class="hidden-xs">
                <a href="add-patient.php" style="display:flex;align-items:center;gap:7px;padding:8px 18px;background:linear-gradient(135deg,#00897b,#00c9a7);color:#fff;border-radius:20px;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 3px 10px rgba(0,201,167,0.3);">
                    <i class="fa fa-user-plus"></i>
                    <span>Add Patient</span>
                </a>
            </li>

            <!-- User Dropdown -->
            <li class="dropdown current-user">
                <a href="#" class="user-dropdown-btn dropdown-toggle" data-toggle="dropdown">
                    <div class="user-avatar-circle" style="background:linear-gradient(135deg,#0f4c81,#1e88e5);"><?php echo $initials; ?></div>
                    <div class="hidden-xs" style="text-align:left;">
                        <div style="font-size:13px;font-weight:700;color:#1e293b;line-height:1.2;">Dr. <?php echo $doctor_name; ?></div>
                        <div style="font-size:11px;color:#64748b;"><?php echo $doctor_spec; ?></div>
                    </div>
                    <i class="fa fa-chevron-down" style="font-size:10px;color:#94a3b8;margin-right:2px;"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-right" style="border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.12);border:1px solid #e2e8f0;padding:8px;">
                    <li style="padding:8px 14px 6px;border-bottom:1px solid #f1f5f9;margin-bottom:4px;">
                        <small style="font-size:11px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Practicing Clinician</small>
                        <div style="font-weight:700;color:#1e293b;font-size:13.5px;">Dr. <?php echo $doctor_name; ?></div>
                        <div style="font-size:12px;color:#64748b;"><?php echo $doctor_spec; ?></div>
                    </li>
                    <li><a href="edit-profile.php" style="padding:8px 12px;border-radius:6px;font-size:13px;"><i class="fa fa-user" style="color:#0f4c81;margin-right:8px;"></i> My Profile</a></li>
                    <li><a href="change-password.php" style="padding:8px 12px;border-radius:6px;font-size:13px;"><i class="fa fa-lock" style="color:#64748b;margin-right:8px;"></i> Change Password</a></li>
                    <li role="separator" style="border-top:1px solid #f1f5f9;margin:4px 0;"></li>
                    <li><a href="logout.php" style="padding:8px 12px;border-radius:6px;font-size:13px;color:#ef4444!important;"><i class="fa fa-sign-out" style="color:#ef4444;margin-right:8px;"></i> Sign Out</a></li>
                </ul>
            </li>
        </ul>
    </div>
</header>