<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$msg = "";
$error = "";

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('d-m-Y h:i:s A', time());

if (isset($_POST['submit'])) {
    $cpass = md5($_POST['cpass']);
    $npass = md5($_POST['npass']);
    $login = $_SESSION['login'];

    $sql = mysqli_query($con, "SELECT password FROM admin WHERE password='$cpass' AND username='$login'");
    $num = mysqli_fetch_array($sql);
    if ($num > 0) {
        $update = mysqli_query($con, "UPDATE admin SET password='$npass', updationDate='$currentTime' WHERE username='$login'");
        if ($update) {
            $msg = "Administrator password updated successfully!";
        } else {
            $error = "Failed to update password. Please try again.";
        }
    } else {
        $error = "Current admin password is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Change Password — MediCare HMS</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/hms-modern.css">
    
    <script type="text/javascript">
    function valid() {
        if (document.chngpwd.cpass.value == "") {
            alert("Please enter your current password.");
            document.chngpwd.cpass.focus();
            return false;
        } else if (document.chngpwd.npass.value == "") {
            alert("Please enter a new password.");
            document.chngpwd.npass.focus();
            return false;
        } else if (document.chngpwd.cfpass.value == "") {
            alert("Please confirm your new password.");
            document.chngpwd.cfpass.focus();
            return false;
        } else if (document.chngpwd.npass.value != document.chngpwd.cfpass.value) {
            alert("New Password and Confirm Password fields do not match!");
            document.chngpwd.cfpass.focus();
            return false;
        }
        return true;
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
                            <i class="fa fa-key" style="color:#6d28d9; margin-right:8px;"></i>Change Administrator Password
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Maintain executive system security and superuser credentials</span>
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
                        <div class="col-lg-7 col-md-9">
                            <div class="panel">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <i class="fa fa-lock" style="color:#6d28d9;"></i> Administrator Authentication
                                    </h4>
                                </div>
                                <div class="panel-body">
                                    <form role="form" name="chngpwd" method="post" onSubmit="return valid();">
                                        
                                        <div class="form-group">
                                            <label><i class="fa fa-lock" style="color:#6d28d9; margin-right:6px;"></i>Current Admin Password</label>
                                            <input type="password" name="cpass" class="form-control" placeholder="Enter current admin password" required>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-key" style="color:#6d28d9; margin-right:6px;"></i>New Password</label>
                                            <input type="password" name="npass" class="form-control" placeholder="Enter new strong password" required>
                                        </div>

                                        <div class="form-group">
                                            <label><i class="fa fa-unlock-alt" style="color:#6d28d9; margin-right:6px;"></i>Confirm New Password</label>
                                            <input type="password" name="cfpass" class="form-control" placeholder="Re-enter new password" required>
                                        </div>

                                        <div style="margin-top:20px;">
                                            <button type="submit" name="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important; padding:12px 28px; font-size:14px;">
                                                <i class="fa fa-check"></i> Update Password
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
