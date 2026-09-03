<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$eid = intval($_GET['editid']);
$msg = "";
$error = "";

if (isset($_POST['submit'])) {	
    $patname = mysqli_real_escape_string($con, $_POST['patname']);
    $patcontact = mysqli_real_escape_string($con, $_POST['patcontact']);
    $patemail = mysqli_real_escape_string($con, $_POST['patemail']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $pataddress = mysqli_real_escape_string($con, $_POST['pataddress']);
    $patage = mysqli_real_escape_string($con, $_POST['patage']);
    $medhis = mysqli_real_escape_string($con, $_POST['medhis']);

    $sql = mysqli_query($con, "UPDATE tblpatient SET PatientName='$patname', PatientContno='$patcontact', PatientEmail='$patemail', PatientGender='$gender', PatientAdd='$pataddress', PatientAge='$patage', PatientMedhis='$medhis', UpdationDate=NOW() WHERE ID='$eid'");
    if ($sql) {
        $msg = "Patient record successfully updated!";
    } else {
        $error = "Failed to update patient info. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Patient — MediCare HMS</title>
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
                                <i class="fa fa-user-md" style="color:#0f4c81; margin-right:8px;"></i>Edit Patient Details
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Update patient demographic profile, residential address, and clinical background</span>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <a href="manage-patient.php" class="btn btn-default" style="font-size:13px;">
                                <i class="fa fa-arrow-left"></i> Back to Roster
                            </a>
                            <a href="view-patient.php?viewid=<?php echo $eid; ?>" class="btn btn-primary" style="font-size:13px;">
                                <i class="fa fa-heartbeat"></i> View Medical Chart
                            </a>
                        </div>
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
                                        <i class="fa fa-pencil-square-o" style="color:#0f4c81;"></i> Patient Information Form
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <?php
                                    $ret = mysqli_query($con, "SELECT * FROM tblpatient WHERE ID='$eid'");
                                    while ($row = mysqli_fetch_array($ret)) {
                                        $current_gender = strtolower($row['PatientGender']);
                                    ?>
                                    <form role="form" name="editpat" method="post">
                                        
                                        <div class="form-group">
                                            <label><i class="fa fa-user" style="color:#0f4c81; margin-right:6px;"></i>Patient Full Name</label>
                                            <input type="text" name="patname" class="form-control" value="<?php echo htmlentities($row['PatientName']); ?>" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-phone" style="color:#0f4c81; margin-right:6px;"></i>Contact Number</label>
                                                    <input type="text" name="patcontact" class="form-control" value="<?php echo htmlentities($row['PatientContno']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-envelope" style="color:#0f4c81; margin-right:6px;"></i>Patient Email</label>
                                                    <input type="email" name="patemail" class="form-control" value="<?php echo htmlentities($row['PatientEmail']); ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-venus-mars" style="color:#0f4c81; margin-right:6px;"></i>Gender</label>
                                                    <select name="gender" class="form-control" required>
                                                        <option value="Male" <?php if ($current_gender == 'male') echo 'selected'; ?>>Male</option>
                                                        <option value="Female" <?php if ($current_gender == 'female') echo 'selected'; ?>>Female</option>
                                                        <option value="Other" <?php if ($current_gender == 'other') echo 'selected'; ?>>Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-calendar-o" style="color:#0f4c81; margin-right:6px;"></i>Age (Years)</label>
                                                    <input type="number" name="patage" class="form-control" value="<?php echo htmlentities($row['PatientAge']); ?>" required min="1" max="120">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-home" style="color:#0f4c81; margin-right:6px;"></i>Residential Street Address</label>
                                            <textarea name="pataddress" class="form-control" rows="2" required><?php echo htmlentities($row['PatientAdd']); ?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-heartbeat" style="color:#0f4c81; margin-right:6px;"></i>Medical History & Clinical Notes</label>
                                            <textarea name="medhis" class="form-control" rows="3" required><?php echo htmlentities($row['PatientMedhis']); ?></textarea>
                                        </div>

                                        <div style="margin-top:24px; display:flex; gap:10px;">
                                            <button type="submit" name="submit" class="btn btn-primary" style="padding:12px 28px; font-size:14px;">
                                                <i class="fa fa-floppy-o"></i> Save Patient Changes
                                            </button>
                                            <a href="manage-patient.php" class="btn btn-default">
                                                Cancel
                                            </a>
                                        </div>
                                    </form>
                                    <?php } ?>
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
