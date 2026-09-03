<?php
session_start();
error_reporting(0);
include("include/config.php");

if (isset($_POST['submit'])) {
    $ret = mysqli_query($con, "SELECT * FROM users WHERE email='" . $_POST['username'] . "' and password='" . md5($_POST['password']) . "'");
    $num = mysqli_fetch_array($ret);
    if ($num > 0) {
        $extra = "dashboard.php";
        $_SESSION['login'] = $_POST['username'];
        $_SESSION['id'] = $num['id'];
        $host = $_SERVER['HTTP_HOST'];
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 1;
        mysqli_query($con, "insert into userlog(uid,username,userip,status) values('" . $_SESSION['id'] . "','" . $_SESSION['login'] . "','$uip','$status')");
        $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        header("location:http://$host$uri/$extra");
        exit();
    } else {
        $_SESSION['login'] = $_POST['username'];
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 0;
        mysqli_query($con, "insert into userlog(username,userip,status) values('" . $_SESSION['login'] . "','$uip','$status')");
        $_SESSION['errmsg'] = "Invalid username or password";
        $extra = "user-login.php";
        $host  = $_SERVER['HTTP_HOST'];
        $uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        header("location:http://$host$uri/$extra");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Portal Login — MediCare HMS</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #06091a;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
        }

        .bg-glow {
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0,201,167,0.18) 0%, transparent 70%);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .login-card {
            background: #0d1f1d;
            border: 1px solid rgba(0,201,167,0.22);
            border-radius: 20px;
            padding: 38px 34px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5), 0 0 40px rgba(0,201,167,0.1);
            position: relative;
            z-index: 1;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(255,255,255,0.45);
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 22px;
            transition: color 0.2s;
        }
        .back-link:hover { color: #00c9a7; }

        .portal-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #00897b, #00c9a7);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            margin: 0 auto 16px;
            box-shadow: 0 8px 20px rgba(0,201,167,0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 26px;
        }
        .login-header h2 {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }
        .login-header p {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }

        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.65);
            margin-bottom: 7px;
        }
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            color: rgba(255,255,255,0.35);
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(0,201,167,0.25);
            border-radius: 10px;
            padding: 12px 14px 12px 40px;
            color: #fff;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #00c9a7;
            background: rgba(0,201,167,0.06);
            box-shadow: 0 0 0 3px rgba(0,201,167,0.15);
        }
        .form-control::placeholder {
            color: rgba(255,255,255,0.25);
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #00897b, #00c9a7);
            border: none;
            border-radius: 10px;
            padding: 13px;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            margin-top: 24px;
            box-shadow: 0 6px 20px rgba(0,201,167,0.3);
        }
        .btn-submit:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .error-banner {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 8px;
            padding: 10px 14px;
            color: #fca5a5;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .login-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }
        .login-footer a {
            color: #00c9a7;
            text-decoration: none;
            font-weight: 600;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="bg-glow"></div>

<div class="login-card">
    <a href="../index.html" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Portal Selection
    </a>

    <div class="portal-icon">
        <i class="fa-solid fa-user-injured"></i>
    </div>

    <div class="login-header">
        <h2>Patient Portal</h2>
        <p>Sign in to access appointments & medical records</p>
    </div>

    <?php if (isset($_SESSION['errmsg']) && $_SESSION['errmsg'] != "") { ?>
        <div class="error-banner">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?php echo htmlentities($_SESSION['errmsg']); ?><?php $_SESSION['errmsg'] = ""; ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-group">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input type="text" class="form-control" name="username" placeholder="patient@example.com" required autocomplete="username">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-group">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <div style="text-align: right; margin-top: 6px;">
                <a href="forgot-password.php" style="font-size: 12px; color: rgba(255,255,255,0.45); text-decoration: none;">Forgot password?</a>
            </div>
        </div>

        <button type="submit" name="submit" class="btn-submit">
            <i class="fa-solid fa-right-to-bracket"></i> Sign In to Portal
        </button>
    </form>

    <div class="login-footer">
        Don't have an account yet? <a href="registration.php">Register here</a>
    </div>
</div>

</body>
</html>
