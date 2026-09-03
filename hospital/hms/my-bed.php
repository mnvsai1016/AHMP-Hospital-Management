<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$p_id = intval($_SESSION['id']);

// Fetch active inpatient bed allocation for this patient
$bed_query = mysqli_query($con, "SELECT a.*, b.room_number, b.bed_number, b.daily_rate, w.ward_name, w.ward_type, w.floor, w.description as ward_desc 
                                 FROM tbl_bed_allocations a 
                                 JOIN tbl_beds b ON b.id = a.bed_id 
                                 JOIN tbl_wards w ON w.id = b.ward_id 
                                 WHERE a.patient_id = '$p_id' AND a.status = 'Admitted' 
                                 ORDER BY a.id DESC LIMIT 1");
$active_admission = mysqli_fetch_array($bed_query);
$is_inpatient = ($active_admission != null);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Inpatient Bed & Room — MediCare HMS</title>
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
        .inpatient-hero {
            background: linear-gradient(135deg, #0f4c81, #1e3a8a);
            border-radius: 14px;
            padding: 26px 30px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 6px 20px rgba(15,76,129,0.25);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .room-detail-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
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
                            <i class="fa fa-bed" style="color:#00c9a7; margin-right:8px;"></i>My Inpatient Bed & Room Allocation
                        </h1>
                        <span style="font-size:13px; color:#64748b;">View your hospital admission status, allocated room, attending medical care team, and ward details</span>
                    </div>

                    <?php if ($is_inpatient) { 
                        $adm_date = date('F d, Y @ h:i A', strtotime($active_admission['admission_date']));
                        $days_admitted = max(1, ceil((time() - strtotime($active_admission['admission_date'])) / (60 * 60 * 24)));
                        $est_charges = $days_admitted * floatval($active_admission['daily_rate']);
                    ?>
                    <!-- Inpatient Active Banner -->
                    <div class="inpatient-hero">
                        <div>
                            <span style="display:inline-flex; align-items:center; gap:6px; background:rgba(0,201,167,0.25); border:1px solid rgba(0,201,167,0.5); color:#7fffd4; font-size:11.5px; font-weight:700; padding:3px 12px; border-radius:20px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">
                                <i class="fa fa-check-circle"></i> Active Inpatient Stay
                            </span>
                            <h2 style="margin:0 0 6px; font-size:22px; font-weight:800; color:#ffffff;">
                                <?php echo htmlentities($active_admission['room_number']); ?> — <?php echo htmlentities($active_admission['bed_number']); ?>
                            </h2>
                            <p style="margin:0; font-size:13.5px; color:#dbeafe; max-width:600px;">
                                <?php echo htmlentities($active_admission['ward_name']); ?> (<?php echo htmlentities($active_admission['floor']); ?>) · Attending: <strong><?php echo htmlentities($active_admission['attending_doctor']); ?></strong>
                            </p>
                        </div>
                        <div style="text-align:right;">
                            <span style="font-size:12px; color:#93c5fd; text-transform:uppercase; font-weight:700; display:block;">Daily Room Rate</span>
                            <span style="font-size:28px; font-weight:900; color:#7fffd4;">$<?php echo htmlentities($active_admission['daily_rate']); ?></span>
                            <small style="color:#dbeafe; display:block;">per day</small>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Left: Room & Ward Specs -->
                        <div class="col-md-7">
                            <div class="room-detail-box">
                                <h4 style="font-size:15px; font-weight:800; color:#1e293b; margin:0 0 16px; display:flex; align-items:center; gap:6px;">
                                    <i class="fa fa-id-card-o" style="color:#00c9a7;"></i> Inpatient Admission Specifications
                                </h4>
                                
                                <div class="row" style="font-size:13.5px; line-height:2;">
                                    <div class="col-sm-6">
                                        <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Hospital Ward:</strong><br>
                                        <span style="font-weight:700; color:#1e293b;"><?php echo htmlentities($active_admission['ward_name']); ?></span>
                                    </div>
                                    <div class="col-sm-6">
                                        <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Ward Classification:</strong><br>
                                        <span class="hms-badge pending" style="background:#e0f2fe; color:#0369a1; font-weight:700;"><?php echo htmlentities($active_admission['ward_type']); ?></span>
                                    </div>
                                    <div class="col-sm-6" style="margin-top:10px;">
                                        <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Room & Bed:</strong><br>
                                        <span style="font-weight:700; color:#0f4c81; font-size:14px;"><?php echo htmlentities($active_admission['room_number']); ?> — <?php echo htmlentities($active_admission['bed_number']); ?></span>
                                    </div>
                                    <div class="col-sm-6" style="margin-top:10px;">
                                        <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Admission Timestamp:</strong><br>
                                        <span style="color:#1e293b;"><?php echo $adm_date; ?></span>
                                    </div>
                                </div>

                                <div style="margin-top:16px; border-top:1px solid #f1f5f9; padding-top:14px;">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Admission Clinical Notes:</strong>
                                    <p style="margin:4px 0 0; color:#334155; font-size:13px; line-height:1.6; background:#f8fafc; padding:12px; border-radius:8px; border:1px solid #edf2f7;">
                                        <?php echo htmlentities($active_admission['diagnosis_notes'] ? $active_admission['diagnosis_notes'] : 'Under observation and post-consultation care.'); ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Nurse Station & Emergency Contacts -->
                        <div class="col-md-5">
                            <div class="room-detail-box" style="background:#f8fafc;">
                                <h4 style="font-size:15px; font-weight:800; color:#1e293b; margin:0 0 14px; display:flex; align-items:center; gap:6px;">
                                    <i class="fa fa-user-md" style="color:#00c9a7;"></i> Inpatient Care & Support Team
                                </h4>

                                <div style="font-size:13px; line-height:1.9;">
                                    <div><strong>Attending Physician:</strong> <?php echo htmlentities($active_admission['attending_doctor']); ?></div>
                                    <div><strong>Ward Location:</strong> <?php echo htmlentities($active_admission['floor']); ?></div>
                                    <div><strong>Nurse Duty Station:</strong> Dial Ext #304 (Call Bell at Bedside)</div>
                                    <div><strong>Length of Stay:</strong> <?php echo $days_admitted; ?> Day(s) so far</div>
                                    <div><strong>Estimated Inpatient Bed Charge:</strong> <span style="font-weight:700; color:#059669;">$<?php echo number_format($est_charges, 2); ?></span></div>
                                </div>

                                <div style="margin-top:16px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:12px; font-size:12.5px; color:#1e40af;">
                                    <i class="fa fa-info-circle"></i> For any urgent assistance or meal requests, please use your bedside call button or contact the on-duty floor nurse.
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php } else { ?>
                    <!-- Outpatient Status Card -->
                    <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:48px 24px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.03); max-width:700px; margin:0 auto;">
                        <div style="width:64px; height:64px; border-radius:50%; background:#f0fdf4; border:2px solid #86efac; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; color:#10b981; font-size:24px;">
                            <i class="fa fa-bed"></i>
                        </div>
                        <h3 style="font-size:18px; font-weight:800; color:#1e293b; margin:0 0 8px;">
                            No Inpatient Room Currently Allocated
                        </h3>
                        <p style="font-size:13.5px; color:#64748b; max-width:480px; margin:0 auto 20px; line-height:1.6;">
                            You are currently registered as an <strong>outpatient</strong>. When an inpatient bed or room is assigned by your physician or hospital administration, all ward details and room amenities will appear here.
                        </p>
                        <a href="book-appointment.php" class="btn btn-primary" style="background:linear-gradient(135deg,#00897b,#00c9a7)!important; border-radius:8px; font-weight:700; padding:10px 22px;">
                            <i class="fa fa-calendar"></i> Book Outpatient Consultation
                        </a>
                    </div>
                    <?php } ?>

                    <!-- Historical Inpatient Stays Table -->
                    <div class="hms-table-card" style="margin-top:30px;">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-history" style="color:#00c9a7;"></i> Previous Inpatient Admissions Archive
                            </h4>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0; width:100%;">
                                <thead>
                                    <tr>
                                        <th style="width:40px;">#</th>
                                        <th>Ward Name</th>
                                        <th>Room & Bed</th>
                                        <th>Attending Physician</th>
                                        <th>Admission Date</th>
                                        <th>Discharge Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $hist_stays = mysqli_query($con, "SELECT a.*, b.room_number, b.bed_number, w.ward_name 
                                                                      FROM tbl_bed_allocations a 
                                                                      JOIN tbl_beds b ON b.id = a.bed_id 
                                                                      JOIN tbl_wards w ON w.id = b.ward_id 
                                                                      WHERE a.patient_id='$p_id' 
                                                                      ORDER BY a.id DESC");
                                    $cnt = 1;
                                    $has_stays = false;
                                    while ($s_row = mysqli_fetch_array($hist_stays)) {
                                        $has_stays = true;
                                        $is_cur = ($s_row['status'] === 'Admitted');
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;"><?php echo htmlentities($s_row['ward_name']); ?></td>
                                        <td><?php echo htmlentities($s_row['room_number'] . ' — ' . $s_row['bed_number']); ?></td>
                                        <td><?php echo htmlentities($s_row['attending_doctor']); ?></td>
                                        <td style="color:#1e293b; font-size:12.5px;"><?php echo htmlentities($s_row['admission_date']); ?></td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($s_row['discharge_date'] ? $s_row['discharge_date'] : 'Active Stay'); ?></td>
                                        <td>
                                            <?php if ($is_cur) { ?>
                                                <span class="hms-badge pending" style="background:#fee2e2; color:#991b1b; font-weight:700;"><i class="fa fa-bed"></i> Inpatient</span>
                                            <?php } else { ?>
                                                <span class="hms-badge active" style="background:#dcfce7; color:#166534; font-weight:700;"><i class="fa fa-check"></i> Discharged</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_stays) { ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:32px 16px; color:#94a3b8;">
                                            No prior inpatient hospital admissions found.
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
