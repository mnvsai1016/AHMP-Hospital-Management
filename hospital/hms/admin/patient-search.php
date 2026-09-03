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
    <title>Patient Search — MediCare HMS</title>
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
                            <i class="fa fa-search" style="color:#6d28d9; margin-right:8px;"></i>Search Hospital Patients
                        </h1>
                        <span style="font-size:13px; color:#64748b;">Global patient record lookup across all clinical departments by patient name or mobile contact number</span>
                    </div>

                    <!-- Search Input Panel -->
                    <div class="panel" style="margin-bottom:24px;">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <i class="fa fa-filter" style="color:#6d28d9;"></i> Patient Query Filter
                            </h4>
                        </div>
                        <div class="panel-body">
                            <form role="form" method="post" name="search">
                                <div class="row">
                                    <div class="col-md-8 col-sm-9">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <label>Patient Name or Contact Phone Number</label>
                                            <input type="text" name="searchdata" id="searchdata" class="form-control" placeholder="Enter patient name (e.g. Sarah) or phone number..." value="<?php echo isset($_POST['searchdata']) ? htmlentities($_POST['searchdata']) : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-3" style="display:flex; align-items:flex-end;">
                                        <button type="submit" name="search" id="submit" class="btn btn-primary" style="height:44px; width:100%; font-size:14px; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                            <i class="fa fa-search"></i> Search Patients
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php
                    if (isset($_POST['search'])) {
                        $sdata = mysqli_real_escape_string($con, $_POST['searchdata']);
                        $sql = mysqli_query($con, "SELECT * FROM tblpatient WHERE PatientName LIKE '%$sdata%' OR PatientContno LIKE '%$sdata%' ORDER BY ID DESC");
                    ?>
                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-list" style="color:#6d28d9;"></i> Search Results for "<?php echo htmlentities($sdata); ?>"
                            </h4>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">#</th>
                                        <th>Patient Name</th>
                                        <th>Contact Number</th>
                                        <th>Gender</th>
                                        <th>Age</th>
                                        <th>Creation Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $cnt = 1;
                                    $has_results = false;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $has_results = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa fa-user" style="color:#00c9a7; margin-right:6px;"></i>
                                            <?php echo htmlentities($row['PatientName']); ?>
                                        </td>
                                        <td><?php echo htmlentities($row['PatientContno']); ?></td>
                                        <td><span class="hms-badge pending" style="background:#e0f2fe; color:#0369a1;"><?php echo htmlentities($row['PatientGender']); ?></span></td>
                                        <td><?php echo htmlentities($row['PatientAge']); ?> yrs</td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($row['CreationDate']); ?></td>
                                        <td>
                                            <a href="view-patient.php?viewid=<?php echo $row['ID']; ?>" class="btn btn-sm btn-primary" style="padding:4px 12px; font-size:11.5px; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                                <i class="fa fa-eye"></i> View Chart
                                            </a>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_results) { ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:32px 16px; color:#94a3b8;">
                                            <i class="fa fa-search" style="font-size:32px; color:#cbd5e1; display:block; margin-bottom:10px;"></i>
                                            No patient records matched "<?php echo htmlentities($sdata); ?>".
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php } ?>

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
