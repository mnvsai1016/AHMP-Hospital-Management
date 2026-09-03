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
    <title>Date Reports — MediCare HMS</title>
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
                            <i class="fa fa-calendar-check-o" style="color:#6d28d9; margin-right:8px;"></i>Patient Registration Reports
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Generate date-range clinical patient enrollment audit logs and activity reports</span>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-8">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <i class="fa fa-filter" style="color:#6d28d9;"></i> Date Range Filter
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <form role="form" method="post" action="betweendates-detailsreports.php">
                                        
                                        <div class="form-group">
                                            <label><i class="fa fa-calendar" style="color:#6d28d9; margin-right:6px;"></i>From Date</label>
                                            <input type="date" class="form-control" name="fromdate" id="fromdate" required>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-calendar" style="color:#6d28d9; margin-right:6px;"></i>To Date</label>
                                            <input type="date" class="form-control" name="todate" id="todate" required>
                                        </div>

                                        <div style="margin-top:20px;">
                                            <button type="submit" name="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important; width:100%; padding:12px; font-size:14px;">
                                                <i class="fa fa-file-text-o"></i> Generate Audit Report
                                            </button>
                                        </div>
                                    </form>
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
