<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$did = intval($_GET['id']);
$msg = "";
$error = "";

if (isset($_POST['submit'])) {
    $docspecialization = mysqli_real_escape_string($con, $_POST['Doctorspecialization']);
    $docname = mysqli_real_escape_string($con, $_POST['docname']);
    $docaddress = mysqli_real_escape_string($con, $_POST['clinicaddress']);
    $docfees = mysqli_real_escape_string($con, $_POST['docfees']);
    $doccontactno = mysqli_real_escape_string($con, $_POST['doccontact']);
    $docemail = mysqli_real_escape_string($con, $_POST['docemail']);

    $sql = mysqli_query($con, "UPDATE doctors SET specilization='$docspecialization', doctorName='$docname', address='$docaddress', docFees='$docfees', contactno='$doccontactno', docEmail='$docemail' WHERE id='$did'");
    if ($sql) {
        $msg = "Doctor details successfully updated!";
    } else {
        $error = "Failed to update doctor profile.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Doctor — MediCare HMS</title>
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
                                <i class="fa fa-user-md" style="color:#6d28d9; margin-right:8px;"></i>Edit Doctor Credentials
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Modify clinician department, consultation fee schedule, and contact information</span>
                        </div>
                        <a href="manage-doctors.php" class="btn btn-default" style="font-size:13px;">
                            <i class="fa fa-arrow-left"></i> Back to Doctor Roster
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
                                        <i class="fa fa-pencil-square-o" style="color:#6d28d9;"></i> Clinician Information Form
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <?php 
                                    $sql = mysqli_query($con, "SELECT * FROM doctors WHERE id='$did'");
                                    while ($data = mysqli_fetch_array($sql)) {
                                    ?>
                                    <form role="form" name="adddoc" method="post">
                                        
                                        <div class="form-group">
                                            <label><i class="fa fa-stethoscope" style="color:#6d28d9; margin-right:6px;"></i>Medical Specialization</label>
                                            <select name="Doctorspecialization" class="form-control" required>
                                                <option value="<?php echo htmlentities($data['specilization']); ?>">
                                                    <?php echo htmlentities($data['specilization']); ?> (Current)
                                                </option>
                                                <?php 
                                                $ret = mysqli_query($con, "SELECT * FROM doctorspecilization");
                                                while ($row = mysqli_fetch_array($ret)) {
                                                    if ($row['specilization'] != $data['specilization']) {
                                                ?>
                                                <option value="<?php echo htmlentities($row['specilization']); ?>">
                                                    <?php echo htmlentities($row['specilization']); ?>
                                                </option>
                                                <?php } } ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-user-md" style="color:#6d28d9; margin-right:6px;"></i>Doctor Full Name</label>
                                            <input type="text" name="docname" class="form-control" value="<?php echo htmlentities($data['doctorName']); ?>" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-phone" style="color:#6d28d9; margin-right:6px;"></i>Direct Contact Number</label>
                                                    <input type="text" name="doccontact" class="form-control" value="<?php echo htmlentities($data['contactno']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa fa-money" style="color:#6d28d9; margin-right:6px;"></i>Consultancy Fee ($)</label>
                                                    <input type="number" name="docfees" class="form-control" value="<?php echo htmlentities($data['docFees']); ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-envelope" style="color:#6d28d9; margin-right:6px;"></i>Doctor Login Email</label>
                                            <input type="email" name="docemail" class="form-control" value="<?php echo htmlentities($data['docEmail']); ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-hospital-o" style="color:#6d28d9; margin-right:6px;"></i>Clinic Office / Department Address</label>
                                            <textarea name="clinicaddress" class="form-control" rows="2" required><?php echo htmlentities($data['address']); ?></textarea>
                                        </div>

                                        <div style="margin-top:20px; display:flex; gap:10px;">
                                            <button type="submit" name="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important; padding:12px 28px; font-size:14px;">
                                                <i class="fa fa-floppy-o"></i> Save Doctor Details
                                            </button>
                                            <a href="manage-doctors.php" class="btn btn-default">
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
