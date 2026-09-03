<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

if (isset($_POST['submit'])) {
    $spec = mysqli_real_escape_string($con, $_POST['doctorspecilization']);
    $sql = mysqli_query($con, "INSERT INTO doctorSpecilization(specilization) VALUES('$spec')");
    if ($sql) {
        $msg = "Specialization category successfully added!";
    } else {
        $error = "Failed to add specialization.";
    }
}

if (isset($_GET['del'])) {
    $sid = intval($_GET['id']);
    $del = mysqli_query($con, "DELETE FROM doctorSpecilization WHERE id='$sid'");
    if ($del) {
        $msg = "Specialization deleted successfully.";
    } else {
        $error = "Unable to delete specialization.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor Specialization — MediCare HMS</title>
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
                    
                    <div style="margin-bottom:24px;">
                        <h1 style="font-size:22px; font-weight:800; color:#1e293b; margin:0 0 4px; letter-spacing:-0.3px;">
                            <i class="fa fa-stethoscope" style="color:#6d28d9; margin-right:8px;"></i>Clinical Specializations
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Configure hospital clinical departments and medical specialty categories</span>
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

                    <div class="row">
                        <!-- Left: Add Form -->
                        <div class="col-md-5">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <i class="fa fa-plus-circle" style="color:#6d28d9;"></i> Add New Specialization
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <form role="form" method="post">
                                        <div class="form-group">
                                            <label>Specialization Title</label>
                                            <input type="text" name="doctorspecilization" class="form-control" placeholder="e.g. Cardiology, Orthopedics" required>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-success" style="width:100%; padding:10px 20px; font-size:13.5px;">
                                            <i class="fa fa-plus"></i> Save Specialization
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Right: List Table -->
                        <div class="col-md-7">
                            <div class="hms-table-card">
                                <div class="hms-table-header">
                                    <h4 class="hms-table-title">
                                        <i class="fa fa-tags" style="color:#6d28d9;"></i> Configured Specializations
                                    </h4>
                                </div>
                                <div style="overflow-x:auto;">
                                    <table class="table table-hover" style="margin:0;">
                                        <thead>
                                            <tr>
                                                <th style="width:50px;">#</th>
                                                <th>Specialization</th>
                                                <th>Creation Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql = mysqli_query($con, "SELECT * FROM doctorSpecilization ORDER BY id DESC");
                                            $cnt = 1;
                                            while ($row = mysqli_fetch_array($sql)) {
                                            ?>
                                            <tr>
                                                <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                                <td style="font-weight:700; color:#1e293b;">
                                                    <span class="hms-badge pending" style="background:#f3e8ff; color:#7e22ce; font-size:12.5px;">
                                                        <?php echo htmlentities($row['specilization']); ?>
                                                    </span>
                                                </td>
                                                <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($row['creationDate']); ?></td>
                                                <td>
                                                    <a href="doctor-specilization.php?id=<?php echo $row['id']; ?>&del=delete" onClick="return confirm('Are you sure you want to delete this specialization?')" class="btn btn-sm btn-danger" style="padding:4px 10px; font-size:11.5px;">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </a>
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
