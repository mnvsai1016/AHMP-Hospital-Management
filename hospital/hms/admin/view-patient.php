<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$vid = intval($_GET['viewid']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Medical Chart — MediCare HMS</title>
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
                                <i class="fa fa-stethoscope" style="color:#6d28d9; margin-right:8px;"></i>Patient Medical Chart
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Hospital patient clinical history, demographic profile, recorded vitals, and physician notes</span>
                        </div>
                        <a href="manage-patient.php" class="btn btn-default" style="font-size:13px;">
                            <i class="fa fa-arrow-left"></i> Back to Patient Roster
                        </a>
                    </div>

                    <?php
                    $ret = mysqli_query($con, "SELECT tblpatient.*, doctors.doctorName as docName FROM tblpatient LEFT JOIN doctors ON doctors.id=tblpatient.Docid WHERE tblpatient.ID='$vid'");
                    while ($row = mysqli_fetch_array($ret)) {
                    ?>
                    <!-- Patient Demographic Card -->
                    <div class="panel" style="margin-bottom:24px;">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <i class="fa fa-id-card-o" style="color:#6d28d9;"></i> Patient Clinical Profile
                            </h4>
                        </div>
                        <div class="panel-body">
                            <div class="row" style="font-size:14px; line-height:2;">
                                <div class="col-md-3 col-sm-6">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Patient Name:</strong><br>
                                    <span style="font-weight:700; color:#1e293b;"><?php echo htmlentities($row['PatientName']); ?></span>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Email:</strong><br>
                                    <span style="color:#1e293b;"><?php echo htmlentities($row['PatientEmail']); ?></span>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Contact Number:</strong><br>
                                    <span style="color:#1e293b;"><?php echo htmlentities($row['PatientContno']); ?></span>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Gender / Age:</strong><br>
                                    <span style="color:#1e293b; font-weight:600;"><?php echo htmlentities($row['PatientGender']); ?> · <?php echo htmlentities($row['PatientAge']); ?> yrs</span>
                                </div>
                            </div>
                            <div class="row" style="margin-top:14px; font-size:14px; line-height:1.8; border-top:1px solid #f1f5f9; padding-top:14px;">
                                <div class="col-md-4">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Attending Doctor:</strong><br>
                                    <span style="color:#1e293b; font-weight:600;">Dr. <?php echo htmlentities($row['docName'] ? $row['docName'] : 'Staff Clinician'); ?></span>
                                </div>
                                <div class="col-md-4">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Residential Address:</strong><br>
                                    <span style="color:#1e293b;"><?php echo htmlentities($row['PatientAdd']); ?></span>
                                </div>
                                <div class="col-md-4">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Baseline Medical History:</strong><br>
                                    <span style="color:#1e293b;"><?php echo htmlentities($row['PatientMedhis']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <!-- Vitals History Table -->
                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-heartbeat" style="color:#6d28d9;"></i> Recorded Clinical Visits & Prescriptions
                            </h4>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Blood Pressure</th>
                                        <th>Weight (kg)</th>
                                        <th>Blood Sugar</th>
                                        <th>Body Temp (°F)</th>
                                        <th>Medical Prescription & Clinical Notes</th>
                                        <th>Visit Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $med_q = mysqli_query($con, "SELECT * FROM tblmedicalhistory WHERE PatientID='$vid' ORDER BY ID DESC");
                                    $cnt = 1;
                                    $has_history = false;
                                    while ($m_row = mysqli_fetch_array($med_q)) {
                                        $has_history = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td><span class="hms-badge active" style="background:#e0f2fe; color:#0369a1;"><?php echo htmlentities($m_row['BloodPressure']); ?></span></td>
                                        <td style="font-weight:600; color:#1e293b;"><?php echo htmlentities($m_row['Weight']); ?> kg</td>
                                        <td style="font-weight:600; color:#1e293b;"><?php echo htmlentities($m_row['BloodSugar']); ?></td>
                                        <td style="font-weight:600; color:#1e293b;"><?php echo htmlentities($m_row['Temperature']); ?> °F</td>
                                        <td style="color:#1e293b; max-width:300px;"><?php echo htmlentities($m_row['MedicalPres']); ?></td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($m_row['CreationDate']); ?></td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_history) { ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:32px 16px; color:#94a3b8;">
                                            No clinical visits recorded on file for this patient.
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
