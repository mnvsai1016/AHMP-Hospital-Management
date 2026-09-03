<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

if (isset($_GET['cancel'])) {
    $appid = intval($_GET['id']);
    $userid = $_SESSION['id'];
    $sql = mysqli_query($con, "UPDATE appointment SET userStatus='0' WHERE id='$appid' AND userId='$userid'");
    if ($sql) {
        $msg = "Appointment successfully cancelled.";
    } else {
        $error = "Unable to cancel appointment. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Appointments — MediCare HMS</title>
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
                                <i class="fa fa-list-alt" style="color:#00c9a7; margin-right:8px;"></i>Appointment History
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Review status of all your current and past clinical consultations</span>
                        </div>
                        <div>
                            <a href="book-appointment.php" class="btn btn-success" style="font-size:13px; padding:9px 18px;">
                                <i class="fa fa-calendar-plus-o"></i> Book New Appointment
                            </a>
                        </div>
                    </div>

                    <?php if ($msg != "") { ?>
                        <div style="background:#f0fdf4; border:1px solid #86efac; border-left:5px solid #10b981; border-radius:10px; padding:14px 18px; margin-bottom:20px; color:#166534; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:10px;">
                            <i class="fa-solid fa-circle-check" style="font-size:18px; color:#10b981;"></i>
                            <?php echo htmlentities($msg); ?>
                        </div>
                    <?php } ?>

                    <?php if ($error != "") { ?>
                        <div style="background:#fef2f2; border:1px solid #fca5a5; border-left:5px solid #ef4444; border-radius:10px; padding:14px 18px; margin-bottom:20px; color:#991b1b; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:10px;">
                            <i class="fa-solid fa-triangle-exclamation" style="font-size:18px; color:#ef4444;"></i>
                            <?php echo htmlentities($error); ?>
                        </div>
                    <?php } ?>

                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa-solid fa-list" style="color:#0f4c81;"></i> Consultation Records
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
                                        <th>Appointment Date & Time</th>
                                        <th>Booking Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $p_id = intval($_SESSION['id']);
                                    $sql = mysqli_query($con, "SELECT doctors.doctorName as docname, appointment.* FROM appointment JOIN doctors ON doctors.id=appointment.doctorId WHERE appointment.userId='$p_id' ORDER BY appointment.id DESC");
                                    $cnt = 1;
                                    $has_data = false;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $has_data = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa-solid fa-user-doctor" style="color:#0f4c81; margin-right:6px;"></i>
                                            Dr. <?php echo htmlentities($row['docname']); ?>
                                        </td>
                                        <td><span style="color:#64748b; font-weight:500;"><?php echo htmlentities($row['doctorSpecialization']); ?></span></td>
                                        <td style="font-weight:700; color:#059669;">$<?php echo htmlentities($row['consultancyFees']); ?></td>
                                        <td>
                                            <span style="font-weight:600; color:#1e293b;"><?php echo htmlentities($row['appointmentDate']); ?></span>
                                            <small style="color:#64748b; display:block; font-weight:500;"><?php echo htmlentities($row['appointmentTime']); ?></small>
                                        </td>
                                        <td style="color:#94a3b8; font-size:12.5px;"><?php echo htmlentities($row['postingDate']); ?></td>
                                        <td>
                                            <?php 
                                            if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 1)) {
                                                echo '<span class="hms-badge active"><i class="fa-solid fa-check"></i> Active</span>';
                                            } else if (($row['userStatus'] == 0) && ($row['doctorStatus'] == 1)) {
                                                echo '<span class="hms-badge cancelled"><i class="fa-solid fa-ban"></i> Cancelled by You</span>';
                                            } else if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 0)) {
                                                echo '<span class="hms-badge cancelled"><i class="fa-solid fa-ban"></i> Cancelled by Doctor</span>';
                                            } else {
                                                echo '<span class="hms-badge pending"><i class="fa-solid fa-clock"></i> Pending</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 1)) { ?>
                                                <a href="appointment-history.php?id=<?php echo $row['id'] ?>&cancel=update" onClick="return confirm('Are you sure you want to cancel this appointment?')" class="btn btn-sm btn-danger" style="padding:4px 10px; font-size:11.5px;">
                                                    <i class="fa-solid fa-xmark"></i> Cancel
                                                </a>
                                            <?php } else { ?>
                                                <span style="color:#94a3b8; font-size:12px; font-style:italic;">None</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_data) { ?>
                                    <tr>
                                        <td colspan="8" style="text-align:center; padding:36px 16px; color:#94a3b8;">
                                            <i class="fa-solid fa-calendar-xmark" style="font-size:36px; color:#cbd5e1; display:block; margin-bottom:10px;"></i>
                                            No appointment records found. <a href="book-appointment.php" style="color:#00c9a7; font-weight:700;">Book an appointment now</a>.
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
