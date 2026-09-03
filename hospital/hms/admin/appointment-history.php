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
    <title>Appointment History — MediCare HMS</title>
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
                            <i class="fa fa-calendar" style="color:#6d28d9; margin-right:8px;"></i>All Hospital Consultations
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Complete log of all clinical appointments, specialist fees, dates, and booking status</span>
                    </div>

                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-list-alt" style="color:#6d28d9;"></i> Global Consultation Records
                            </h4>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">#</th>
                                        <th>Doctor Name</th>
                                        <th>Patient Name</th>
                                        <th>Specialization</th>
                                        <th>Fee</th>
                                        <th>Appointment Date & Time</th>
                                        <th>Booking Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT doctors.doctorName as docname, users.fullName as pname, appointment.* FROM appointment JOIN doctors ON doctors.id=appointment.doctorId JOIN users ON users.id=appointment.userId ORDER BY appointment.id DESC");
                                    $cnt = 1;
                                    $has_records = false;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $has_records = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa fa-user-md" style="color:#6d28d9; margin-right:6px;"></i>
                                            Dr. <?php echo htmlentities($row['docname']); ?>
                                        </td>
                                        <td style="font-weight:600; color:#1e293b;">
                                            <i class="fa fa-user" style="color:#00c9a7; margin-right:6px;"></i>
                                            <?php echo htmlentities($row['pname']); ?>
                                        </td>
                                        <td><span class="hms-badge pending" style="background:#f3e8ff; color:#7e22ce;"><?php echo htmlentities($row['doctorSpecialization']); ?></span></td>
                                        <td style="font-weight:700; color:#059669;">$<?php echo htmlentities($row['consultancyFees']); ?></td>
                                        <td>
                                            <span style="font-weight:600; color:#1e293b;"><?php echo htmlentities($row['appointmentDate']); ?></span>
                                            <small style="color:#64748b; display:block;"><?php echo htmlentities($row['appointmentTime']); ?></small>
                                        </td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($row['postingDate']); ?></td>
                                        <td>
                                            <?php 
                                            if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 1)) {
                                                echo '<span class="hms-badge active"><i class="fa fa-check"></i> Confirmed</span>';
                                            } else if (($row['userStatus'] == 0) && ($row['doctorStatus'] == 1)) {
                                                echo '<span class="hms-badge cancelled"><i class="fa fa-ban"></i> Cancelled by Patient</span>';
                                            } else if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 0)) {
                                                echo '<span class="hms-badge cancelled"><i class="fa fa-ban"></i> Cancelled by Doctor</span>';
                                            } else {
                                                echo '<span class="hms-badge pending"><i class="fa fa-clock-o"></i> Pending</span>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_records) { ?>
                                    <tr>
                                        <td colspan="8" style="text-align:center; padding:36px 16px; color:#94a3b8;">
                                            No appointment consultations found.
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
