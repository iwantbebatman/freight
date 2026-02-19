<?php



require_once dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'config.php';


if (session_status() === PHP_SESSION_NONE) {
    startHR1Session();
}


if (!isset($_SESSION['hr1_user_id']) || !isset($_SESSION['hr1_user_role'])) {
    header("Location: ../../../../../central_login/login.php");
    exit();
}


$pageTitle = "HR Dashboard";
$currentPage = "dashboard";
$userName = $_SESSION['hr1_name'] ?? 'HR User';
$userRole = $_SESSION['hr1_user_role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - HR Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/freight-management-system/subsystems/HR/public/assets/css/dashboard.css">
</head>
<body>
  
    <aside class="sidebar scrollbar-hide" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="/freight-management-system/subsystems/HR/public/assets/images/logo.png" alt="HR Logo" class="logo-img">
            </div>
            <div class="sidebar-header-icons" style="position: relative;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
</svg>
                <button id="sidebarUserMenuBtn" type="button" style="background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;">
                    <div class="user-avatar-sidebar">HR</div>
                </button>
                <div id="sidebarUserDropdown" style="position: absolute; top: 100%; right: -10px; margin-top: 8px; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.12), 0 0 0 1px rgba(0,0,0,0.05); min-width: 280px; z-index: 1000; display: none; overflow: hidden;">
                    <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <div style="font-weight: 700; font-size: 15px; margin-bottom: 4px;"><?php echo htmlspecialchars($userName); ?></div>
                        <div style="font-size: 13px; opacity: 0.9;">HR <?php echo ucfirst(str_replace('_', ' ', $userRole)); ?></div>
                    </div>
                    <div style="height: 1px; background: linear-gradient(90deg, transparent, rgba(0,0,0,0.05), transparent);"></div>
                    <div style="padding: 8px 0;">
                        <a href="#" onclick="return false;" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: #1f2937; text-decoration: none; transition: all 0.2s ease; font-size: 14px; font-weight: 500;" onmouseenter="this.style.background='#f0f4ff'; this.style.color='#667eea';" onmouseleave="this.style.background='transparent'; this.style.color='#1f2937';">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; flex-shrink: 0; opacity: 0.8;">
                                <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM1.5 20.25a9.75 9.75 0 0119.5 0A.75.75 0 0121 21H3a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                            </svg>
                            <span>My Profile</span>
                        </a>
                        <a href="#" onclick="return false;" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: #1f2937; text-decoration: none; transition: all 0.2s ease; font-size: 14px; font-weight: 500;" onmouseenter="this.style.background='#f0f4ff'; this.style.color='#667eea';" onmouseleave="this.style.background='transparent'; this.style.color='#1f2937';">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; flex-shrink: 0; opacity: 0.8;">
                                <path d="M12 1.5a.75.75 0 01.75.75v6.75h6.75a.75.75 0 010 1.5h-6.75v6.75a.75.75 0 01-1.5 0v-6.75H4.5a.75.75 0 010-1.5h6.75V2.25a.75.75 0 01.75-.75z" />
                            </svg>
                            <span>Settings</span>
                        </a>
                        <div style="height: 1px; background: linear-gradient(90deg, transparent, rgba(0,0,0,0.05), transparent); margin: 8px 0;"></div>

                        <a href="../../../../../central_login/logout.php" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: #dc2626; text-decoration: none; transition: all 0.2s ease; font-size: 14px; font-weight: 500;" onmouseenter="this.style.background='#fee2e2';" onmouseleave="this.style.background='transparent';">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; opacity: 0.8; flex-shrink: 0;">
                                <path fill-rule="evenodd" d="M16.5 3.75a1.5 1.5 0 011.5 1.5v2.625h2.625a1.5 1.5 0 110 3H18v2.625a1.5 1.5 0 11-3 0V10.5h-2.625a1.5 1.5 0 110-3H15V5.25a1.5 1.5 0 011.5-1.5zm-11 13.5a.75.75 0 00-.75.75v2.625H2.25a1.5 1.5 0 110 3h2.625v2.625a1.5 1.5 0 113 0v-2.625h2.625a1.5 1.5 0 110-3H6.75v-2.625a.75.75 0 00-.75-.75z" clip-rule="evenodd" />
                            </svg>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <nav class="sidebar-menu">
            <div class="menu-item">
                <a href="#" class="menu-link active" onclick="setActive(event)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
</svg>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
</svg>
                        Recruitment
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Job Posting</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Applicant Management</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Interview & Selection</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Onboarding</a>
                    </div>
                </div>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
</svg>
                        Performance & Recognition
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">KPI Setup</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Evaluation Records</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Rewards & Incentives</a>
                    </div>
                </div>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
</svg>
                        Training & Development
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Training Programs</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Competency Management</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Succession Planning</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Learning Management</a>
                    </div>
                </div>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
</svg>
                        Time & Attendance
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Attendance Monitoring</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Shift Scheduling</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Timesheets</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Leave Management</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Claims & Reimbursement</a>
                    </div>
                </div>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="menu-icon">
                            <path d="M10.5 9.75a.75.75 0 000 1.5h8.25a.75.75 0 000-1.5H10.5z" />
                            <path fill-rule="evenodd" d="M6 2.25h12A3.75 3.75 0 0121.75 6v12A3.75 3.75 0 0118 21.75H6A3.75 3.75 0 012.25 18V6A3.75 3.75 0 016 2.25zm0 1.5a2.25 2.25 0 00-2.25 2.25v7.5a2.25 2.25 0 002.25 2.25h12a2.25 2.25 0 002.25-2.25v-7.5a2.25 2.25 0 00-2.25-2.25H6z" clip-rule="evenodd" />
                        </svg>
                        Payroll Preparation
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Payroll Inputs</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Compensation Setup</a>
                    </div>
                </div>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="menu-icon">
                            <path fill-rule="evenodd" d="M15.75 1.5a6.75 6.75 0 100 13.5 6.75 6.75 0 000-13.5zM12 4.5a2.25 2.25 0 100 4.5 2.25 2.25 0 000-4.5zM1.5 15.75A6.75 6.75 0 0115.75 9h2.1a.75.75 0 01.75.75v2.19c0 .897-.573 1.173-.82 1.33a9.896 9.896 0 01-4.905 1.23 3.75 3.75 0 00-3.75 3.75v2.19a.75.75 0 01-.75.75H6a6.75 6.75 0 01-4.5-2.25z" clip-rule="evenodd" />
                        </svg>
                        Employee Records
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Employee Master Data</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Documents</a>
                    </div>
                </div>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
</svg>
                        Reports
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">HR Reports</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Draft Analytics</a>
                    </div>
                </div>
            </div>
            <div class="menu-parent">
                <div class="menu-parent-link" onclick="toggleMenu(event)">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
</svg>
                        Settings
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="chevron-icon">
                        <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 01-1.06 0l-7.5-7.5a.75.75 0 011.06-1.06L12 14.69l6.97-6.97a.75.75 0 111.06 1.06l-7.5 7.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="menu-submenu">
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Leave Types</a>
                    </div>
                    <div class="submenu-item">
                        <a href="#" class="menu-link" onclick="setActive(event)">Shift Types</a>
                    </div>
                </div>
            </div>
        </nav>
    </aside>

    <div class="main-container">
        <header class="header">
            <button class="menu-toggle" id="menuToggle" style="display: none; background: none; border: none; font-size: 24px; cursor: pointer;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:24px;height:24px;">
                    <path fill-rule="evenodd" d="M3 6.75A.75.75 0 013.75 6h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 6.75zM3 12a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 12zm0 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                </svg>
            </button>
            <div class="search-bar">
                <input type="text" placeholder="Hinted search text" id="searchInput">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="search-icon">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
        </header>

        <div class="content">
            <h1 class="page-title">Dashboard</h1>
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">
                       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
</svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Total Employees</div>
                        <div class="stat-number">342</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
</svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Pending Actions</div>
                        <div class="stat-number">24</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
</svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">New Hires This Month</div>
                        <div class="stat-number">8</div>
                    </div>
                </div>
            </div>
            <div class="charts-row">
                <div class="chart-card">
                    <div class="chart-title">Workforce Trends</div>
                    <div class="chart-container">
                        <canvas id="enrollmentChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="table-card">
                <div class="table-header">
                    <i class="fas fa-list"></i> Employee List
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Last Evaluation Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#EMP-001</td>
                                <td>John Doe</td>
                                <td>Human Resources</td>
                                <td><span class="status-badge status-active">Active</span></td>
                                <td>2025-12-15</td>
                            </tr>
                            <tr>
                                <td>#EMP-002</td>
                                <td>Jane Smith</td>
                                <td>Finance</td>
                                <td><span class="status-badge status-active">Active</span></td>
                                <td>2025-11-20</td>
                            </tr>
                            <tr>
                                <td>#EMP-003</td>
                                <td>Michael Johnson</td>
                                <td>Operations</td>
                                <td><span class="status-badge status-active">Active</span></td>
                                <td>2025-10-30</td>
                            </tr>
                            <tr>
                                <td>#EMP-004</td>
                                <td>Sarah Williams</td>
                                <td>Marketing</td>
                                <td><span class="status-badge status-pending">On Leave</span></td>
                                <td>2024-09-10</td>
                            </tr>
                            <tr>
                                <td>#EMP-005</td>
                                <td>Robert Brown</td>
                                <td>IT</td>
                                <td><span class="status-badge status-active">Active</span></td>
                                <td>2025-08-25</td>
                            </tr>
                            <tr>
                                <td>#EMP-006</td>
                                <td>Emily Davis</td>
                                <td>Sales</td>
                                <td><span class="status-badge status-active">Active</span></td>
                                <td>2025-07-15</td>
                            </tr>
                            <tr>
                                <td>#EMP-007</td>
                                <td>David Miller</td>
                                <td>Human Resources</td>
                                <td><span class="status-badge status-inactive">Inactive</span></td>
                                <td>2024-05-20</td>
                            </tr>
                            <tr>
                                <td>#EMP-008</td>
                                <td>Lisa Anderson</td>
                                <td>Compliance</td>
                                <td><span class="status-badge status-active">Active</span></td>
                                <td>2025-06-10</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        
        function toggleMenu(event) {
            event.preventDefault();
            const parentLink = event.currentTarget;
            const submenu = parentLink.nextElementSibling;

         
            document.querySelectorAll('.menu-parent-link').forEach(link => {
                if (link !== parentLink && link.classList.contains('expanded')) {
                    link.classList.remove('expanded');
                    link.nextElementSibling.classList.remove('expanded');
                }
            });

         
            parentLink.classList.toggle('expanded');
            submenu.classList.toggle('expanded');
        }

       
        function setActive(event) {
            event.preventDefault();
            document.querySelectorAll('.menu-link').forEach(link => {
                link.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
        }

      
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContainer = document.querySelector('.main-container');

        menuToggle.addEventListener('click', () => {
            const windowWidth = window.innerWidth;
            
            if (windowWidth <= 768) {
                
                sidebar.classList.toggle('active');
                
            } else {
                
                sidebar.classList.toggle('collapsed');
                mainContainer.classList.toggle('collapsed-sidebar');
            }
            
            
            setTimeout(() => {
                if (window.enrollmentChartInstance) {
                    window.enrollmentChartInstance.resize();
                }
            }, 300);
        });

        
        function checkResponsive() {
            const windowWidth = window.innerWidth;
            
            if (windowWidth <= 768) {
                
                menuToggle.style.display = 'flex';
                sidebar.classList.remove('collapsed');
                mainContainer.classList.remove('collapsed-sidebar');
                sidebar.classList.remove('active');
            } else {
                
                menuToggle.style.display = 'flex';
                sidebar.classList.remove('active');
            }
        }

        window.addEventListener('resize', checkResponsive);
        window.addEventListener('load', checkResponsive);

       
        function initChart() {
            const ctx = document.getElementById('enrollmentChart').getContext('2d');
            const gradient1 = ctx.createLinearGradient(0, 0, 0, 400);
            gradient1.addColorStop(0, 'rgba(80, 227, 194, 0.3)');
            gradient1.addColorStop(1, 'rgba(80, 227, 194, 0.01)');

            const gradient2 = ctx.createLinearGradient(0, 0, 0, 400);
            gradient2.addColorStop(0, 'rgba(92, 184, 255, 0.3)');
            gradient2.addColorStop(1, 'rgba(92, 184, 255, 0.01)');

            
            window.enrollmentChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [
                        {
                            label: 'Hires',
                            data: [45, 38, 52, 48, 65, 55, 70, 68, 78, 75, 82, 88],
                            backgroundColor: '#4A90E2',
                            borderRadius: 8,
                            borderSkipped: false,
                        },
                        {
                            label: 'Separations',
                            data: [12, 15, 10, 14, 8, 11, 9, 13, 7, 10, 6, 8],
                            backgroundColor: '#5CB8FF',
                            borderRadius: 8,
                            borderSkipped: false,
                        },
                        {
                            label: 'Target',
                            data: [50, 50, 50, 50, 50, 50, 50, 50, 50, 50, 50, 50],
                            borderColor: '#50E3C2',
                            borderWidth: 2,
                            type: 'line',
                            tension: 0.3,
                            fill: true,
                            backgroundColor: gradient1,
                            borderDash: [],
                            pointRadius: 0,
                            pointHoverRadius: 0,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    weight: '600'
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        }

        
        window.addEventListener('load', initChart);

        
        const sidebarUserMenuBtn = document.getElementById('sidebarUserMenuBtn');
        const sidebarUserDropdown = document.getElementById('sidebarUserDropdown');

        if (sidebarUserMenuBtn && sidebarUserDropdown) {
            
            sidebarUserMenuBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const isVisible = sidebarUserDropdown.style.display !== 'none';
                sidebarUserDropdown.style.display = isVisible ? 'none' : 'block';
            });

            
            document.addEventListener('click', function(e) {
                if (sidebarUserDropdown.style.display === 'block') {
                    if (!sidebarUserMenuBtn.contains(e.target) && !sidebarUserDropdown.contains(e.target)) {
                        sidebarUserDropdown.style.display = 'none';
                    }
                }
            });

           
            sidebarUserDropdown.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.href === '#') {
                        e.preventDefault();
                    }
                    sidebarUserDropdown.style.display = 'none';
                });
            });
        }
    </script>
</body>
</html>

