<?php
// Count unread alerts for header badge
$alert_count_q = mysqli_query($con, "SELECT COUNT(*) as cnt FROM tbl_alerts WHERE is_read = 0");
$alert_count_row = mysqli_fetch_array($alert_count_q);
$unread_alerts = $alert_count_row ? intval($alert_count_row['cnt']) : 0;
?>
<header class="navbar navbar-default navbar-static-top">
    <div class="navbar-header" style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:13.5px; font-weight:700; color:#4527a0; background:#faf5ff; border:1px solid #e9d5ff; padding:6px 14px; border-radius:20px; display:inline-flex; align-items:center; gap:8px;">
            <i class="fa fa-shield" style="color:#6d28d9; font-size:15px;"></i>Hospital Administration System
        </span>
    </div>

    <div class="navbar-collapse collapse">
        <ul class="nav navbar-right" style="display:flex;align-items:center;gap:12px;margin:0;padding:0;float:right;">

            <li class="hidden-xs">
                <span style="font-size:12px;color:#6d28d9;background:rgba(109,40,217,0.1);border:1px solid rgba(109,40,217,0.25);font-weight:700;padding:5px 14px;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px;">
                    <i class="fa fa-user-circle" style="margin-right:4px;"></i> Admin Control Panel
                </span>
            </li>

            <!-- Alert Bell -->
            <li>
                <a href="unread-queries.php" class="notif-bell-btn" title="System Queries & Alerts">
                    <i class="fa fa-bell"></i>
                    <?php if ($unread_alerts > 0): ?>
                    <span class="notif-badge-dot"><?php echo $unread_alerts; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- AI Dashboard Quick Link -->
            <li class="hidden-xs">
                <a href="ai-dashboard.php" style="display:flex;align-items:center;gap:7px;padding:8px 18px;background:linear-gradient(135deg,#0f4c81,#00c9a7);color:#fff;border-radius:20px;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 3px 10px rgba(0,201,167,0.3);">
                    <i class="fa fa-heartbeat"></i>
                    <span>AI Risk Analytics</span>
                </a>
            </li>

            <!-- User Dropdown -->
            <li class="dropdown current-user">
                <a href="#" class="user-dropdown-btn dropdown-toggle" data-toggle="dropdown">
                    <div class="user-avatar-circle" style="background:linear-gradient(135deg,#4527a0,#7b1fa2);">A</div>
                    <span class="username hidden-xs" style="font-size:13px;font-weight:700;color:#1e293b;">Administrator</span>
                    <i class="fa fa-chevron-down" style="font-size:10px;color:#94a3b8;margin-right:2px;"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-right" style="border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.12);border:1px solid #e2e8f0;padding:8px;">
                    <li style="padding:8px 14px 6px;border-bottom:1px solid #f1f5f9;margin-bottom:4px;">
                        <small style="font-size:11px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Superuser</small>
                        <div style="font-weight:700;color:#1e293b;font-size:13.5px;">Administrator</div>
                    </li>
                    <li><a href="change-password.php" style="padding:8px 12px;border-radius:6px;font-size:13px;"><i class="fa fa-lock" style="color:#64748b;margin-right:8px;"></i> Change Password</a></li>
                    <li><a href="ai-dashboard.php" style="padding:8px 12px;border-radius:6px;font-size:13px;"><i class="fa fa-heartbeat" style="color:#00c9a7;margin-right:8px;"></i> AI Risk Engine</a></li>
                    <li role="separator" style="border-top:1px solid #f1f5f9;margin:4px 0;"></li>
                    <li><a href="logout.php" style="padding:8px 12px;border-radius:6px;font-size:13px;color:#ef4444!important;"><i class="fa fa-sign-out" style="color:#ef4444;margin-right:8px;"></i> Sign Out</a></li>
                </ul>
            </li>
        </ul>
    </div>
</header>
