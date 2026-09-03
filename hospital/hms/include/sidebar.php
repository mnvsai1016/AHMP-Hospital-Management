<!-- Patient Sidebar — MediCare HMS Modern Design -->
<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container">

        <!-- Logo / Brand -->
        <div class="sidebar-logo">
            <div class="logo-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block;">
                    <path d="M3 21h18"></path>
                    <path d="M5 21V7l7-4 7 4v14"></path>
                    <path d="M9 10h6"></path>
                    <path d="M12 7v6"></path>
                </svg>
            </div>
            <div class="logo-info">
                <span class="logo-name">AHMP</span>
                <span class="logo-role">Patient Portal</span>
            </div>
        </div>

        <nav>
            <div class="navbar-title">Clinical Care</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Dashboard</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'book-appointment.php') ? 'active' : ''; ?>">
                    <a href="book-appointment.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                    <line x1="12" y1="14" x2="12" y2="18"></line>
                                    <line x1="10" y1="16" x2="14" y2="16"></line>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Book Appointment</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'appointment-history.php') ? 'active' : ''; ?>">
                    <a href="appointment-history.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                    <polyline points="9 16 11 18 15 14"></polyline>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">My Appointments</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'manage-medhistory.php' || basename($_SERVER['PHP_SELF']) == 'view-medhistory.php') ? 'active' : ''; ?>">
                    <a href="manage-medhistory.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Medical History</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'my-bed.php') ? 'active' : ''; ?>">
                    <a href="my-bed.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">My Inpatient Bed</span></div>
                        </div>
                    </a>
                </li>
            </ul>

            <div class="navbar-title">Account & Security</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'edit-profile.php') ? 'active' : ''; ?>">
                    <a href="edit-profile.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">My Profile</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'change-password.php') ? 'active' : ''; ?>">
                    <a href="change-password.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Change Password</span></div>
                        </div>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Bottom section -->
        <div class="sidebar-bottom">
            <div class="sidebar-emergency-card">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fca5a5" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block;">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                <span>Emergency: <strong>108</strong></span>
            </div>
            <a href="logout.php" class="sidebar-logout-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Sign Out</span>
            </a>
        </div>

    </div>
</div>