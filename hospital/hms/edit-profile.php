<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

if (isset($_POST['submit'])) {
    $fname = mysqli_real_escape_string($con, $_POST['fname']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    
    $sql = mysqli_query($con, "UPDATE users SET fullName='$fname', address='$address', city='$city', gender='$gender' WHERE id='" . $_SESSION['id'] . "'");
    if ($sql) {
        $msg = "Your profile has been updated successfully!";
    } else {
        $error = "Failed to update profile. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Profile — MediCare HMS</title>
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
                            <i class="fa fa-user" style="color:#00c9a7; margin-right:8px;"></i>My Profile Settings
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Manage and update your personal demographic and contact information</span>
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
                                        <i class="fa-solid fa-pen-to-square" style="color:#0f4c81;"></i> Update Profile Information
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <?php 
                                    $sql = mysqli_query($con, "SELECT * FROM users WHERE id='" . $_SESSION['id'] . "'");
                                    while ($data = mysqli_fetch_array($sql)) {
                                    ?>
                                    <form role="form" name="edit" method="post">
                                        
                                        <div class="form-group">
                                            <label><i class="fa-solid fa-user" style="color:#0f4c81; margin-right:6px;"></i>Full Name</label>
                                            <input type="text" name="fname" class="form-control" value="<?php echo htmlentities($data['fullName']); ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa-solid fa-envelope" style="color:#0f4c81; margin-right:6px;"></i>Registered Email Address</label>
                                            <input type="email" name="uemail" class="form-control" readonly="readonly" value="<?php echo htmlentities($data['email']); ?>" style="background:#f8fafc; color:#64748b;">
                                            <small style="color:#94a3b8; font-size:12px; margin-top:4px; display:block;">Email address cannot be modified once verified.</small>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa-solid fa-location-dot" style="color:#0f4c81; margin-right:6px;"></i>Residential Address</label>
                                            <textarea name="address" class="form-control" rows="3" required><?php echo htmlentities($data['address']); ?></textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa-solid fa-city" style="color:#0f4c81; margin-right:6px;"></i>City</label>
                                                    <input type="text" name="city" class="form-control" value="<?php echo htmlentities($data['city']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label><i class="fa-solid fa-venus-mars" style="color:#0f4c81; margin-right:6px;"></i>Gender</label>
                                                    <select name="gender" class="form-control" required>
                                                        <option value="male" <?php if ($data['gender'] == "male" || $data['gender'] == "Male") echo "selected"; ?>>Male</option>
                                                        <option value="female" <?php if ($data['gender'] == "female" || $data['gender'] == "Female") echo "selected"; ?>>Female</option>
                                                        <option value="other" <?php if ($data['gender'] == "other" || $data['gender'] == "Other") echo "selected"; ?>>Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="margin-top:16px;">
                                            <button type="submit" name="submit" class="btn btn-primary" style="padding:12px 28px; font-size:14px;">
                                                <i class="fa-solid fa-floppy-disk"></i> Save Changes
                                            </button>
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
