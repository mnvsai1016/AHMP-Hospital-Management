<!-- Admin Sidebar — MediCare HMS Modern Design -->
<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container">

        <!-- Logo / Brand -->
        <div class="sidebar-logo">
            <div class="logo-icon" style="background:linear-gradient(135deg,#4527a0,#7b1fa2);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block;">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
            </div>
            <div class="logo-info">
                <span class="logo-name">AHMP</span>
                <span class="logo-role" style="color:#c084fc;">Admin Portal</span>
            </div>
        </div>

        <nav>
            <div class="navbar-title">Control Center</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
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
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'ai-dashboard.php') ? 'active' : ''; ?>">
                    <a href="ai-dashboard.php" style="background:rgba(0,201,167,0.12);">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00c9a7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title" style="color:#00e5bf; font-weight:700;">AI Risk Analytics</span></div>
                        </div>
                    </a>
                </li>
            </ul>

            <div class="navbar-title">Doctors & Staff</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'doctor-specilization.php' || basename($_SERVER['PHP_SELF']) == 'edit-doctor-specialization.php') ? 'active' : ''; ?>">
                    <a href="doctor-specilization.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"></path>
                                    <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"></path>
                                    <circle cx="20" cy="10" r="2"></circle>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Specializations</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'add-doctor.php') ? 'active' : ''; ?>">
                    <a href="add-doctor.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <line x1="20" y1="8" x2="20" y2="14"></line>
                                    <line x1="23" y1="11" x2="17" y2="11"></line>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Add Doctor</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'manage-doctors.php' || basename($_SERVER['PHP_SELF']) == 'edit-doctor.php') ? 'active' : ''; ?>">
                    <a href="manage-doctors.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Manage Doctors</span></div>
                        </div>
                    </a>
                </li>
            </ul>

            <div class="navbar-title">Patients & Records</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'manage-users.php') ? 'active' : ''; ?>">
                    <a href="manage-users.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Manage Users</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'manage-patient.php' || basename($_SERVER['PHP_SELF']) == 'view-patient.php') ? 'active' : ''; ?>">
                    <a href="manage-patient.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Manage Patients</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'appointment-history.php') ? 'active' : ''; ?>">
                    <a href="appointment-history.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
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
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'manage-beds.php') ? 'active' : ''; ?>">
                    <a href="manage-beds.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9"></path>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Bed & Room Allocation</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'patient-search.php') ? 'active' : ''; ?>">
                    <a href="patient-search.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Patient Search</span></div>
                        </div>
                    </a>
                </li>
            </ul>

            <div class="navbar-title">Reports & Logs</div>
            <ul class="main-navigation-menu">
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'between-dates-reports.php') ? 'active' : ''; ?>">
                    <a href="between-dates-reports.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <line x1="18" y1="20" x2="18" y2="10"></line>
                                    <line x1="12" y1="20" x2="12" y2="4"></line>
                                    <line x1="6" y1="20" x2="6" y2="14"></line>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Date Reports</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'unread-queries.php' || basename($_SERVER['PHP_SELF']) == 'read-query.php') ? 'active' : ''; ?>">
                    <a href="unread-queries.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Queries</span></div>
                        </div>
                    </a>
                </li>
                <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'doctor-logs.php' || basename($_SERVER['PHP_SELF']) == 'user-logs.php') ? 'active' : ''; ?>">
                    <a href="user-logs.php">
                        <div class="item-content">
                            <div class="item-media">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; min-width:20px; min-height:20px;">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                </svg>
                            </div>
                            <div class="item-inner"><span class="title">Session Logs</span></div>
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