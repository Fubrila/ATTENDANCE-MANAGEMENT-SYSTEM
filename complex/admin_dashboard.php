<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTrack Pro - Instructor Dashboard</title>
    <style>
         :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --primary-light: #4895ef;
            --secondary: #7209b7;
            --success: #4cc9f0;
            --success-dark: #3a86ff;
            --danger: #f72585;
            --danger-dark: #b5179e;
            --warning: #f8961e;
            --warning-dark: #f3722c;
            --info: #38b000;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --gray-light: #adb5bd;
            --bg-light: #f5f7fb;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            --card-shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        .dark-mode {
            --primary: #5a7dff;
            --primary-dark: #4a6cf7;
            --primary-light: #6d8eff;
            --secondary: #8a2be2;
            --success: #5bc0de;
            --success-dark: #4aa8c5;
            --danger: #ff6b9d;
            --danger-dark: #e55a8a;
            --warning: #ffa94d;
            --warning-dark: #e5943d;
            --info: #4cd964;
            --light: #2d3748;
            --dark: #e2e8f0;
            --gray: #a0aec0;
            --gray-light: #718096;
            --bg-light: #1a202c;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            --card-shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--bg-light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
            transition: var(--transition);
        }
        /* Dashboard Layout */
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar Styles */
        
        .sidebar {
            width: 240px;
            background: var(--light);
            transition: var(--transition);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
            position: relative;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 1.2rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
        }
        
        .logo i {
            margin-right: 0.5rem;
            font-size: 1.5rem;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
            flex-grow: 1;
        }
        
        .menu-item {
            padding: 0.8rem 1.2rem;
            display: flex;
            align-items: center;
            color: var(--dark);
            text-decoration: none;
            transition: var(--transition);
            font-size: 0.9rem;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }
        
        .menu-item.active {
            background: rgba(67, 97, 238, 0.15);
            color: var(--primary);
            border-left-color: var(--primary);
        }
        
        .menu-item i {
            margin-right: 0.8rem;
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }
        
        .menu-label {
            padding: 0.8rem 1.2rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--gray);
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .menu-badge {
            background: var(--danger);
            color: white;
            border-radius: 10px;
            padding: 0.2rem 0.5rem;
            font-size: 0.7rem;
            margin-left: auto;
        }
        
        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .mode-toggle {
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1.2rem;
            transition: var(--transition);
        }
        
        .mode-toggle:hover {
            color: var(--primary);
        }
        /* Main Content Styles */
        
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }
        
        .top-navbar {
            background: var(--light);
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 99;
        }
        
        .nav-left {
            display: flex;
            align-items: center;
        }
        
        .menu-toggle {
            font-size: 1.3rem;
            cursor: pointer;
            margin-right: 1rem;
            color: var(--primary);
            transition: var(--transition);
        }
        
        .menu-toggle:hover {
            color: var(--primary-dark);
        }
        
        .search-bar {
            display: flex;
            align-items: center;
            background: var(--bg-light);
            border-radius: 20px;
            padding: 0.5rem 1rem;
            width: 300px;
            transition: var(--transition);
        }
        
        .search-bar:focus-within {
            box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
        }
        
        .search-bar input {
            border: none;
            background: transparent;
            width: 100%;
            padding: 0.3rem;
            outline: none;
            font-size: 0.9rem;
            color: var(--dark);
        }
        
        .search-bar i {
            color: var(--gray);
            margin-right: 0.5rem;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            margin-right: 1rem;
            cursor: pointer;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            transition: var(--transition);
        }
        
        .user-info:hover {
            background: var(--bg-light);
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 0.8rem;
            font-size: 0.9rem;
        }
        
        .notification-icon {
            position: relative;
            margin-right: 1.5rem;
            font-size: 1.2rem;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
        }
        
        .notification-icon:hover {
            color: var(--primary);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Content Area */
        
        .content {
            padding: 1.5rem;
            flex: 1;
            overflow-y: auto;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .page-title h1 {
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 0.3rem;
        }
        
        .page-title p {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .header-actions {
            display: flex;
            gap: 0.8rem;
        }
        
        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            background: var(--success-dark);
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        /* Stats Grid */
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.2rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: var(--light);
            border-radius: 10px;
            padding: 1.2rem;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        
        .stat-card:nth-child(1)::before {
            background: var(--primary);
        }
        
        .stat-card:nth-child(2)::before {
            background: var(--success);
        }
        
        .stat-card:nth-child(3)::before {
            background: var(--warning);
        }
        
        .stat-card:nth-child(4)::before {
            background: var(--danger);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.3rem;
            color: white;
        }
        
        .stat-icon.primary {
            background: var(--primary);
        }
        
        .stat-icon.success {
            background: var(--success);
        }
        
        .stat-icon.warning {
            background: var(--warning);
        }
        
        .stat-icon.danger {
            background: var(--danger);
        }
        
        .stat-info h3 {
            font-size: 1.5rem;
            margin-bottom: 0.2rem;
            color: var(--dark);
        }
        
        .stat-info p {
            color: var(--gray);
            font-size: 0.85rem;
        }
        /* Dashboard Grid */
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }
        
        .card {
            background: var(--light);
            border-radius: 10px;
            padding: 1.2rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }
        
        .card:hover {
            box-shadow: var(--card-shadow-hover);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .card-header h3 {
            font-size: 1.1rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .card-header a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
        }
        /* Attendance Table */
        
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        
        .attendance-table th,
        .attendance-table td {
            padding: 0.8rem;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .attendance-table th {
            font-weight: 600;
            color: var(--gray);
            font-size: 0.8rem;
        }
        
        .attendance-table tr {
            transition: var(--transition);
        }
        
        .attendance-table tr:hover {
            background: rgba(0, 0, 0, 0.03);
        }
        
        .student-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }
        
        .student-info {
            display: flex;
            align-items: center;
        }
        
        .status-badge {
            padding: 0.3rem 0.6rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            min-width: 70px;
        }
        
        .status-present {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
            border: 1px solid rgba(76, 201, 240, 0.3);
        }
        
        .status-absent {
            background: rgba(247, 37, 133, 0.1);
            color: var(--danger);
            border: 1px solid rgba(247, 37, 133, 0.3);
        }
        
        .status-late {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
            border: 1px solid rgba(248, 150, 30, 0.3);
        }
        /* Activity List */
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .activity-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.8rem;
            font-size: 0.9rem;
            color: white;
            flex-shrink: 0;
        }
        
        .activity-icon.primary {
            background: var(--primary);
        }
        
        .activity-icon.success {
            background: var(--success);
        }
        
        .activity-icon.warning {
            background: var(--warning);
        }
        
        .activity-icon.danger {
            background: var(--danger);
        }
        
        .activity-content h4 {
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
            color: var(--dark);
        }
        
        .activity-content p {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 0.3rem;
        }
        
        .activity-time {
            font-size: 0.75rem;
            color: var(--gray-light);
        }
        /* Progress Bars */
        
        .progress-container {
            margin-top: 1rem;
        }
        
        .progress-item {
            margin-bottom: 1rem;
        }
        
        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.3rem;
        }
        
        .progress-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .progress-percent {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
        }
        
        .progress-bar {
            height: 6px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1.5s ease-in-out;
        }
        
        .progress-engineering {
            background: var(--primary);
            width: 85%;
        }
        
        .progress-marketing {
            background: var(--success);
            width: 72%;
        }
        
        .progress-accounting {
            background: var(--warning);
            width: 68%;
        }
        
        .progress-network {
            background: var(--primary-light);
            width: 79%;
        }
        /* Tabs */
        
        .tabs {
            display: flex;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }
        
        .tab {
            padding: 0.6rem 1rem;
            cursor: pointer;
            font-weight: 500;
            color: var(--gray);
            transition: var(--transition);
            border-bottom: 2px solid transparent;
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        /* Responsive Design */
        
        @media (max-width: 992px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -240px;
                height: 100vh;
            }
            .sidebar.active {
                left: 0;
            }
            .search-bar {
                width: 200px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 576px) {
            .top-navbar {
                padding: 1rem;
            }
            .content {
                padding: 1rem;
            }
            .search-bar {
                display: none;
            }
            .header-actions {
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
            }
            .btn {
                width: 100%;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .user-info .user-name {
                display: none;
            }
        }
        /* Custom Scrollbar */
        
         ::-webkit-scrollbar {
            width: 6px;
        }
        
         ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
        }
        
         ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        
         ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>EduTrack</span>
                </div>
            </div>

            <div class="sidebar-menu">
                <div class="menu-label">Navigation</div>
                <a href="#" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-user-check"></i>
                    <span>Attendance</span>
                    <span class="menu-badge">5</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Students</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span>Courses</span>
                </a>

                <div class="menu-label">Academic</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-table"></i>
                    <span>Timetable</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-tasks"></i>
                    <span>Assignments</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span>Quizzes</span>
                </a>

                <div class="menu-label">Administrative</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-file-upload"></i>
                    <span>Files</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Warnings</span>
                    <span class="menu-badge">2</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-pie"></i>
                    <span>Reports</span>
                </a>
            </div>

            <div class="sidebar-footer">
                <button class="mode-toggle" id="mode-toggle">
                    <i class="fas fa-moon"></i>
                </button>
                <div class="user-info">
                    <div class="user-avatar">EK</div>
                    <div>
                        <div style="font-weight: 600; font-size: 0.9rem;">Engineer Kingsley</div>
                        <div style="font-size: 0.75rem; color: var(--gray);">H.O.D</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <!-- Top Navigation -->
            <div class="top-navbar">
                <div class="nav-left">
                    <div class="menu-toggle" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </div>
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search students, courses...">
                    </div>
                </div>

                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">7</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Software Engineering Dashboard</h1>
                        <p>Welcome back, Engr Kingsley! Here's your departmental overview.</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-outline">
                            <i class="fas fa-download"></i>
                            Export
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-user-check"></i>
                            Mark Attendance
                        </button>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="tabs">
                    <div class="tab active">Today</div>
                    <div class="tab">This Week</div>
                    <div class="tab">This Month</div>
                    <div class="tab">All Time</div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3>92%</h3>
                            <p>Attendance Rate</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>142</h3>
                            <p>Total Students</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>3</h3>
                            <p>At Risk</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-info">
                            <h3>7</h3>
                            <p>Pending Tasks</p>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Grid -->
                <div class="dashboard-grid">
                    <!-- Left Column -->
                    <div>
                        <!-- Today's Classes Card -->
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-calendar-day"></i> Today's Classes</h3>
                                <a href="#">View All</a>
                            </div>
                            <div class="card-body">
                                <table class="attendance-table">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Time</th>
                                            <th>Room</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Data Structures</td>
                                            <td>04:00 - 5:30</td>
                                            <td>amphi 300</td>
                                            <td><span class="status-badge status-present">Completed</span></td>
                                        </tr>
                                        <tr>
                                            <td>Web Development</td>
                                            <td>05:30 - 7:00</td>
                                            <td>Amphi 500</td>
                                            <td><span class="status-badge status-present">In Progress</span></td>
                                        </tr>
                                        <tr>
                                            <td>Artificial Intelligence</td>
                                            <td>7:00 - 8:30</td>
                                            <td>SWE</td>
                                            <td><span class="status-badge status-absent">Upcoming</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Recent Attendance Card -->
                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-user-check"></i> Recent Attendance</h3>
                                <a href="#">View All</a>
                            </div>
                            <div class="card-body">
                                <table class="attendance-table">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Course</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="student-info">
                                                    <div class="student-avatar">Di</div>
                                                    <div>Dimitry</div>
                                                </div>
                                            </td>
                                            <td>Data Structures</td>
                                            <td>Nov 04, 2025</td>
                                            <td><span class="status-badge status-present">Present</span></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="student-info">
                                                    <div class="student-avatar">FB</div>
                                                    <div>Brian</div>
                                                </div>
                                            </td>
                                            <td>Web Development</td>
                                            <td>Nov 04, 2025</td>
                                            <td><span class="status-badge status-absent">Absent</span></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="student-info">
                                                    <div class="student-avatar">AF</div>
                                                    <div>A. Favour</div>
                                                </div>
                                            </td>
                                            <td>Database Systems</td>
                                            <td>Nov 04, 2025</td>
                                            <td><span class="status-badge status-late">Late</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <!-- At-Risk Students Card -->
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-exclamation-triangle"></i> At-Risk Students</h3>
                                <a href="#">View All</a>
                            </div>
                            <div class="card-body">
                                <ul class="activity-list">
                                    <li class="activity-item">
                                        <div class="activity-icon danger">
                                            <i class="fas fa-user-times"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h4>Moise</h4>
                                            <p>3 consecutive absences</p>
                                            <div class="activity-time">Warning issued</div>
                                        </div>
                                    </li>
                                    <li class="activity-item">
                                        <div class="activity-icon warning">
                                            <i class="fas fa-user-clock"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h4>Espoir</h4>
                                            <p>65% attendance rate</p>
                                            <div class="activity-time">Monitor closely</div>
                                        </div>
                                    </li>
                                    <li class="activity-item">
                                        <div class="activity-icon warning">
                                            <i class="fas fa-tasks"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h4>Eric</h4>
                                            <p>Missed 4 assignments</p>
                                            <div class="activity-time">Follow up needed</div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Department Performance Card -->
                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-chart-bar"></i>Top 3 Departments</h3>
                                <a href="#">View Details</a>
                            </div>
                            <div class="card-body">
                                <div class="progress-container">
                                    <div class="progress-item">
                                        <div class="progress-header">
                                            <span class="progress-label">Software Engineering</span>
                                            <span class="progress-percent">92%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill progress-engineering"></div>
                                        </div>
                                    </div>
                                    <div class="progress-item">
                                        <div class="progress-header">
                                            <span class="progress-label">Network Security</span>
                                            <span class="progress-percent">88%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill progress-network"></div>
                                        </div>
                                    </div>
                                    <div class="progress-item">
                                        <div class="progress-header">
                                            <span class="progress-label">Data Science</span>
                                            <span class="progress-percent">85%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill progress-marketing"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu toggle
            const menuToggle = document.getElementById('menu-toggle');
            const sidebar = document.getElementById('sidebar');

            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });

            // Dark/Light mode toggle
            const modeToggle = document.getElementById('mode-toggle');
            const modeIcon = modeToggle.querySelector('i');

            modeToggle.addEventListener('click', function() {
                document.body.classList.toggle('dark-mode');

                if (document.body.classList.contains('dark-mode')) {
                    modeIcon.classList.remove('fa-moon');
                    modeIcon.classList.add('fa-sun');
                } else {
                    modeIcon.classList.remove('fa-sun');
                    modeIcon.classList.add('fa-moon');
                }
            });

            // Tab functionality
            const tabs = document.querySelectorAll('.tab');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Simulate loading data
            setTimeout(() => {
                // This would typically be an API call in a real application
                console.log('Dashboard data loaded');
            }, 1000);
        });
    </script>
</body>

</html>