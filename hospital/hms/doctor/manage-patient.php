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
    <title>Manage Patients — MediCare HMS</title>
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
                                <i class="fa fa-users" style="color:#0f4c81; margin-right:8px;"></i>Patient Clinical Roster
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Manage registered patients under your clinical care, view medical histories, and prescribe treatments</span>
                        </div>
                        <a href="add-patient.php" class="btn btn-success" style="font-size:13px; padding:9px 18px;">
                            <i class="fa fa-user-plus"></i> Add New Patient
                        </a>
                    </div>

                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-id-card" style="color:#0f4c81;"></i> Registered Patient Records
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
                                        <th>Registered Date</th>
                                        <th>Last Visit</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $docid = intval($_SESSION['id']);
                                    $sql = mysqli_query($con, "SELECT * FROM tblpatient WHERE Docid='$docid' ORDER BY ID DESC");
                                    $cnt = 1;
                                    $has_patients = false;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $has_patients = true;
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
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($row['UpdationDate'] ? $row['UpdationDate'] : '—'); ?></td>
                                        <td>
                                            <a href="edit-patient.php?editid=<?php echo $row['ID']; ?>" class="btn btn-sm btn-default" style="padding:4px 10px; font-size:11.5px; margin-right:4px;" title="Edit Demographic Info">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                            <a href="view-patient.php?viewid=<?php echo $row['ID']; ?>" class="btn btn-sm btn-primary" style="padding:4px 12px; font-size:11.5px;" title="View Medical Chart & Add Prescriptions">
                                                <i class="fa fa-eye"></i> Medical Chart
                                            </a>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_patients) { ?>
                                    <tr>
                                        <td colspan="8" style="text-align:center; padding:36px 16px; color:#94a3b8;">
                                            <i class="fa fa-users" style="font-size:36px; color:#cbd5e1; display:block; margin-bottom:10px;"></i>
                                            No patients enrolled under your practice yet. <a href="add-patient.php" style="color:#00c9a7; font-weight:700;">Add your first patient</a>.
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
