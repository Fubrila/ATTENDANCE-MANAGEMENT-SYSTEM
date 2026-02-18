<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTrack Pro - Lecturer Dashboard</title>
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
        /* Class Grid */
        
        .class-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .class-card {
            background: var(--light);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }
        
        .class-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }
        
        .class-card.software::before {
            background: var(--primary);
        }
        
        .class-card.network::before {
            background: var(--success);
        }
        
        .class-card.database::before {
            background: var(--warning);
        }
        
        .class-card.web::before {
            background: var(--danger);
        }
        
        .class-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .class-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .class-code {
            font-size: 0.8rem;
            color: var(--gray);
            background: var(--bg-light);
            padding: 0.2rem 0.5rem;
            border-radius: 5px;
        }
        
        .class-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        
        .class-stat {
            text-align: center;
        }
        
        .class-stat-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .class-stat-label {
            font-size: 0.75rem;
            color: var(--gray);
        }
        
        .class-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .class-btn {
            flex: 1;
            padding: 0.5rem;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .class-btn.primary {
            background: var(--primary);
            color: white;
        }
        
        .class-btn.primary:hover {
            background: var(--primary-dark);
        }
        
        .class-btn.outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .class-btn.outline:hover {
            background: var(--primary);
            color: white;
        }
        /* Assignment List */
        
        .assignment-list {
            list-style: none;
        }
        
        .assignment-item {
            display: flex;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .assignment-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .assignment-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.8rem;
            font-size: 1rem;
            color: white;
            flex-shrink: 0;
        }
        
        .assignment-icon.primary {
            background: var(--primary);
        }
        
        .assignment-icon.success {
            background: var(--success);
        }
        
        .assignment-icon.warning {
            background: var(--warning);
        }
        
        .assignment-icon.danger {
            background: var(--danger);
        }
        
        .assignment-content {
            flex: 1;
        }
        
        .assignment-content h4 {
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
            color: var(--dark);
        }
        
        .assignment-content p {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 0.3rem;
        }
        
        .assignment-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--gray-light);
        }
        
        .assignment-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .assignment-action {
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            font-size: 0.8rem;
            transition: var(--transition);
        }
        
        .assignment-action:hover {
            color: var(--primary-dark);
        }
        /* Modal Styles */
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: var(--light);
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            font-size: 1.2rem;
            color: var(--dark);
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
        }
        
        .modal-close:hover {
            color: var(--danger);
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            background: var(--bg-light);
            color: var(--dark);
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
        }
        
        .form-row {
            display: flex;
            gap: 1rem;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: flex-end;
            gap: 0.8rem;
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
        /* Quiz Builder */
        
        .quiz-builder {
            background: var(--bg-light);
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .question-item {
            background: var(--light);
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }
        
        .question-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .option-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .option-item input[type="text"] {
            flex: 1;
            margin-right: 0.5rem;
        }
        
        .option-item input[type="radio"] {
            margin-right: 0.5rem;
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
            .class-grid {
                grid-template-columns: 1fr;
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
            .form-row {
                flex-direction: column;
                gap: 0;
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
                    <span>EduTrack <br> (Group 5😎)</span>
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
    
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-tasks"></i>
                    <span>Assignments</span>
                    <span class="menu-badge">3</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span>Quizzes</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span>Course Materials</span>
                </a>

                <div class="menu-label">Today's Classes</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-laptop-code"></i>
                    <span>Advanced Programming</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-network-wired"></i>
                    <span>Artificial Intelligence</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-database"></i>
                    <span>Advanced Databases</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-code"></i>
                    <span>Web Development</span>
                </a>

                <div class="menu-label">Communication</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-comments"></i>
                    <span>Class Discussions</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-bullhorn"></i>
                    <span>Announcements</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                    <span class="menu-badge">7</span>
                </a>
            </div>

            <div class="sidebar-footer">
                <button class="mode-toggle" id="mode-toggle">
                    <i class="fas fa-moon"></i>
                </button>
                <div class="user-info">
                    <div class="user-avatar">MD</div>
                    <div>
                        <div style="font-weight: 600; font-size: 0.9rem;">Mr. Dee</div>
                        <div style="font-size: 0.75rem; color: var(--gray);">Lecturer</div>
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
                        <input type="text" placeholder="Search students, assignments...">
                    </div>
                </div>

                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">10</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Software & Engineering Lecturer's Dashboard</h1>
                        <p>Manage your classes, assignments, and student interactions</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-outline" id="create-assignment-btn">
                            <i class="fas fa-plus"></i>
                            New Assignment
                        </button>
                        <button class="btn btn-primary" id="mark-attendance-btn">
                            <i class="fas fa-user-check"></i>
                            Mark Attendance
                        </button>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="tabs">
                    <div class="tab active">Overview</div>
                    <div class="tab">Classes</div>
                    <div class="tab">Assignments</div>
                    <div class="tab">Quizzes</div>
                    <div class="tab">Attendance</div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>142</h3>
                            <p>Total Students</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-info">
                            <h3>23</h3>
                            <p>Active Students</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>3</h3>
                            <p>Pending Reviews</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>5</h3>
                            <p>At-Risk Students</p>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Grid -->
                <div class="dashboard-grid">
                    <!-- Left Column -->
                    <div>
                        <!-- My Classes Card -->
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-chalkboard-teacher"></i> My Classes</h3>
                                <a href="#">View All</a>
                            </div>
                            <div class="card-body">
                                <div class="class-grid">
                                    <div class="class-card software">
                                        <div class="class-header">
                                            <div class="class-name">Software Engineering</div>
                                            <div class="class-code">DC301</div>
                                        </div>
                                        <div class="class-stats">
                                            <div class="class-stat">
                                                <div class="class-stat-value">142</div>
                                                <div class="class-stat-label">Students</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">92%</div>
                                                <div class="class-stat-label">Attendance</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">3</div>
                                                <div class="class-stat-label">Assignments</div>
                                            </div>
                                        </div>
                                        <div class="class-actions">
                                            <div class="class-btn primary">Take Attendance</div>
                                            <div class="class-btn outline">View Class</div>
                                        </div>
                                    </div>

                                    <div class="class-card network">
                                        <div class="class-header">
                                            <div class="class-name">Network Security</div>
                                            <div class="class-code">DC405</div>
                                        </div>
                                        <div class="class-stats">
                                            <div class="class-stat">
                                                <div class="class-stat-value">38</div>
                                                <div class="class-stat-label">Students</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">88%</div>
                                                <div class="class-stat-label">Attendance</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">22</div>
                                                <div class="class-stat-label">Active Students</div>
                                            </div>
                                        </div>
                                        <div class="class-actions">
                                            
                                            <div class="class-btn outline">View Class</div>
                                        </div>
                                    </div>

                                    <div class="class-card database">
                                        <div class="class-header">
                                            <div class="class-name">Banking & Finance</div>
                                            <div class="class-code">DC302</div>
                                        </div>
                                        <div class="class-stats">
                                            <div class="class-stat">
                                                <div class="class-stat-value">35</div>
                                                <div class="class-stat-label">Students</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">85%</div>
                                                <div class="class-stat-label">Attendance</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">12</div>
                                                <div class="class-stat-label">Active Students</div>
                                            </div>
                                        </div>
                                        <div class="class-actions">
                                            
                                            <div class="class-btn outline">View Class</div>
                                        </div>
                                    </div>

                                    <div class="class-card web">
                                        <div class="class-header">
                                            <div class="class-name">Hardware & Maintenance</div>
                                            <div class="class-code">DC401</div>
                                        </div>
                                        <div class="class-stats">
                                            <div class="class-stat">
                                                <div class="class-stat-value">45</div>
                                                <div class="class-stat-label">Students</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">90%</div>
                                                <div class="class-stat-label">Attendance</div>
                                            </div>
                                            <div class="class-stat">
                                                <div class="class-stat-value">40</div>
                                                <div class="class-stat-label">Active Students</div>
                                            </div>
                                        </div>
                                        <div class="class-actions">
                                            
                                            <div class="class-btn outline">View Class</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Assignments Card -->
                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-tasks"></i> Recent Assignments</h3>
                                <a href="#">View All</a>
                            </div>
                            <div class="card-body">
                                <ul class="assignment-list">
                                    <li class="assignment-item">
                                        <div class="assignment-icon primary">
                                            <i class="fas fa-file-code"></i>
                                        </div>
                                        <div class="assignment-content">
                                            <h4>Data Structures Project</h4>
                                            <p>Implement a binary search tree with traversal methods</p>
                                            <div class="assignment-meta">
                                                <span>Due: Nov 04, 2025</span>
                                                <span>Submitted: 85/142</span>
                                            </div>
                                        </div>
                                        <div class="assignment-actions">
                                            <button class="assignment-action">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="assignment-action">
                                                <i class="fas fa-download"></i>
                                            </button>
                                        </div>
                                    </li>
                                    <li class="assignment-item">
                                        <div class="assignment-icon success">
                                            <i class="fas fa-database"></i>
                                        </div>
                                        <div class="assignment-content">
                                            <h4>SQL Query Practice</h4>
                                            <p>Write complex SQL queries for the provided database schema</p>
                                            <div class="assignment-meta">
                                                <span>Due: Nov 02, 2025</span>
                                                <span>Submitted: 38/142</span>
                                            </div>
                                        </div>
                                        <div class="assignment-actions">
                                            <button class="assignment-action">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="assignment-action">
                                                <i class="fas fa-download"></i>
                                            </button>
                                        </div>
                                    </li>
                                    <li class="assignment-item">
                                        <div class="assignment-icon warning">
                                            <i class="fas fa-shield-alt"></i>
                                        </div>
                                        <div class="assignment-content">
                                            <h4>Network Security Lab</h4>
                                            <p>Configure firewall rules and analyze network traffic</p>
                                            <div class="assignment-meta">
                                                <span>Due: oct 28, 2025</span>
                                                <span>Submitted: 35/142</span>
                                            </div>
                                        </div>
                                        <div class="assignment-actions">
                                            <button class="assignment-action">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="assignment-action">
                                                <i class="fas fa-download"></i>
                                            </button>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <!-- Quick Actions Card -->
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                            </div>
                            <div class="card-body">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem;">
                                    <button class="btn btn-outline" style="font-size: 0.8rem; padding: 0.8rem;">
                                        <i class="fas fa-plus"></i>
                                        New Quiz
                                    </button>
                                    <button class="btn btn-outline" style="font-size: 0.8rem; padding: 0.8rem;">
                                        <i class="fas fa-upload"></i>
                                        Upload Material
                                    </button>
                                    <button class="btn btn-outline" style="font-size: 0.8rem; padding: 0.8rem;">
                                        <i class="fas fa-bullhorn"></i>
                                        Announcement
                                    </button>
                                    <button class="btn btn-outline" style="font-size: 0.8rem; padding: 0.8rem;">
                                        <i class="fas fa-chart-bar"></i>
                                        Generate Report
                                    </button>
                                    <button class="btn btn-outline" style="font-size: 0.8rem; padding: 0.8rem;">
                                        <i class="fas fa-comments"></i>
                                        Class Forum
                                    </button>
                                    <button class="btn btn-outline" style="font-size: 0.8rem; padding: 0.8rem;">
                                        <i class="fas fa-calendar"></i>
                                        Schedule Class
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Deadlines Card -->
                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-calendar-alt"></i> Upcoming Deadlines</h3>
                                <a href="#">View All</a>
                            </div>
                            <div class="card-body">
                                <ul class="assignment-list">
                                    <li class="assignment-item">
                                        <div class="assignment-icon danger">
                                            <i class="fas fa-exclamation"></i>
                                        </div>
                                        <div class="assignment-content">
                                            <h4>Web Dev Project</h4>
                                            <p>Due tomorrow</p>
                                            <div class="assignment-meta">
                                                <span>Nov 5, 2025</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="assignment-item">
                                        <div class="assignment-icon warning">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="assignment-content">
                                            <h4>Database Assignment</h4>
                                            <p>Due in 3 days</p>
                                            <div class="assignment-meta">
                                                <span>Nov 6, 2025</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="assignment-item">
                                        <div class="assignment-icon primary">
                                            <i class="fas fa-flag"></i>
                                        </div>
                                        <div class="assignment-content">
                                            <h4>Class(Mr. Abanji) </h4>
                                            <p>Due next 2 weeks</p>
                                            <div class="assignment-meta">
                                                <span>Nov 13, 2025</span>
                                                <span>9:00pm - 10:00pm</span>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Student Performance Card -->
                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-chart-line"></i> Student Performance</h3>
                                <a href="#">View Details</a>
                            </div>
                            <div class="card-body">
                                <div style="text-align: center; margin-bottom: 1rem;">
                                    <div style="font-size: 1.5rem; font-weight: 600; color: var(--primary);">78.5%</div>
                                    <div style="font-size: 0.8rem; color: var(--gray);">Average Grade</div>
                                </div>
                                <div style="display: flex; justify-content: space-between; font-size: 0.8rem;">
                                    <div style="text-align: center;">
                                        <div style="font-weight: 600; color: var(--success);">24%</div>
                                        <div style="color: var(--gray);">Distinction</div>
                                    </div>
                                    <div style="text-align: center;">
                                        <div style="font-weight: 600; color: var(--primary);">42%</div>
                                        <div style="color: var(--gray);">Upper <br> Credit</div>
                                    </div>
                                    <div style="text-align: center;">
                                        <div style="font-weight: 600; color: var(--warning);">28%</div>
                                        <div style="color: var(--gray);">Lower Credit <br> /Passed</div>
                                    </div>
                                    <div style="text-align: center;">
                                        <div style="font-weight: 600; color: var(--danger);">6%</div>
                                        <div style="color: var(--gray);">Failed</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Assignment Modal -->
    <div class="modal" id="assignment-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Create New Assignment</h3>
                <button class="modal-close" id="close-assignment-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="assignment-title">Assignment Title</label>
                    <input type="text" id="assignment-title" class="form-control" placeholder="Enter assignment title">
                </div>
                <div class="form-group">
                    <label for="assignment-class">Select Class</label>
                    <select id="assignment-class" class="form-control">
                        <option value="">Select a class</option>
                        <option value="cs301">Mobile Development</option>
                        <option value="cs405">Artificial Intelligence</option>
                        <option value="cs302">Advanced Databases</option>
                        <option value="cs401">Web Development</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="assignment-due">Due Date</label>
                        <input type="date" id="assignment-due" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="assignment-points">Total Points</label>
                        <input type="number" id="assignment-points" class="form-control" placeholder="100">
                    </div>
                </div>
                <div class="form-group">
                    <label for="assignment-instructions">Instructions</label>
                    <textarea id="assignment-instructions" class="form-control" rows="4" placeholder="Enter assignment instructions"></textarea>
                </div>
                <div class="form-group">
                    <label for="assignment-files">Attach Files</label>
                    <input type="file" id="assignment-files" class="form-control" multiple>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancel-assignment">Cancel</button>
                <button class="btn btn-primary" id="save-assignment">Create Assignment</button>
            </div>
        </div>
    </div>

    <!-- Mark Attendance Modal -->
    <div class="modal" id="attendance-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Mark Attendance</h3>
                <button class="modal-close" id="close-attendance-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="attendance-class">Select Class</label>
                    <select id="attendance-class" class="form-control">
                        <option value="">Select a class</option>
                        <option value="cs301">Cyber Security</option>
                        <option value="cs405">Advanced Network& Security</option>
                        <option value="cs302">Advanced Databases</option>
                        <option value="cs401">Web Development</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="attendance-date">Date</label>
                    <input type="date" id="attendance-date" class="form-control" value="2023-10-15">
                </div>
                <div class="form-group">
                    <label for="attendance-period">Period</label>
                    <select id="attendance-period" class="form-control">
                        <option value="1">Period 1 (4:00 - 5:30)</option>
                        <option value="2">Period 2 (5:30 - 7:00)</option>
                        <option value="3">Period 3 (7:00 - 8:30)</option>
                    </select>
                </div>

                <div style="margin-top: 1.5rem;">
                    <h4 style="margin-bottom: 1rem;">Student Attendance</h4>
                    <div style="max-height: 300px; overflow-y: auto;">
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="student-info">
                                            <div class="student-avatar">D</div>
                                            <div>Dimitry</div>
                                        </div>
                                    </td>
                                    <td>
                                        <select class="form-control" style="width: 120px; font-size: 0.8rem;">
                                            <option value="present">Present</option>
                                            <option value="absent">Absent</option>
                                            <option value="late">Late</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="student-info">
                                            <div class="student-avatar">FB</div>
                                            <div>Brain</div>
                                        </div>
                                    </td>
                                    <td>
                                        <select class="form-control" style="width: 120px; font-size: 0.8rem;">
                                            <option value="present">Present</option>
                                            <option value="absent" selected>Absent</option>
                                            <option value="late">Late</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="student-info">
                                            <div class="student-avatar">AF</div>
                                            <div>A. Favour</div>
                                        </div>
                                    </td>
                                    <td>
                                        <select class="form-control" style="width: 120px; font-size: 0.8rem;">
                                            <option value="present">Present</option>
                                            <option value="absent">Absent</option>
                                            <option value="late" selected>Late</option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancel-attendance">Cancel</button>
                <button class="btn btn-primary" id="save-attendance">Save Attendance</button>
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

            // Assignment Modal
            const assignmentModal = document.getElementById('assignment-modal');
            const createAssignmentBtn = document.getElementById('create-assignment-btn');
            const closeAssignmentModal = document.getElementById('close-assignment-modal');
            const cancelAssignment = document.getElementById('cancel-assignment');

            createAssignmentBtn.addEventListener('click', function() {
                assignmentModal.classList.add('active');
            });

            closeAssignmentModal.addEventListener('click', function() {
                assignmentModal.classList.remove('active');
            });

            cancelAssignment.addEventListener('click', function() {
                assignmentModal.classList.remove('active');
            });

            // Attendance Modal
            const attendanceModal = document.getElementById('attendance-modal');
            const markAttendanceBtn = document.getElementById('mark-attendance-btn');
            const closeAttendanceModal = document.getElementById('close-attendance-modal');
            const cancelAttendance = document.getElementById('cancel-attendance');

            markAttendanceBtn.addEventListener('click', function() {
                attendanceModal.classList.add('active');
            });

            closeAttendanceModal.addEventListener('click', function() {
                attendanceModal.classList.remove('active');
            });

            cancelAttendance.addEventListener('click', function() {
                attendanceModal.classList.remove('active');
            });

            // Save Assignment
            const saveAssignment = document.getElementById('save-assignment');

            saveAssignment.addEventListener('click', function() {
                const title = document.getElementById('assignment-title').value;
                const classVal = document.getElementById('assignment-class').value;

                if (!title || !classVal) {
                    alert('Please fill in all required fields');
                    return;
                }

                // In a real app, you would save the assignment to the database
                alert('Assignment created successfully!');
                assignmentModal.classList.remove('active');

                // Reset form
                document.getElementById('assignment-title').value = '';
                document.getElementById('assignment-class').value = '';
                document.getElementById('assignment-due').value = '';
                document.getElementById('assignment-points').value = '';
                document.getElementById('assignment-instructions').value = '';
            });

            // Save Attendance
            const saveAttendance = document.getElementById('save-attendance');

            saveAttendance.addEventListener('click', function() {
                const classVal = document.getElementById('attendance-class').value;
                const date = document.getElementById('attendance-date').value;

                if (!classVal) {
                    alert('Please select a class');
                    return;
                }

                // In a real app, you would save the attendance to the database
                alert('Attendance saved successfully!');
                attendanceModal.classList.remove('active');
            });

            // Class card actions
            const classCards = document.querySelectorAll('.class-card');

            classCards.forEach(card => {
                const takeAttendanceBtn = card.querySelector('.class-btn.primary');
                const viewClassBtn = card.querySelector('.class-btn.outline');

                takeAttendanceBtn.addEventListener('click', function() {
                    const className = card.querySelector('.class-name').textContent;
                    document.getElementById('attendance-class').value =
                        className === 'Web Programming' ? '' :
                        className === 'Advanced Network & Security' ? '' :
                        className === 'Advanced Database' ? '' : '';
                    attendanceModal.classList.add('active');
                });

                viewClassBtn.addEventListener('click', function() {
                    const className = card.querySelector('.class-name').textContent;
                    alert(`Viewing details for ${className}`);
                    // In a real app, you would navigate to the class details page
                });
            });

            // Simulate loading data
            setTimeout(() => {
                console.log('Lecturer dashboard data loaded');
            }, 1000);
        });
    </script>
</body>

</html>