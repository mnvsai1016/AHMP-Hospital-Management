<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

if (isset($_GET['del'])) {
    $doc_id = intval($_GET['id']);
    $del = mysqli_query($con, "DELETE FROM doctors WHERE id='$doc_id'");
    if ($del) {
        $msg = "Doctor account removed from hospital roster successfully.";
    } else {
        $error = "Unable to delete doctor record. Please check dependencies.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Doctors — MediCare HMS</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/hms-modern.css">
</head>
<body>
    <div id="app">		
        <?php include('include/sidebar.php');?>
        <div class="app-content">
            <?php include('include/header.php');?>
            
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
                        <div>
                            <h1 style="font-size:22px; font-weight:800; color:#1e293b; margin:0 0 4px; letter-spacing:-0.3px;">
                                <i class="fa fa-user-md" style="color:#6d28d9; margin-right:8px;"></i>Medical Specialists & Doctors
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Manage hospital clinician profiles, consultation rates, and medical departments</span>
                        </div>
                        <a href="add-doctor.php" class="btn btn-success" style="font-size:13px; padding:9px 18px;">
                            <i class="fa fa-plus-circle"></i> Add New Doctor
                        </a>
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

                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-stethoscope" style="color:#6d28d9;"></i> Hospital Medical Staff Roster
                            </h4>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">#</th>
                                        <th>Doctor Name</th>
                                        <th>Specialization</th>
                                        <th>Consultation Fee</th>
                                        <th>Contact Number</th>
                                        <th>Joined Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT * FROM doctors ORDER BY id DESC");
                                    $cnt = 1;
                                    $has_docs = false;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $has_docs = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa fa-user-md" style="color:#6d28d9; margin-right:6px;"></i>
                                            Dr. <?php echo htmlentities($row['doctorName']); ?>
                                            <small style="display:block; color:#94a3b8; font-weight:400;"><?php echo htmlentities($row['docEmail']); ?></small>
                                        </td>
                                        <td><span class="hms-badge pending" style="background:#f3e8ff; color:#7e22ce;"><?php echo htmlentities($row['specilization']); ?></span></td>
                                        <td style="font-weight:700; color:#059669;">$<?php echo htmlentities($row['docFees']); ?></td>
                                        <td><?php echo htmlentities($row['contactno']); ?></td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($row['creationDate']); ?></td>
                                        <td>
                                            <a href="edit-doctor.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-default" style="padding:4px 10px; font-size:11.5px; margin-right:4px;">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                            <a href="manage-doctors.php?id=<?php echo $row['id']; ?>&del=delete" onClick="return confirm('Are you sure you want to remove this doctor?')" class="btn btn-sm btn-danger" style="padding:4px 10px; font-size:11.5px;">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_docs) { ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:32px 16px; color:#94a3b8;">
                                            No doctors enrolled in the hospital system yet.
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
