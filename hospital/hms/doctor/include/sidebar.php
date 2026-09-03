<!-- Doctor Sidebar — MediCare HMS Modern Design -->
<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container">

        <!-- Logo / Brand -->
        <div class="sidebar-logo">
            <div class="logo-icon" style="background:linear-gradient(135deg,#0f4c81,#1976d2);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block;">
                    <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"></path>
                    <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"></path>
                    <circle cx="20" cy="10" r="2"></circle>
                </svg>
            </div>
            <div class="logo-info">
                <span class="logo-name">AHMP</span>
                <span class="logo-role" style="color:#60a5fa;">Doctor Portal</span>
            </div>
        </div>

        <nav>
            <div class="navbar-title">Clinical Workspace</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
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
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'appointment-history.php') ? 'active' : ''; ?>">
                    <a href="appointment-history.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                    <polyline points="9 16 11 18 15 14"></polyline>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Appointments</span></div>
                        </div>
                    </a>
                </li>
            </ul>

            <div class="navbar-title">Patient Management</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'add-patient.php') ? 'active' : ''; ?>">
                    <a href="add-patient.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <line x1="20" y1="8" x2="20" y2="14"></line>
                                    <line x1="23" y1="11" x2="17" y2="11"></line>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Add Patient</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'manage-patient.php' || basename($_SERVER['PHP_SELF']) == 'edit-patient.php' || basename($_SERVER['PHP_SELF']) == 'view-patient.php') ? 'active' : ''; ?>">
                    <a href="manage-patient.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">My Patients</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'search.php') ? 'active' : ''; ?>">
                    <a href="search.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Search Patients</span></div>
                        </div>
                    </a>
                </li>
            </ul>

            <div class="navbar-title">Account</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'edit-profile.php') ? 'active' : ''; ?>">
                    <a href="edit-profile.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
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
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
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
                    <rect x="1" y="3" width="15" height="13"></rect>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
                <span>Emergency: <strong>102</strong></span>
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