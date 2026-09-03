<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

if (isset($_POST['submit'])) {	
    $docspecialization = mysqli_real_escape_string($con, $_POST['Doctorspecialization']);
    $docname = mysqli_real_escape_string($con, $_POST['docname']);
    $docaddress = mysqli_real_escape_string($con, $_POST['clinicaddress']);
    $docfees = mysqli_real_escape_string($con, $_POST['docfees']);
    $doccontactno = mysqli_real_escape_string($con, $_POST['doccontact']);
    $docemail = mysqli_real_escape_string($con, $_POST['docemail']);
    $password = md5($_POST['npass']);
    
    $sql = mysqli_query($con, "INSERT INTO doctors(specilization, doctorName, address, docFees, contactno, docEmail, password) VALUES('$docspecialization', '$docname', '$docaddress', '$docfees', '$doccontactno', '$docemail', '$password')");
    if ($sql) {
        $msg = "Doctor account successfully created!";
    } else {
        $error = "Failed to add doctor info. Please verify details.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Doctor — MediCare HMS</title>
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
    <script type="text/javascript">
    function valid() {
        if (document.adddoc.npass.value != document.adddoc.cfpass.value) {
            alert("Password and Confirm Password fields do not match!");
            document.adddoc.cfpass.focus();
            return false;
        }
        return true;
    }
    function checkemailAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data: 'emailid=' + $("#docemail").val(),
            type: "POST",
            success: function(data) {
                $("#email-availability-status").html(data);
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
                    
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
                        <div>
                            <h1 style="font-size:22px; font-weight:800; color:#1e293b; margin:0 0 4px; letter-spacing:-0.3px;">
                                <i class="fa fa-user-plus" style="color:#6d28d9; margin-right:8px;"></i>Add Medical Specialist
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Enroll a new clinician into hospital departments and assign login credentials</span>
                        </div>
                        <a href="manage-doctors.php" class="btn btn-default" style="font-size:13px;">
                            <i class="fa fa-arrow-left"></i> Back to Doctor Staff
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

                    <div class="row">
                        <div class="col-lg-8 col-md-10">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <i class="fa fa-id-card-o" style="color:#6d28d9;"></i> Doctor Enrollment Details
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <form role="form" name="adddoc" method="post" onSubmit="return valid();">
                                        
                                        <div class="form-group">
                                            <label><i class="fa fa-stethoscope" style="color:#6d28d9; margin-right:6px;"></i>Medical Specialization</label>
                                            <select name="Doctorspecialization" class="form-control" required>
                                                <option value="">Select Specialization</option>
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

                                        <div class="form-group">
                                            <label><i class="fa fa-user-md" style="color:#6d28d9; margin-right:6px;"></i>Doctor Full Name</label>
                                            <input type="text" name="docname" class="form-control" placeholder="e.g. Dr. Alexander Fleming" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-phone" style="color:#6d28d9; margin-right:6px;"></i>Contact Number</label>
                                                    <input type="text" name="doccontact" class="form-control" placeholder="e.g. 555-019-3322" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-money" style="color:#6d28d9; margin-right:6px;"></i>Consultancy Fees ($)</label>
                                                    <input type="number" name="docfees" class="form-control" placeholder="e.g. 150" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-envelope" style="color:#6d28d9; margin-right:6px;"></i>Doctor Login Email</label>
                                            <input type="email" id="docemail" name="docemail" class="form-control" placeholder="doctor@hospital.org" required onBlur="checkemailAvailability()">
                                            <span id="email-availability-status" style="font-size:12px; margin-top:4px; display:block;"></span>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-hospital-o" style="color:#6d28d9; margin-right:6px;"></i>Clinic Office / Department Address</label>
                                            <textarea name="clinicaddress" class="form-control" rows="2" placeholder="e.g. Building B, Room 304, Cardiology Wing" required></textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-lock" style="color:#6d28d9; margin-right:6px;"></i>Account Password</label>
                                                    <input type="password" name="npass" class="form-control" placeholder="Create strong doctor password" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-unlock-alt" style="color:#6d28d9; margin-right:6px;"></i>Confirm Password</label>
                                                    <input type="password" name="cfpass" class="form-control" placeholder="Re-enter password" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="margin-top:20px;">
                                            <button type="submit" name="submit" class="btn btn-success" style="padding:12px 28px; font-size:14px;">
                                                <i class="fa fa-plus-circle"></i> Complete Doctor Enrollment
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
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
