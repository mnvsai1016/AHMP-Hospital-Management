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

// Handle Bed Allocation to a Patient
if (isset($_POST['allocate_bed'])) {
    $bed_id = intval($_POST['bed_id']);
    $patient_id = intval($_POST['patient_id']);
    $notes = mysqli_real_escape_string($con, $_POST['diagnosis_notes']);
    $doctor = mysqli_real_escape_string($con, $_POST['attending_doctor']);
    $admission_date = date('Y-m-d H:i:s');

    // Fetch patient name
    $u_q = mysqli_query($con, "SELECT fullName FROM users WHERE id='$patient_id'");
    $u_row = mysqli_fetch_array($u_q);
    $patient_name = $u_row ? $u_row['fullName'] : 'Patient #' . $patient_id;

    // Check if bed is available
    $b_chk = mysqli_query($con, "SELECT bed_status, room_number, bed_number FROM tbl_beds WHERE id='$bed_id'");
    $b_row = mysqli_fetch_array($b_chk);
    if ($b_row && $b_row['bed_status'] === 'Available') {
        $ins = mysqli_query($con, "INSERT INTO tbl_bed_allocations (bed_id, patient_id, patient_name, admission_date, status, diagnosis_notes, attending_doctor) 
                                   VALUES ('$bed_id', '$patient_id', '$patient_name', '$admission_date', 'Admitted', '$notes', '$doctor')");
        if ($ins) {
            mysqli_query($con, "UPDATE tbl_beds SET bed_status='Occupied' WHERE id='$bed_id'");
            
            // Dispatch notification to patient portal
            $room_name = $b_row['room_number'] . " (" . $b_row['bed_number'] . ")";
            $alert_title = "INPATIENT ROOM ALLOCATED: $room_name";
            $alert_msg = "Dear $patient_name, you have been admitted to $room_name. Attending Physician: $doctor.";
            mysqli_query($con, "INSERT INTO tbl_alerts (patient_id, doctor_id, alert_type, title, message) VALUES ('$patient_id', 0, 'BED_ALLOCATION', '$alert_title', '$alert_msg')");

            $msg = "Bed $room_name successfully allocated to $patient_name!";
        } else {
            $error = "Failed to allocate bed. Please try again.";
        }
    } else {
        $error = "Selected bed is currently occupied or under maintenance.";
    }
}

// Handle Patient Discharge (Release Bed)
if (isset($_POST['discharge_patient'])) {
    $alloc_id = intval($_POST['alloc_id']);
    $bed_id = intval($_POST['bed_id']);
    $discharge_date = date('Y-m-d H:i:s');

    $upd_alloc = mysqli_query($con, "UPDATE tbl_bed_allocations SET status='Discharged', discharge_date='$discharge_date' WHERE id='$alloc_id'");
    if ($upd_alloc) {
        mysqli_query($con, "UPDATE tbl_beds SET bed_status='Available' WHERE id='$bed_id'");
        $msg = "Patient successfully discharged. Bed is now released and Available for new admissions!";
    } else {
        $error = "Unable to process discharge.";
    }
}

// Handle Adding New Bed / Room
if (isset($_POST['add_bed'])) {
    $ward_id = intval($_POST['ward_id']);
    $room_number = mysqli_real_escape_string($con, $_POST['room_number']);
    $bed_number = mysqli_real_escape_string($con, $_POST['bed_number']);
    $daily_rate = floatval($_POST['daily_rate']);

    $add_sql = mysqli_query($con, "INSERT INTO tbl_beds (ward_id, room_number, bed_number, daily_rate, bed_status) VALUES ('$ward_id', '$room_number', '$bed_number', '$daily_rate', 'Available')");
    if ($add_sql) {
        $msg = "New Bed $bed_number in $room_number added to hospital directory!";
    } else {
        $error = "Failed to create bed.";
    }
}

// KPI Statistics
$total_beds_q = mysqli_query($con, "SELECT COUNT(*) as total, 
                                    SUM(CASE WHEN bed_status='Occupied' THEN 1 ELSE 0 END) as occupied,
                                    SUM(CASE WHEN bed_status='Available' THEN 1 ELSE 0 END) as available,
                                    SUM(CASE WHEN bed_status='Maintenance' THEN 1 ELSE 0 END) as maintenance
                                    FROM tbl_beds");
$kpi = mysqli_fetch_array($total_beds_q);
$total_beds = intval($kpi['total']);
$occupied_beds = intval($kpi['occupied']);
$available_beds = intval($kpi['available']);
$occupancy_rate = ($total_beds > 0) ? round(($occupied_beds / $total_beds) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bed & Room Allocation — MediCare HMS</title>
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
        .bed-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 16px;
            border: 2px solid #e2e8f0;
            transition: all 0.2s ease;
            position: relative;
            margin-bottom: 16px;
        }
        .bed-card.available {
            border-color: #86efac;
            background: #f0fdf4;
        }
        .bed-card.occupied {
            border-color: #fca5a5;
            background: #fef2f2;
        }
        .bed-card.maintenance {
            border-color: #fde68a;
            background: #fffbeb;
        }
        .bed-status-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .bed-status-pill.available { background: #dcfce7; color: #166534; }
        .bed-status-pill.occupied { background: #fee2e2; color: #991b1b; }
        .bed-status-pill.maintenance { background: #fef3c7; color: #92400e; }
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
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
                        <div>
                            <h1 style="font-size:22px; font-weight:800; color:#1e293b; margin:0 0 4px; letter-spacing:-0.3px;">
                                <i class="fa fa-bed" style="color:#6d28d9; margin-right:8px;"></i>Bed & Inpatient Room Allocation Management
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Hospital ward capacity, inpatient admissions, room rates, and real-time bed status</span>
                        </div>
                        <div style="display:flex; gap:10px;">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#allocateBedModal" style="font-size:13px; font-weight:700; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                <i class="fa fa-user-plus"></i> Allocate Bed to Patient
                            </button>
                            <button type="button" class="btn btn-default" data-toggle="modal" data-target="#addBedModal" style="font-size:13px; font-weight:600;">
                                <i class="fa fa-plus-circle"></i> Add New Bed
                            </button>
                        </div>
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

                    <!-- Executive Bed KPIs Row -->
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box teal">
                                    <i class="fa fa-hospital-o"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $total_beds; ?></div>
                                    <div class="kpi-label">Total Hospital Beds</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box amber">
                                    <i class="fa fa-user-circle"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num" style="color:#dc2626;"><?php echo $occupied_beds; ?></div>
                                    <div class="kpi-label">Occupied (Inpatients)</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box blue">
                                    <i class="fa fa-check-square-o"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num" style="color:#059669;"><?php echo $available_beds; ?></div>
                                    <div class="kpi-label">Available for Admission</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <div class="kpi-stat-card">
                                <div class="kpi-icon-box purple">
                                    <i class="fa fa-pie-chart"></i>
                                </div>
                                <div class="kpi-info">
                                    <div class="kpi-num"><?php echo $occupancy_rate; ?>%</div>
                                    <div class="kpi-label">Bed Occupancy Rate</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- =========================================================================
                         SECTION 1: LIVE WARD BED VISUAL MATRIX
                         ========================================================================= -->
                    <div class="panel" style="margin-bottom:28px;">
                        <div class="panel-heading" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
                            <h4 class="panel-title">
                                <i class="fa fa-th" style="color:#6d28d9;"></i> Live Ward & Room Visual Bed Matrix
                            </h4>
                            <div style="display:flex; gap:12px; font-size:12px; font-weight:700;">
                                <span><i class="fa fa-circle" style="color:#10b981;"></i> Available (<?php echo $available_beds; ?>)</span>
                                <span><i class="fa fa-circle" style="color:#ef4444;"></i> Occupied (<?php echo $occupied_beds; ?>)</span>
                            </div>
                        </div>
                        <div class="panel-body">
                            <?php
                            $wards_q = mysqli_query($con, "SELECT * FROM tbl_wards ORDER BY id ASC");
                            while ($w = mysqli_fetch_array($wards_q)) {
                                $wid = intval($w['id']);
                            ?>
                            <div style="margin-bottom:22px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:18px;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
                                    <div>
                                        <h5 style="margin:0 0 3px; font-size:15px; font-weight:800; color:#1e293b;">
                                            <i class="fa fa-building-o" style="color:#6d28d9; margin-right:4px;"></i> <?php echo htmlentities($w['ward_name']); ?>
                                        </h5>
                                        <span style="font-size:12px; color:#64748b;"><?php echo htmlentities($w['floor']); ?> · Type: <strong><?php echo htmlentities($w['ward_type']); ?></strong></span>
                                    </div>
                                    <span style="font-size:12px; color:#475569; max-width:400px; text-align:right;">
                                        <?php echo htmlentities($w['description']); ?>
                                    </span>
                                </div>

                                <div class="row">
                                    <?php
                                    $beds_q = mysqli_query($con, "SELECT b.*, a.id as alloc_id, a.patient_name, a.admission_date, a.attending_doctor 
                                                                 FROM tbl_beds b 
                                                                 LEFT JOIN tbl_bed_allocations a ON a.bed_id = b.id AND a.status = 'Admitted'
                                                                 WHERE b.ward_id='$wid' 
                                                                 ORDER BY b.room_number ASC, b.bed_number ASC");
                                    while ($b = mysqli_fetch_array($beds_q)) {
                                        $status = $b['bed_status'];
                                        $status_class = strtolower($status);
                                    ?>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="bed-card <?php echo $status_class; ?>">
                                            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">
                                                <div>
                                                    <strong style="font-size:14px; color:#1e293b; display:block;"><?php echo htmlentities($b['bed_number']); ?></strong>
                                                    <span style="font-size:12px; color:#64748b;"><?php echo htmlentities($b['room_number']); ?></span>
                                                </div>
                                                <span class="bed-status-pill <?php echo $status_class; ?>">
                                                    <?php echo $status; ?>
                                                </span>
                                            </div>

                                            <div style="font-size:12.5px; color:#334155; line-height:1.6; margin-bottom:10px; border-top:1px solid rgba(0,0,0,0.06); padding-top:8px;">
                                                <div><strong>Rate:</strong> $<?php echo htmlentities($b['daily_rate']); ?>/day</div>
                                                <?php if ($status === 'Occupied') { ?>
                                                    <div><strong>Patient:</strong> <span style="font-weight:700; color:#991b1b;"><?php echo htmlentities($b['patient_name']); ?></span></div>
                                                    <div><strong>Admitted:</strong> <small><?php echo date('M d, H:i', strtotime($b['admission_date'])); ?></small></div>
                                                <?php } else { ?>
                                                    <div style="color:#059669; font-weight:600;"><i class="fa fa-check"></i> Ready for Admission</div>
                                                <?php } ?>
                                            </div>

                                            <div>
                                                <?php if ($status === 'Occupied') { ?>
                                                    <form method="post" onsubmit="return confirm('Are you sure you want to discharge <?php echo htmlentities($b['patient_name']); ?> and free up this bed?');">
                                                        <input type="hidden" name="alloc_id" value="<?php echo $b['alloc_id']; ?>">
                                                        <input type="hidden" name="bed_id" value="<?php echo $b['id']; ?>">
                                                        <button type="submit" name="discharge_patient" class="btn btn-sm btn-danger" style="width:100%; font-size:11.5px; font-weight:700; padding:4px 8px;">
                                                            <i class="fa fa-sign-out"></i> Discharge Patient
                                                        </button>
                                                    </form>
                                                <?php } else { ?>
                                                    <button type="button" class="btn btn-sm btn-success" onclick="openAllocateModal(<?php echo $b['id']; ?>, '<?php echo addslashes($b['room_number'] . ' - ' . $b['bed_number']); ?>')" style="width:100%; font-size:11.5px; font-weight:700; padding:4px 8px; background:#10b981!important; border:none;">
                                                        <i class="fa fa-plus"></i> Allocate Bed
                                                    </button>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- =========================================================================
                         SECTION 2: ACTIVE INPATIENT ADMISSIONS & ALLOCATION LOG
                         ========================================================================= -->
                    <div class="hms-table-card">
                        <div class="hms-table-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <h4 class="hms-table-title">
                                <i class="fa fa-address-book-o" style="color:#6d28d9;"></i> Inpatient Admissions & Bed Allocation History
                            </h4>
                            <span style="font-size:12.5px; color:#64748b;">Complete record of current and previous hospital stays</span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0; width:100%;">
                                <thead>
                                    <tr>
                                        <th style="width:40px;">#</th>
                                        <th>Patient Name</th>
                                        <th>Ward & Room</th>
                                        <th>Bed Number</th>
                                        <th>Attending Doctor</th>
                                        <th>Admission Date</th>
                                        <th>Discharge Date</th>
                                        <th>Status</th>
                                        <th style="text-align:center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $alloc_sql = mysqli_query($con, "SELECT a.*, b.room_number, b.bed_number, w.ward_name 
                                                                     FROM tbl_bed_allocations a 
                                                                     JOIN tbl_beds b ON b.id = a.bed_id 
                                                                     JOIN tbl_wards w ON w.id = b.ward_id 
                                                                     ORDER BY a.id DESC LIMIT 30");
                                    $cnt = 1;
                                    $has_alloc = false;
                                    while ($al = mysqli_fetch_array($alloc_sql)) {
                                        $has_alloc = true;
                                        $is_active = ($al['status'] === 'Admitted');
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa fa-user" style="color:#00c9a7; margin-right:6px;"></i>
                                            <?php echo htmlentities($al['patient_name']); ?>
                                        </td>
                                        <td>
                                            <span style="font-weight:600; color:#1e293b;"><?php echo htmlentities($al['ward_name']); ?></span>
                                            <small style="display:block; color:#64748b;"><?php echo htmlentities($al['room_number']); ?></small>
                                        </td>
                                        <td style="font-weight:700; color:#6d28d9;"><?php echo htmlentities($al['bed_number']); ?></td>
                                        <td style="color:#1e293b; font-weight:600;"><?php echo htmlentities($al['attending_doctor'] ? $al['attending_doctor'] : 'Staff Clinician'); ?></td>
                                        <td style="color:#1e293b; font-size:12.5px;"><?php echo htmlentities($al['admission_date']); ?></td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($al['discharge_date'] ? $al['discharge_date'] : '— (Current Stay)'); ?></td>
                                        <td>
                                            <?php if ($is_active) { ?>
                                                <span class="hms-badge cancelled" style="background:#fee2e2; color:#991b1b; font-weight:700;">
                                                    <i class="fa fa-bed"></i> Inpatient
                                                </span>
                                            <?php } else { ?>
                                                <span class="hms-badge active" style="background:#dcfce7; color:#166534; font-weight:700;">
                                                    <i class="fa fa-check"></i> Discharged
                                                </span>
                                            <?php } ?>
                                        </td>
                                        <td style="text-align:center;">
                                            <?php if ($is_active) { ?>
                                                <form method="post" style="display:inline;" onsubmit="return confirm('Discharge patient <?php echo htmlentities($al['patient_name']); ?>?');">
                                                    <input type="hidden" name="alloc_id" value="<?php echo $al['id']; ?>">
                                                    <input type="hidden" name="bed_id" value="<?php echo $al['bed_id']; ?>">
                                                    <button type="submit" name="discharge_patient" class="btn btn-sm btn-danger" style="padding:4px 10px; font-size:11.5px; font-weight:700;">
                                                        <i class="fa fa-sign-out"></i> Discharge
                                                    </button>
                                                </form>
                                            <?php } else { ?>
                                                <span style="color:#94a3b8; font-size:12px;">Completed</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_alloc) { ?>
                                    <tr>
                                        <td colspan="9" style="text-align:center; padding:36px 16px; color:#94a3b8;">
                                            No bed allocations logged yet.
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

    <!-- MODAL 1: Allocate Bed Modal -->
    <div class="modal fade" id="allocateBedModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius:14px; border:none; box-shadow:0 10px 40px rgba(0,0,0,0.15);">
                <div class="modal-header" style="background:#f8fafc; border-bottom:1px solid #e2e8f0; border-radius:14px 14px 0 0; padding:18px 24px;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" style="font-weight:800; color:#1e293b; font-size:16px;">
                        <i class="fa fa-bed" style="color:#6d28d9; margin-right:6px;"></i> Allocate Hospital Bed to Patient
                    </h4>
                </div>
                <form method="post">
                    <div class="modal-body" style="padding:24px;">
                        <div class="form-group">
                            <label style="font-weight:700; color:#334155;">Select Registered Patient</label>
                            <select name="patient_id" class="form-control" required style="height:42px;">
                                <option value="">-- Select Patient from Directory --</option>
                                <?php
                                $pats_q = mysqli_query($con, "SELECT id, fullName, email FROM users ORDER BY fullName ASC");
                                while ($p_row = mysqli_fetch_array($pats_q)) {
                                    echo "<option value='{$p_row['id']}'>{$p_row['fullName']} ({$p_row['email']})</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label style="font-weight:700; color:#334155;">Select Available Bed</label>
                            <select name="bed_id" id="modal_bed_select" class="form-control" required style="height:42px;">
                                <option value="">-- Select Available Bed --</option>
                                <?php
                                $avail_q = mysqli_query($con, "SELECT b.*, w.ward_name FROM tbl_beds b JOIN tbl_wards w ON w.id=b.ward_id WHERE b.bed_status='Available' ORDER BY w.id ASC");
                                while ($av = mysqli_fetch_array($avail_q)) {
                                    echo "<option value='{$av['id']}'>{$av['ward_name']} — {$av['room_number']} : {$av['bed_number']} (\${$av['daily_rate']}/day)</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label style="font-weight:700; color:#334155;">Attending Doctor / Specialist</label>
                            <select name="attending_doctor" class="form-control" style="height:42px;">
                                <option value="">-- Assign Attending Doctor --</option>
                                <?php
                                $doc_q = mysqli_query($con, "SELECT doctorName, specilization FROM doctors ORDER BY doctorName ASC");
                                while ($doc_row = mysqli_fetch_array($doc_q)) {
                                    echo "<option value='Dr. {$doc_row['doctorName']}'>Dr. {$doc_row['doctorName']} ({$doc_row['specilization']})</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label style="font-weight:700; color:#334155;">Admission Clinical Notes / Reason</label>
                            <textarea name="diagnosis_notes" class="form-control" rows="3" placeholder="e.g. Admitted for pre-operative stabilization and vital monitoring..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer" style="background:#f8fafc; border-top:1px solid #e2e8f0; border-radius:0 0 14px 14px; padding:16px 24px;">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="allocate_bed" class="btn btn-primary" style="background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important; font-weight:700; padding:9px 20px;">
                            <i class="fa fa-check"></i> Complete Bed Allocation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: Add New Bed / Room Modal -->
    <div class="modal fade" id="addBedModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius:14px; border:none; box-shadow:0 10px 40px rgba(0,0,0,0.15);">
                <div class="modal-header" style="background:#f8fafc; border-bottom:1px solid #e2e8f0; border-radius:14px 14px 0 0; padding:18px 24px;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" style="font-weight:800; color:#1e293b; font-size:16px;">
                        <i class="fa fa-plus-circle" style="color:#6d28d9; margin-right:6px;"></i> Add New Inpatient Bed
                    </h4>
                </div>
                <form method="post">
                    <div class="modal-body" style="padding:24px;">
                        <div class="form-group">
                            <label style="font-weight:700; color:#334155;">Select Hospital Ward</label>
                            <select name="ward_id" class="form-control" required style="height:42px;">
                                <?php
                                $w_list = mysqli_query($con, "SELECT id, ward_name, ward_type FROM tbl_wards ORDER BY id ASC");
                                while ($w_opt = mysqli_fetch_array($w_list)) {
                                    echo "<option value='{$w_opt['id']}'>{$w_opt['ward_name']} ({$w_opt['ward_type']})</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-weight:700; color:#334155;">Room Number</label>
                                    <input type="text" name="room_number" class="form-control" placeholder="e.g. Room 302 or Suite 501" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-weight:700; color:#334155;">Bed Identifier / Code</label>
                                    <input type="text" name="bed_number" class="form-control" placeholder="e.g. Bed B-01" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label style="font-weight:700; color:#334155;">Daily Room Rate ($)</label>
                            <input type="number" step="0.01" name="daily_rate" class="form-control" placeholder="e.g. 150.00" value="120.00" required>
                        </div>
                    </div>
                    <div class="modal-footer" style="background:#f8fafc; border-top:1px solid #e2e8f0; border-radius:0 0 14px 14px; padding:16px 24px;">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_bed" class="btn btn-success" style="background:#10b981!important; border:none; font-weight:700; padding:9px 20px;">
                            <i class="fa fa-plus"></i> Save Bed
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/main.js"></script>
    
    <script>
    function openAllocateModal(bedId, bedLabel) {
        $("#modal_bed_select").val(bedId);
        $("#allocateBedModal").modal('show');
    }
    </script>
</body>
</html>
