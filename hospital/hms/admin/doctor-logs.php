<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor Session Logs — MediCare HMS</title>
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
                                <i class="fa fa-user-md" style="color:#6d28d9; margin-right:8px;"></i>Clinician Authentication Logs
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Doctor clinical portal session activity, IP addresses, login timestamps, and status</span>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <a href="user-logs.php" class="btn btn-default" style="font-size:13px;">
                                <i class="fa fa-users"></i> Patient Logs
                            </a>
                            <a href="doctor-logs.php" class="btn btn-primary" style="font-size:13px; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                <i class="fa fa-user-md"></i> Doctor Logs
                            </a>
                        </div>
                    </div>

                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-list-alt" style="color:#6d28d9;"></i> Recent Doctor Login Sessions
                            </h4>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">#</th>
                                        <th>Doctor Username</th>
                                        <th>IP Address</th>
                                        <th>Login Time</th>
                                        <th>Logout Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT * FROM doctorslog ORDER BY id DESC LIMIT 50");
                                    $cnt = 1;
                                    $has_logs = false;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $has_logs = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa fa-stethoscope" style="color:#6d28d9; margin-right:6px;"></i>
                                            <?php echo htmlentities($row['username']); ?>
                                        </td>
                                        <td style="font-family:monospace; font-size:13px; color:#64748b;"><?php echo htmlentities($row['userip']); ?></td>
                                        <td style="color:#1e293b;"><?php echo htmlentities($row['dtime']); ?></td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($row['logout'] ? $row['logout'] : 'Active / Expired'); ?></td>
                                        <td>
                                            <?php if ($row['status'] == 1) { ?>
                                                <span class="hms-badge active"><i class="fa fa-check"></i> Success</span>
                                            <?php } else { ?>
                                                <span class="hms-badge cancelled"><i class="fa fa-times"></i> Failed</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_logs) { ?>
                                    <tr>
                                        <td colspan="6" style="text-align:center; padding:36px 16px; color:#94a3b8;">
                                            <i class="fa fa-file-text-o" style="font-size:36px; color:#cbd5e1; display:block; margin-bottom:10px;"></i>
                                            No doctor session logs recorded yet.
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
