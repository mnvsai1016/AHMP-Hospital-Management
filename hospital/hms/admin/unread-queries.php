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
    <title>Support Queries — MediCare HMS</title>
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
                                <i class="fa fa-envelope-o" style="color:#6d28d9; margin-right:8px;"></i>Hospital Inquiries & Queries
                            </h1>
                            <span style="font-size:13px; color:#64748b;">Public contact inquiries, support tickets, and patient questions</span>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <a href="unread-queries.php" class="btn btn-primary" style="font-size:13px; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                <i class="fa fa-envelope"></i> Unread Queries
                            </a>
                            <a href="read-query.php" class="btn btn-default" style="font-size:13px;">
                                <i class="fa fa-check"></i> Read Queries
                            </a>
                        </div>
                    </div>

                    <div class="hms-table-card">
                        <div class="hms-table-header">
                            <h4 class="hms-table-title">
                                <i class="fa fa-inbox" style="color:#6d28d9;"></i> Pending Unread Inquiries
                            </h4>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-hover" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">#</th>
                                        <th>Sender Name</th>
                                        <th>Email Address</th>
                                        <th>Contact No</th>
                                        <th>Message Preview</th>
                                        <th>Received Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT * FROM tblcontactus WHERE IsRead IS NULL OR IsRead=0 ORDER BY id DESC");
                                    $cnt = 1;
                                    $has_queries = false;
                                    while ($row = mysqli_fetch_array($sql)) {
                                        $has_queries = true;
                                    ?>
                                    <tr>
                                        <td style="font-weight:700; color:#94a3b8;"><?php echo $cnt; ?></td>
                                        <td style="font-weight:700; color:#1e293b;">
                                            <i class="fa fa-user" style="color:#00c9a7; margin-right:6px;"></i>
                                            <?php echo htmlentities($row['fullname']); ?>
                                        </td>
                                        <td><?php echo htmlentities($row['email']); ?></td>
                                        <td><?php echo htmlentities($row['contactno']); ?></td>
                                        <td style="color:#64748b; max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                            <?php echo htmlentities($row['message']); ?>
                                        </td>
                                        <td style="color:#64748b; font-size:12.5px;"><?php echo htmlentities($row['PostingDate']); ?></td>
                                        <td>
                                            <a href="query-details.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary" style="padding:4px 12px; font-size:11.5px; background:linear-gradient(135deg,#6d28d9,#8b5cf6)!important;">
                                                <i class="fa fa-eye"></i> View & Reply
                                            </a>
                                        </td>
                                    </tr>
                                    <?php 
                                        $cnt++;
                                    } 
                                    ?>

                                    <?php if (!$has_queries) { ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:36px 16px; color:#94a3b8;">
                                            <i class="fa fa-envelope-open-o" style="font-size:36px; color:#cbd5e1; display:block; margin-bottom:10px;"></i>
                                            No pending unread queries found.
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
