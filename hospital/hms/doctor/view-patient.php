<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$vid = intval($_GET['viewid']);
$msg = "";
$error = "";

if (isset($_POST['submit_history'])) {
    $bp = mysqli_real_escape_string($con, $_POST['bp']);
    $bs = mysqli_real_escape_string($con, $_POST['bs']);
    $weight = mysqli_real_escape_string($con, $_POST['weight']);
    $temp = mysqli_real_escape_string($con, $_POST['temp']);
    $pres = mysqli_real_escape_string($con, $_POST['pres']);

    $query = mysqli_query($con, "INSERT INTO tblmedicalhistory(PatientID, BloodPressure, BloodSugar, Weight, Temperature, MedicalPres) VALUES('$vid', '$bp', '$bs', '$weight', '$temp', '$pres')");
    if ($query) {
        $msg = "Clinical consultation record and prescription successfully logged!";
    } else {
        $error = "Failed to record medical history. Please try again.";
    }
}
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
                                <i class="fa fa-stethoscope" style="color:#0f4c81; margin-right:8px;"></i>Patient Clinical Record
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Comprehensive patient demographic profile, historical vitals, and physician prescriptions</span>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <a href="manage-patient.php" class="btn btn-default" style="font-size:13px;">
                                <i class="fa fa-arrow-left"></i> Back to Roster
                            </a>
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addHistoryModal" style="font-size:13px;">
                                <i class="fa fa-plus-circle"></i> Log Clinical Visit
                            </button>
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

                    <?php
                    $ret = mysqli_query($con, "SELECT * FROM tblpatient WHERE ID='$vid'");
                    while ($row = mysqli_fetch_array($ret)) {
                    ?>
                    <!-- Patient Demographic Card -->
                    <div class="panel" style="margin-bottom:24px;">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <i class="fa fa-id-card-o" style="color:#0f4c81;"></i> Patient Demographic Profile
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
                                <div class="col-md-6">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Residential Address:</strong><br>
                                    <span style="color:#1e293b;"><?php echo htmlentities($row['PatientAdd']); ?></span>
                                </div>
                                <div class="col-md-6">
                                    <strong style="color:#64748b; font-size:12px; text-transform:uppercase;">Baseline Medical History:</strong><br>
                                    <span style="color:#1e293b;"><?php echo htmlentities($row['PatientMedhis']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <!-- Vitals and Prescriptions History Table -->
                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-heartbeat" style="color:#0f4c81;"></i> Recorded Vitals & Clinical Prescriptions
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
                                        <th>Prescription & Doctor Notes</th>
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
                                            No recorded clinical visits on file. Click <strong>"Log Clinical Visit"</strong> above to record vitals and prescriptions.
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
            
            <!-- Log Visit Modal -->
            <div class="modal fade" id="addHistoryModal" tabindex="-1" role="dialog" aria-labelledby="addHistoryModalLabel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content" style="border-radius:14px; overflow:hidden; border:none; box-shadow:0 20px 50px rgba(0,0,0,0.2);">
                        <div class="modal-header" style="background:#0f4c81; color:#fff; padding:16px 24px;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:0.8;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title" id="addHistoryModalLabel" style="font-weight:700; display:flex; align-items:center; gap:8px;">
                                <i class="fa fa-pencil-square-o"></i> Log Clinical Visit & Prescribe
                            </h4>
                        </div>
                        <form method="post">
                            <div class="modal-body" style="padding:24px;">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Blood Pressure</label>
                                            <input type="text" name="bp" class="form-control" placeholder="e.g. 120/80 mmHg" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Blood Sugar</label>
                                            <input type="text" name="bs" class="form-control" placeholder="e.g. 100 mg/dL" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Weight (kg)</label>
                                            <input type="text" name="weight" class="form-control" placeholder="e.g. 70" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Body Temperature (°F)</label>
                                            <input type="text" name="temp" class="form-control" placeholder="e.g. 98.6" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Medical Prescription & Doctor Clinical Notes</label>
                                    <textarea name="pres" class="form-control" rows="5" placeholder="Prescribe medications, dosage instructions, and clinical advice..." required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer" style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:14px 24px;">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" name="submit_history" class="btn btn-success" style="padding:10px 24px;">
                                    <i class="fa fa-check"></i> Save & Log Consultation
                                </button>
                            </div>
                        </form>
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
