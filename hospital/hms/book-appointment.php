<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

if (isset($_POST['submit'])) {
    $specilization = $_POST['Doctorspecialization'];
    $doctorid = $_POST['doctor'];
    $userid = $_SESSION['id'];
    $fees = $_POST['fees'];
    $appdate = $_POST['appdate'];
    $time = $_POST['apptime'];
    $userstatus = 1;
    $docstatus = 1;

    // Conflict Prevention Check
    $check_conflict = mysqli_query($con, "SELECT id FROM appointment WHERE doctorId='$doctorid' AND appointmentDate='$appdate' AND appointmentTime='$time' AND userStatus=1 AND doctorStatus=1");
    if (mysqli_num_rows($check_conflict) > 0) {
        $error = "Appointment Conflict: The selected doctor is already booked on $appdate at $time. Please choose a different date or time.";
    } else {
        $query = mysqli_query($con, "INSERT INTO appointment(doctorSpecialization, doctorId, userId, consultancyFees, appointmentDate, appointmentTime, userStatus, doctorStatus) VALUES('$specilization', '$doctorid', '$userid', '$fees', '$appdate', '$time', '$userstatus', '$docstatus')");
        if ($query) {
            $msg = "Appointment successfully scheduled! You can review details in Appointment History.";
        } else {
            $error = "Unable to process booking. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Appointment — MediCare HMS</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="stylesheet" href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css">
    <link rel="stylesheet" href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/hms-modern.css">
    
    <script src="vendor/jquery/jquery.min.js"></script>
    <script>
    function getdoctor(val) {
        $.ajax({
            type: "POST",
            url: "get_doctor.php",
            data: 'specilizationid=' + val,
            success: function(data) {
                $("#doctor").html(data);
            }
        });
    }

    function getfee(val) {
        $.ajax({
            type: "POST",
            url: "get_doctor.php",
            data: 'doctor=' + val,
            success: function(data) {
                $("#fees").html(data);
            }
        });
    }
    </script>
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
                            <i class="fa fa-calendar" style="color:#00c9a7; margin-right:8px;"></i>Book Appointment
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Schedule a consultation with a qualified medical specialist</span>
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

                    <div class="row">
                        <div class="col-lg-8 col-md-10">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <i class="fa-solid fa-stethoscope" style="color:#0f4c81;"></i>
                                        Appointment Consultation Details
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <form role="form" name="book" method="post">
                                        
                                        <!-- Doctor Specialization -->
                                        <div class="form-group">
                                            <label><i class="fa-solid fa-user-doctor" style="color:#0f4c81; margin-right:6px;"></i>Doctor Specialization</label>
                                            <select name="Doctorspecialization" class="form-control" onChange="getdoctor(this.value);" required>
                                                <option value="">Select Medical Specialization</option>
                                                <?php 
                                                $ret = mysqli_query($con, "SELECT * FROM doctorspecilization");
                                                while ($row = mysqli_fetch_array($ret)) {
                                                ?>
                                                    <option value="<?php echo htmlentities($row['specilization']); ?>">
                                                        <?php echo htmlentities($row['specilization']); ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <!-- Select Doctor -->
                                        <div class="form-group">
                                            <label><i class="fa-solid fa-user-md" style="color:#0f4c81; margin-right:6px;"></i>Attending Doctor</label>
                                            <select name="doctor" class="form-control" id="doctor" onChange="getfee(this.value);" required>
                                                <option value="">Select Specialization First</option>
                                            </select>
                                        </div>

                                        <!-- Consultancy Fees -->
                                        <div class="form-group">
                                            <label><i class="fa-solid fa-receipt" style="color:#0f4c81; margin-right:6px;"></i>Consultancy Fees ($)</label>
                                            <select name="fees" class="form-control" id="fees" readonly>
                                                <option value="">Auto-calculated on doctor selection</option>
                                            </select>
                                        </div>

                                        <div class="row">
                                            <!-- Date -->
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa-solid fa-calendar-day" style="color:#0f4c81; margin-right:6px;"></i>Appointment Date</label>
                                                    <input type="date" class="form-control" name="appdate" required min="<?php echo date('Y-m-d'); ?>">
                                                </div>
                                            </div>

                                            <!-- Time -->
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa-solid fa-clock" style="color:#0f4c81; margin-right:6px;"></i>Preferred Time</label>
                                                    <input type="text" class="form-control" name="apptime" id="timepicker1" required placeholder="e.g. 10:30 AM">
                                                </div>
                                            </div>
                                        </div>

                                        <div style="margin-top:16px;">
                                            <button type="submit" name="submit" class="btn btn-success" style="padding:12px 28px; font-size:14px;">
                                                <i class="fa-solid fa-calendar-check"></i> Confirm & Book Appointment
                                            </button>
                                            <a href="dashboard.php" class="btn btn-default" style="margin-left:8px;">
                                                Cancel
                                            </a>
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
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
    <script>
        $(document).ready(function() {
            if ($('#timepicker1').length) {
                $('#timepicker1').timepicker({
                    defaultTime: 'current',
                    showMeridian: true
                });
            }
        });
    </script>
</body>
</html>
