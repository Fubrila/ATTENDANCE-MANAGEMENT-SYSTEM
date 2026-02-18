<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub - Student Dashboard</title>
    <style>
        :root {
            --primary: #6C63FF;
            --primary-dark: #5A52D5;
            --primary-light: #8B85FF;
            --secondary: #FF6584;
            --success: #36D1DC;
            --success-dark: #2BB4BD;
            --danger: #FF6B6B;
            --danger-dark: #E55A5A;
            --warning: #FFD166;
            --warning-dark: #E6B952;
            --info: #4ECDC4;
            --light: #F8F9FA;
            --dark: #2D3748;
            --gray: #718096;
            --gray-light: #A0AEC0;
            --bg-light: #F7FAFC;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --card-shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .dark-mode {
            --primary: #8B85FF;
            --primary-dark: #7A74E6;
            --primary-light: #9D97FF;
            --secondary: #FF7B95;
            --success: #4ED8E1;
            --success-dark: #3DC2CB;
            --danger: #FF8181;
            --danger-dark: #E66B6B;
            --warning: #FFD97A;
            --warning-dark: #E6C26D;
            --info: #5ED9D1;
            --light: #2D3748;
            --dark: #E2E8F0;
            --gray: #A0AEC0;
            --gray-light: #718096;
            --bg-light: #1A202C;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            --card-shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            width: 260px;
            background: var(--light);
            transition: var(--transition);
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.05);
            z-index: 100;
            position: relative;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary);
        }

        .logo i {
            margin-right: 0.5rem;
            font-size: 1.6rem;
        }

        .sidebar-menu {
            padding: 1rem 0;
            flex-grow: 1;
        }

        .menu-item {
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            color: var(--dark);
            text-decoration: none;
            transition: var(--transition);
            font-size: 0.95rem;
            border-left: 4px solid transparent;
            margin: 0.2rem 0;
        }

        .menu-item:hover {
            background: rgba(108, 99, 255, 0.08);
            color: var(--primary);
            padding-left: 1.7rem;
        }

        .menu-item.active {
            background: rgba(108, 99, 255, 0.12);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .menu-item i {
            margin-right: 0.8rem;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        .menu-label {
            padding: 1rem 1.5rem 0.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--gray);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .menu-badge {
            background: var(--secondary);
            color: white;
            border-radius: 12px;
            padding: 0.2rem 0.6rem;
            font-size: 0.75rem;
            margin-left: auto;
        }

        .sidebar-footer {
            padding: 1.2rem;
            border-top: 1px solid rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .mode-toggle {
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1.3rem;
            transition: var(--transition);
            padding: 0.5rem;
            border-radius: 50%;
        }

        .mode-toggle:hover {
            color: var(--primary);
            background: rgba(108, 99, 255, 0.1);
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
            padding: 1.2rem 2rem;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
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
            font-size: 1.4rem;
            cursor: pointer;
            margin-right: 1.5rem;
            color: var(--primary);
            transition: var(--transition);
            padding: 0.5rem;
            border-radius: 8px;
        }

        .menu-toggle:hover {
            color: var(--primary-dark);
            background: rgba(108, 99, 255, 0.1);
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: var(--bg-light);
            border-radius: 12px;
            padding: 0.7rem 1.2rem;
            width: 400px;
            transition: var(--transition);
        }

        .search-bar:focus-within {
            box-shadow: 0 0 0 2px rgba(108, 99, 255, 0.2);
        }

        .search-bar input {
            border: none;
            background: transparent;
            width: 100%;
            padding: 0.3rem;
            outline: none;
            font-size: 0.95rem;
            color: var(--dark);
        }

        .search-bar i {
            color: var(--gray);
            margin-right: 0.8rem;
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
            padding: 0.5rem 1rem;
            border-radius: 12px;
            transition: var(--transition);
        }

        .user-info:hover {
            background: var(--bg-light);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 0.8rem;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(108, 99, 255, 0.3);
        }

        .notification-icon {
            position: relative;
            margin-right: 1.5rem;
            font-size: 1.3rem;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            padding: 0.5rem;
            border-radius: 8px;
        }

        .notification-icon:hover {
            color: var(--primary);
            background: rgba(108, 99, 255, 0.1);
        }

        .notification-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        /* Content Area */
        .content {
            padding: 2rem;
            flex: 1;
            overflow-y: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            animation: fadeIn 0.8s ease;
        }

        .page-title h1 {
            font-size: 1.8rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-title p {
            color: var(--gray);
            font-size: 1rem;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(108, 99, 255, 0.3);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: var(--success-dark);
            transform: translateY(-3px);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--light);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-shadow-hover);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }

        .stat-card:nth-child(1)::before { background: var(--primary); }
        .stat-card:nth-child(2)::before { background: var(--success); }
        .stat-card:nth-child(3)::before { background: var(--warning); }
        .stat-card:nth-child(4)::before { background: var(--secondary); }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.2rem;
            font-size: 1.5rem;
            color: white;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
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

        .stat-icon.secondary {
            background: var(--secondary);
        }

        .stat-info h3 {
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .stat-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            margin-top: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .trend-up {
            color: var(--success);
        }

        .trend-down {
            color: var(--danger);
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .card {
            background: var(--light);
            border-radius: 16px;
            padding: 1.8rem;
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
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        .card-header h3 {
            font-size: 1.3rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .card-header a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            transition: var(--transition);
        }

        .card-header a:hover {
            gap: 0.5rem;
        }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .tab {
            padding: 0.8rem 1.2rem;
            cursor: pointer;
            font-weight: 500;
            color: var(--gray);
            transition: var(--transition);
            border-bottom: 3px solid transparent;
        }

        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        /* Today's Schedule */
        .schedule-list {
            list-style: none;
        }

        .schedule-item {
            display: flex;
            margin-bottom: 1.2rem;
            padding-bottom: 1.2rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            animation: slideIn 0.5s ease;
        }

        .schedule-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .schedule-time {
            width: 90px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: var(--bg-light);
            padding: 0.8rem;
            border-radius: 10px;
            margin-right: 1rem;
        }

        .schedule-details {
            flex: 1;
        }

        .schedule-details h4 {
            font-size: 1.05rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .schedule-details p {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        .schedule-status {
            font-size: 0.8rem;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }

        .status-upcoming {
            background: rgba(108, 99, 255, 0.1);
            color: var(--primary);
        }

        .status-ongoing {
            background: rgba(54, 209, 220, 0.1);
            color: var(--success);
        }

        .status-completed {
            background: rgba(255, 214, 102, 0.1);
            color: var(--warning);
        }

        /* Assignment List */
        .assignment-list {
            list-style: none;
        }

        .assignment-item {
            display: flex;
            margin-bottom: 1.2rem;
            padding-bottom: 1.2rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        .assignment-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .assignment-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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

        .assignment-icon.secondary {
            background: var(--secondary);
        }

        .assignment-content {
            flex: 1;
        }

        .assignment-content h4 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .assignment-content p {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        .assignment-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--gray-light);
        }

        .assignment-actions {
            display: flex;
            gap: 0.7rem;
        }

        .assignment-action {
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            font-size: 0.9rem;
            transition: var(--transition);
            padding: 0.5rem;
            border-radius: 8px;
        }

        .assignment-action:hover {
            color: var(--primary-dark);
            background: rgba(108, 99, 255, 0.1);
        }

        /* Course Grid */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.8rem;
            margin-top: 1.5rem;
        }

        .course-card {
            background: var(--light);
            border-radius: 16px;
            padding: 1.8rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-shadow-hover);
        }

        .course-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
        }

        .course-card.software::before { background: var(--primary); }
        .course-card.network::before { background: var(--success); }
        .course-card.database::before { background: var(--success); }
        .course-card.web::before { background: var(--secondary); }

        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.2rem;
        }

        .course-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
        }

        .course-code {
            font-size: 0.85rem;
            color: var(--gray);
            background: var(--bg-light);
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
        }

        .course-instructor {
            font-size: 0.95rem;
            color: var(--gray);
            margin-bottom: 1.2rem;
        }

        .course-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .course-stat {
            text-align: center;
        }

        .course-stat-value {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--dark);
        }

        .course-stat-label {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .course-actions {
            display: flex;
            gap: 0.8rem;
        }

        .course-btn {
            flex: 1;
            padding: 0.7rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .course-btn.primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(108, 99, 255, 0.3);
        }

        .course-btn.primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
        }

        .course-btn.outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .course-btn.outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        /* Live Sessions */
        .live-sessions {
            margin-top: 1.5rem;
        }

        .session-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.2rem;
            padding: 1.2rem;
            background: var(--bg-light);
            border-radius: 12px;
            transition: var(--transition);
        }

        .session-item:hover {
            background: rgba(108, 99, 255, 0.05);
        }

        .session-live {
            background: rgba(255, 101, 132, 0.1);
            border-left: 4px solid var(--secondary);
        }

        .session-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
            color: white;
            background: var(--primary);
        }

        .session-live .session-icon {
            background: var(--secondary);
            animation: pulse 2s infinite;
        }

        .session-content {
            flex: 1;
        }

        .session-content h4 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .session-content p {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .session-time {
            font-size: 0.8rem;
            color: var(--gray-light);
        }

        .session-badge {
            background: var(--secondary);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 1rem;
        }

        /* Video Resources */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .video-card {
            background: var(--light);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }

        .video-thumbnail {
            height: 160px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .video-thumbnail::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
        }

        .video-play {
            position: absolute;
            z-index: 2;
        }

        .video-content {
            padding: 1.2rem;
        }

        .video-content h4 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .video-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* Profile Section */
        .profile-section {
            margin-top: 2rem;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 600;
            margin-right: 1.5rem;
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.3);
        }

        .profile-info h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .profile-info p {
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        .profile-stats {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
        }

        .profile-stat {
            text-align: center;
        }

        .profile-stat-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
        }

        .profile-stat-label {
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 992px) {
            .course-grid, .video-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -260px;
                height: 100vh;
            }

            .sidebar.active {
                left: 0;
            }

            .search-bar {
                width: 250px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .course-grid, .video-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .top-navbar {
                padding: 1rem;
            }

            .content {
                padding: 1.5rem;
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

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-avatar {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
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
                    <span>LearnHub</span>
                </div>
            </div>
            
            <div class="sidebar-menu">
                <div class="menu-label">Dashboard</div>
                <a href="#" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Overview</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>My Schedule</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span>My Courses</span>
                </a>
                
                <div class="menu-label">Learning</div>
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
                    <i class="fas fa-video"></i>
                    <span>Video Library</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-broadcast-tower"></i>
                    <span>Live Sessions</span>
                    <span class="menu-badge">2</span>
                </a>
                
                <div class="menu-label">Academic</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Grades & Progress</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-user-check"></i>
                    <span>Attendance</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-file-download"></i>
                    <span>Resources</span>
                </a>
                
                <div class="menu-label">Community</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-comments"></i>
                    <span>Discussions</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-user-friends"></i>
                    <span>Study Groups</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-bullhorn"></i>
                    <span>Announcements</span>
                </a>
                
                <div class="menu-label">Account</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
            
            <div class="sidebar-footer">
                <button class="mode-toggle" id="mode-toggle">
                    <i class="fas fa-moon"></i>
                </button>
                <div class="user-info">
                    <div class="user-avatar">G5</div>
                    <div>
                        <div style="font-weight: 600; font-size: 0.95rem;">Group 5</div>
                        <div style="font-size: 0.8rem; color: var(--gray);">Software Engineering</div>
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
                        <input type="text" placeholder="Search courses, assignments, resources...">
                    </div>
                </div>
                
                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </div>
                    <div class="user-info" id="profile-toggle">
                        <div class="user-avatar">G5</div>
                        <div class="user-name">
                            <div style="font-weight: 600;">Group 5</div>
                            <div style="font-size: 0.8rem; color: var(--gray);">Student</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Welcome back, Group 5!</h1>
                        <p>Here's your learning overview for today. You have 3 upcoming classes and 2 pending assignments.</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-outline">
                            <i class="fas fa-download"></i>
                            Export Report
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i>
                            View Schedule
                        </button>
                    </div>
                </div>
                
                <!-- Tabs -->
                <div class="tabs">
                    <div class="tab active">Dashboard</div>
                    <div class="tab">Courses</div>
                    <div class="tab">Assignments</div>
                    <div class="tab">Live Sessions</div>
                    <div class="tab">Video Library</div>
                    <div class="tab">Profile</div>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="stat-info">
                            <h3>8</h3>
                            <p>Active Courses</p>
                            <div class="stat-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>1 new this semester</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-info">
                            <h3>87%</h3>
                            <p>Quiz Success</p>
                            <div class="stat-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>5% from last week</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-info">
                            <h3>3.8</h3>
                            <p>Current GPA</p>
                            <div class="stat-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>0.2 this semester</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon secondary">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3>49%</h3>
                            <p>Attendance Rate</p>
                            <div class="stat-trend trend-down">
                                <i class="fas fa-arrow-down"></i>
                                <span>45% from last month</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Dashboard Grid -->
                <div class="dashboard-grid">
                    <!-- Left Column -->
                    <div>
                        <!-- Today's Schedule Card -->
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-calendar-day"></i> Today's Schedule</h3>
                                <a href="#">View Full Schedule <i class="fas fa-arrow-right"></i></a>
                            </div>
                            <div class="card-body">
                                <ul class="schedule-list">
                                    <li class="schedule-item">
                                        <div class="schedule-time">
                                            <span>04:00</span>
                                            <span>AM</span>
                                        </div>
                                        <div class="schedule-details">
                                            <h4>Data Structures & Algorithms</h4>
                                            <p>Mr. Carlson • Amphi 500</p>
                                            <span class="schedule-status status-completed">Completed</span>
                                        </div>
                                    </li>
                                    <li class="schedule-item">
                                        <div class="schedule-time">
                                            <span>05:30</span>
                                            <span>PM</span>
                                        </div>
                                        <div class="schedule-details">
                                            <h4>Web Development</h4>
                                            <p>Mr. Abang • Amphi 300</p>
                                            <span class="schedule-status status-ongoing">In Progress</span>
                                        </div>
                                    </li>
                                    <li class="schedule-item">
                                        <div class="schedule-time">
                                            <span>07:00</span>
                                            <span>PM</span>
                                        </div>
                                        <div class="schedule-details">
                                            <h4>Database Systems</h4>
                                            <p>Engr. Wangoh • SWE Class</p>
                                            <span class="schedule-status status-upcoming">Upcoming</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- My Courses Card -->
                        <div class="card" style="margin-top: 2rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-book"></i> My Courses</h3>
                                <a href="#">View All Courses <i class="fas fa-arrow-right"></i></a>
                            </div>
                            <div class="card-body">
                                <div class="course-grid">
                                    <div class="course-card software">
                                        <div class="course-header">
                                            <div class="course-name">Programming</div>
                                            <div class="course-code">CC301</div>
                                        </div>
                                        <div class="course-instructor">Mr. Abanji</div>
                                        <div class="course-stats">
                                            <div class="course-stat">
                                                <div class="course-stat-value">85%</div>
                                                <div class="course-stat-label">Grade</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">94%</div>
                                                <div class="course-stat-label">Attendance</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">2</div>
                                                <div class="course-stat-label">Questions Pending</div>
                                            </div>
                                        </div>
                                        <div class="course-actions">
                                            <div class="course-btn primary">Enter Class</div>
                                            <div class="course-btn outline">Resources</div>
                                        </div>
                                    </div>
                                    
                                    <div class="course-card network">
                                        <div class="course-header">
                                            <div class="course-name">Networking</div>
                                            <div class="course-code">CC405</div>
                                        </div>
                                        <div class="course-instructor">Engr. Elias</div>
                                        <div class="course-stats">
                                            <div class="course-stat">
                                                <div class="course-stat-value">78%</div>
                                                <div class="course-stat-label">Grade</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">88%</div>
                                                <div class="course-stat-label">Attendance</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">1</div>
                                                <div class="course-stat-label">Questions Pending</div>
                                            </div>
                                        </div>
                                        <div class="course-actions">
                                            <div class="course-btn primary">Enter Class</div>
                                            <div class="course-btn outline">Resources</div>
                                        </div>
                                    </div>
                                    
                                    <div class="course-card database">
                                        <div class="course-header">
                                            <div class="course-name">Database Systems</div>
                                            <div class="course-code">CC302</div>
                                        </div>
                                        <div class="course-instructor">Engr. Palmer</div>
                                        <div class="course-stats">
                                            <div class="course-stat">
                                                <div class="course-stat-value">82%</div>
                                                <div class="course-stat-label">Grade</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">91%</div>
                                                <div class="course-stat-label">Attendance</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">3</div>
                                                <div class="course-stat-label">Questions Pending</div>
                                            </div>
                                        </div>
                                        <div class="course-actions">
                                            <div class="course-btn primary">Enter Class</div>
                                            <div class="course-btn outline">Resources</div>
                                        </div>
                                    </div>
                                    
                                    <div class="course-card web">
                                        <div class="course-header">
                                            <div class="course-name">Web Development</div>
                                            <div class="course-code">CC304</div>
                                        </div>
                                        <div class="course-instructor">Mr. Carlson</div>
                                        <div class="course-stats">
                                            <div class="course-stat">
                                                <div class="course-stat-value">90%</div>
                                                <div class="course-stat-label">Grade</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">96%</div>
                                                <div class="course-stat-label">Attendance</div>
                                            </div>
                                            <div class="course-stat">
                                                <div class="course-stat-value">0</div>
                                                <div class="course-stat-label">Questions Pending</div>
                                            </div>
                                        </div>
                                        <div class="course-actions">
                                            <!-- <div class="course-btn primary">Enter Class</div> -->
                                            <div class="course-btn outline">Resources</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Video Resources Card -->
                        <div class="card" style="margin-top: 2rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-video"></i> Recent Video Resources</h3>
                                <a href="#">View All Videos <i class="fas fa-arrow-right"></i></a>
                            </div>
                            <div class="card-body">
                                <div class="video-grid">
                                    <div class="video-card">
                                        <div class="video-thumbnail">
                                            <i class="fas fa-play video-play"></i>
                                        </div>
                                        <div class="video-content">
                                            <h4>Data Structures: Binary Trees</h4>
                                            <div class="video-meta">
                                                <span>45 min</span>
                                                <span>Engr. Wangoh</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="video-card">
                                        <div class="video-thumbnail">
                                            <i class="fas fa-play video-play"></i>
                                        </div>
                                        <div class="video-content">
                                            <h4>SQL Query Optimization</h4>
                                            <div class="video-meta">
                                                <span>32 min</span>
                                                <span>Engr. Palmer</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="video-card">
                                        <div class="video-thumbnail">
                                            <i class="fas fa-play video-play"></i>
                                        </div>
                                        <div class="video-content">
                                            <h4>React Hooks Deep Dive</h4>
                                            <div class="video-meta">
                                                <span>58 min</span>
                                                <span>Mr. Carlson</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div>
                        <!-- Upcoming Assignments Card -->
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-tasks"></i> Upcoming Assignments & Projects</h3>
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
                                                <span>Due: Nov 13, 2025</span>
                                                <span>Software Engineering</span>
                                            </div>
                                        </div>
                                        <div class="assignment-actions">
                                            <button class="assignment-action">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="assignment-action">
                                                <i class="fas fa-upload"></i>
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
                                                <span>Due: Nov 13, 2025</span>
                                                <span>Database Systems</span>
                                            </div>
                                        </div>
                                        <div class="assignment-actions">
                                            <button class="assignment-action">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="assignment-action">
                                                <i class="fas fa-upload"></i>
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
                                                <span>Due: Nov 13, 2025</span>
                                                <span>Network Security</span>
                                            </div>
                                        </div>
                                        <div class="assignment-actions">
                                            <button class="assignment-action">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="assignment-action">
                                                <i class="fas fa-upload"></i>
                                            </button>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- Live Sessions Card -->
                        <div class="card" style="margin-top: 2rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-broadcast-tower"></i> Live Sessions</h3>
                                <a href="#">View All</a>
                            </div>
                            <div class="card-body">
                                <div class="live-sessions">
                                    <div class="session-item session-live">
                                        <div class="session-icon">
                                            <i class="fas fa-video"></i>
                                        </div>
                                        <div class="session-content">
                                            <h4>Web Development: Project Presentation</h4>
                                            <p>Mr. Abanji</p>
                                            <div class="session-time">Live Now • 45 viewers</div>
                                        </div>
                                        <div class="session-badge">LIVE</div>
                                    </div>
                                    <div class="session-item">
                                        <div class="session-icon">
                                            <i class="fas fa-video"></i>
                                        </div>
                                        <div class="session-content">
                                            <h4>Database Systems: Normalization</h4>
                                            <p>Engr. Palmer</p>
                                            <div class="session-time">Tomorrow • 7:00 PM</div>
                                        </div>
                                    </div>
                                    <div class="session-item">
                                        <div class="session-icon">
                                            <i class="fas fa-video"></i>
                                        </div>
                                        <div class="session-content">
                                            <h4>Project Writing: Design Patterns</h4>
                                            <p>Pa. Kumji</p>
                                            <div class="session-time">Nov 13 • 10:00 PM</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Profile Overview Card -->
                        <div class="card" style="margin-top: 2rem;">
                            <div class="card-header">
                                <h3><i class="fas fa-user-circle"></i> Profile Overview</h3>
                                <a href="#">Edit Profile</a>
                            </div>
                            <div class="card-body">
                                <div class="profile-section">
                                    <div class="profile-header">
                                        <div class="profile-avatar">AJ</div>
                                        <div class="profile-info">
                                            <h2>Group 5</h2>
                                            <p>Software Engineering • Year 3</p>
                                            <p>Student ID: STU-2025-8472</p>
                                        </div>
                                    </div>
                                    <div class="profile-stats">
                                        <div class="profile-stat">
                                            <div class="profile-stat-value">8</div>
                                            <div class="profile-stat-label">Courses</div>
                                        </div>
                                        <div class="profile-stat">
                                            <div class="profile-stat-value">87%</div>
                                            <div class="profile-stat-label">Avg. Grade</div>
                                        </div>
                                        <div class="profile-stat">
                                            <div class="profile-stat-value">94%</div>
                                            <div class="profile-stat-label">Attendance</div>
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
            
            // Course card actions
            const courseCards = document.querySelectorAll('.course-card');
            
            courseCards.forEach(card => {
                const enterClassBtn = card.querySelector('.course-btn.primary');
                const resourcesBtn = card.querySelector('.course-btn.outline');
                
                enterClassBtn.addEventListener('click', function() {
                    const courseName = card.querySelector('.course-name').textContent; 
                    alert(`Entering virtual classroom for ${courseName}`);
                    // In a real app, you would navigate to the class page
                });
                
                resourcesBtn.addEventListener('click', function() {
                    const courseName = card.querySelector('.course-name').textContent;
                    alert(`Viewing resources for ${courseName}`);
                    // In a real app, you would navigate to the resources page
                });
            });
            
            // Assignment actions
            const assignmentActions = document.querySelectorAll('.assignment-action');
            
            assignmentActions.forEach(action => {
                action.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (icon.classList.contains('fa-edit')) {
                        alert('Opening assignment editor');
                    } else if (icon.classList.contains('fa-upload')) {
                        alert('Opening file upload dialog');
                    }
                });
            });
            
            // Live session join
            const liveSession = document.querySelector('.session-live');
            
            if (liveSession) {
                liveSession.addEventListener('click', function() {
                    alert('Joining live session: Web Development - React State Management');
                    // In a real app, you would connect to the live stream
                });
            }
            
            // Video play
            const videoCards = document.querySelectorAll('.video-card');
            
            videoCards.forEach(card => {
                card.addEventListener('click', function() {
                    const videoTitle = card.querySelector('h4').textContent;
                    alert(`Playing: ${videoTitle}`);
                    // In a real app, you would open the video player
                });
            });
            
            // Simulate loading data
            setTimeout(() => {
                console.log('Student dashboard data loaded');
            }, 1000);
        });
    </script>
</body>
</html>