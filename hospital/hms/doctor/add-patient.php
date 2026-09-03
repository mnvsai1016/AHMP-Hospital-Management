<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

if (isset($_POST['submit'])) {	
    $docid = $_SESSION['id'];
    $patname = mysqli_real_escape_string($con, $_POST['patname']);
    $patcontact = mysqli_real_escape_string($con, $_POST['patcontact']);
    $patemail = mysqli_real_escape_string($con, $_POST['patemail']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $pataddress = mysqli_real_escape_string($con, $_POST['pataddress']);
    $patage = mysqli_real_escape_string($con, $_POST['patage']);
    $medhis = mysqli_real_escape_string($con, $_POST['medhis']);
    
    $sql = mysqli_query($con, "INSERT INTO tblpatient(Docid, PatientName, PatientContno, PatientEmail, PatientGender, PatientAdd, PatientAge, PatientMedhis) VALUES('$docid', '$patname', '$patcontact', '$patemail', '$gender', '$pataddress', '$patage', '$medhis')");
    if ($sql) {
        $msg = "Patient successfully registered into clinical roster!";
    } else {
        $error = "Failed to add patient info. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Patient — MediCare HMS</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/hms-modern.css">

    <script src="vendor/jquery/jquery.min.js"></script>
    <script>
    function userAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data: 'email=' + $("#patemail").val(),
            type: "POST",
            success: function(data) {
                $("#user-availability-status1").html(data);
                $("#loaderIcon").hide();
            },
            error: function () {}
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
                            <i class="fa fa-user-plus" style="color:#00c9a7; margin-right:8px;"></i>Register New Patient
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Enroll a new patient into your clinical practice and record their baseline medical history</span>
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
                        <div class="col-lg-8 col-md-10">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <i class="fa fa-id-card-o" style="color:#0f4c81;"></i> Patient Registration Form
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <form role="form" name="" method="post">
                                        
                                        <div class="form-group">
                                            <label><i class="fa fa-user" style="color:#0f4c81; margin-right:6px;"></i>Patient Full Name</label>
                                            <input type="text" name="patname" class="form-control" placeholder="e.g. Jane Doe" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-phone" style="color:#0f4c81; margin-right:6px;"></i>Contact Number</label>
                                                    <input type="text" name="patcontact" class="form-control" placeholder="e.g. +1 555-0199" required maxlength="15">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-envelope" style="color:#0f4c81; margin-right:6px;"></i>Patient Email Address</label>
                                                    <input type="email" id="patemail" name="patemail" class="form-control" placeholder="patient@example.com" required onBlur="userAvailability()">
                                                    <span id="user-availability-status1" style="font-size:12px; margin-top:4px; display:block;"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-venus-mars" style="color:#0f4c81; margin-right:6px;"></i>Gender</label>
                                                    <select name="gender" class="form-control" required>
                                                        <option value="">Select Gender</option>
                                                        <option value="male">Male</option>
                                                        <option value="female">Female</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-calendar-o" style="color:#0f4c81; margin-right:6px;"></i>Patient Age (Years)</label>
                                                    <input type="number" name="patage" class="form-control" placeholder="e.g. 45" required min="1" max="120">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-home" style="color:#0f4c81; margin-right:6px;"></i>Residential Address</label>
                                            <textarea name="pataddress" class="form-control" rows="2" placeholder="Full residential street address..." required></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-heartbeat" style="color:#0f4c81; margin-right:6px;"></i>Initial Clinical Summary / Medical History</label>
                                            <textarea name="medhis" class="form-control" rows="3" placeholder="Chief complaints, pre-existing conditions, allergies, or past surgical history..."></textarea>
                                        </div>

                                        <div style="margin-top:20px;">
                                            <button type="submit" name="submit" class="btn btn-success" style="padding:12px 28px; font-size:14px;">
                                                <i class="fa fa-plus-circle"></i> Complete Patient Registration
                                            </button>
                                            <a href="manage-patient.php" class="btn btn-default" style="margin-left:8px;">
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
    <script src="assets/js/main.js"></script>
</body>
</html>
