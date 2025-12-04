<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-green: #2E6B3D;
            --green-light: #10b981;
            --green-dark: #1f5a3a;
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 80px;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --white: #ffffff;
            --blue: #3b82f6;
            --purple: #8b5cf6;
            --orange: #f97316;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 50%, #a5d6a7 100%);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-green) 0%, var(--green-dark) 100%);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-xl);
            z-index: 1000;
            overflow-y: auto;
            transition: width 0.3s ease;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .sidebar-logo-text,
        .sidebar.collapsed .teacher-details,
        .sidebar.collapsed .nav-title,
        .sidebar.collapsed .nav-content,
        .sidebar.collapsed .logout-btn span {
            display: none;
        }

        .sidebar.collapsed .sidebar-logo {
            justify-content: center;
        }

        .sidebar.collapsed .teacher-profile {
            justify-content: center;
            padding: 1rem 0.5rem;
        }

        .sidebar.collapsed .nav-item {
            justify-content: center;
            padding: 1rem;
        }

        .sidebar.collapsed .logout-btn {
            justify-content: center;
            padding: 1rem;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .sidebar-toggle {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: var(--white);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .sidebar.collapsed .sidebar-toggle {
            right: 50%;
            transform: translateX(50%);
        }

        .sidebar.collapsed .sidebar-header {
            padding: 2rem 0.5rem;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .sidebar-logo img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid var(--white);
        }

        .sidebar-logo-text h2 {
            color: var(--white);
            font-size: 1.1rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .sidebar-logo-text p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .teacher-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .teacher-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-light), var(--white));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--primary-green);
            font-weight: 700;
        }

        .teacher-details h3 {
            color: var(--white);
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 0.15rem;
        }

        .teacher-details p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.5rem 1rem;
        }

        .nav-title {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            padding: 0 0.75rem;
            margin-bottom: 1rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.95rem 1rem;
            margin-bottom: 0.5rem;
            border-radius: 12px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--white);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.15);
            color: var(--white);
            transform: translateX(5px);
        }

        .nav-item:hover::before {
            transform: scaleY(1);
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
        }

        .nav-item.active::before {
            transform: scaleY(1);
        }

        .nav-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .nav-item:hover .nav-icon {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.1);
        }

        .nav-content h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.15rem;
        }

        .nav-content p {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            width: 100%;
            padding: 0.95rem;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        body.sidebar-collapsed .main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        .top-bar {
            background: var(--white);
            padding: 1.25rem 2rem;
            box-shadow: var(--shadow-sm);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-title h1 {
            font-size: 1.75rem;
            color: var(--gray-800);
            font-weight: 800;
        }

        .page-title p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .container {
            padding: 2rem;
            max-width: 1600px;
            margin: 0 auto;
        }

        /* Filters Section */
        .filters-wrapper {
            background: var(--white);
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
        }

        .filters-row {
            display: grid;
            grid-template-columns: 2fr 1.2fr 1fr 1fr 1.2fr;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .filter-item {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .filter-item label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-700);
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .filter-item label i {
            color: var(--green-light);
            font-size: 0.8rem;
        }

        .filter-input,
        .filter-select {
            padding: 0.7rem 0.9rem;
            border: 2px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--gray-700);
            background: var(--white);
            transition: all 0.3s ease;
            font-family: inherit;
            font-weight: 500;
        }

        .filter-input:focus,
        .filter-select:focus {
            outline: none;
            border-color: var(--green-light);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        /* Date Input Modern Styling */
        input[type="date"] {
            padding: 0.7rem 0.9rem;
            border: 2px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--gray-700);
            background: var(--white);
            font-family: inherit;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            border-radius: 4px;
            margin-left: 4px;
            opacity: 0.6;
            padding: 4px;
        }

        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
            background-color: var(--gray-100);
        }

        input[type="date"]:focus {
            outline: none;
            border-color: var(--green-light);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .actions-row {
            display: flex;
            gap: 0.75rem;
        }

        .btn {
            padding: 0.7rem 1.25rem;
            border-radius: 8px;
            border: none;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-apply {
            background: var(--primary-green);
            color: var(--white);
            flex: 1;
        }

        .btn-apply:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-reset {
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .btn-reset:hover {
            background: var(--gray-200);
        }

        .btn-print {
            background: var(--gray-800);
            color: var(--white);
        }

        .btn-print:hover {
            background: var(--gray-700);
        }

        /* Tabs */
        .tabs-container {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .tab-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            border: 2px solid var(--gray-200);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .tab-card:hover {
            border-color: var(--green-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .tab-card.active {
            background: linear-gradient(135deg, var(--primary-green), var(--green-light));
            border-color: var(--primary-green);
            color: var(--white);
        }

        .tab-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: var(--gray-100);
            color: var(--primary-green);
        }

        .tab-card.active .tab-icon {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
        }

        .tab-content h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .tab-content p {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* Logs Container */
        .logs-container {
            display: none;
        }

        .logs-container.active {
            display: block;
        }

        .logs-header {
            background: var(--white);
            padding: 1.25rem 1.5rem;
            border-radius: 12px 12px 0 0;
            border: 2px solid var(--gray-200);
            border-bottom: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logs-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logs-title h2 {
            font-size: 1.2rem;
            color: var(--gray-800);
            font-weight: 700;
        }

        .logs-count {
            background: var(--green-light);
            color: var(--white);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
        }

        /* Table */
        .table-wrapper {
            background: var(--white);
            border-radius: 0 0 12px 12px;
            border: 2px solid var(--gray-200);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--primary-green);
            color: var(--white);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid var(--gray-200);
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: var(--gray-50);
        }

        td {
            padding: 1rem;
            font-size: 0.9rem;
            color: var(--gray-700);
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .student-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gray-200);
        }

        .student-photo-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            border: 2px solid var(--gray-200);
        }

        .student-details {
            flex: 1;
        }

        .student-name {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.15rem;
        }

        .student-rfid {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        .badge {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-elementary {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
        }

        .badge-jhs {
            background: linear-gradient(135deg, #e9d5ff, #d8b4fe);
            color: #6b21a8;
        }

        .badge-shs {
            background: linear-gradient(135deg, #fed7aa, #fdba74);
            color: #9a3412;
        }

        .time-cell {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .time-icon {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--green-light), var(--green-dark));
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .time-details .time-text {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.15rem;
        }

        .time-details .date-text {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            background: var(--white);
            border-radius: 12px;
            display: none;
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--gray-300);
            margin-bottom: 1rem;
        }

        .empty-text {
            font-size: 1.1rem;
            color: var(--gray-600);
            font-weight: 600;
        }

        /* Print Styles */
        @media print {
            .sidebar,
            .top-bar,
            .filters-wrapper,
            .tabs-container,
            .btn-print,
            .btn-reset,
            .btn-apply {
                display: none !important;
            }

            .main-content {
                margin-left: 0;
            }

            .logs-container {
                display: block !important;
            }

            thead {
                background: var(--primary-green) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .filters-row {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .filters-row {
                grid-template-columns: 1fr;
            }

            .tabs-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button class="sidebar-toggle" onclick="toggleSidebar()" title="Minimize Sidebar">
                <i class="fas fa-chevron-left" id="sidebarToggleIcon"></i>
            </button>
            <div class="sidebar-logo">
                <img src="<?= base_url('assets/images/HOLYFAM.jpg'); ?>" alt="Logo">
                <div class="sidebar-logo-text">
                    <h2>Holy Family Academy</h2>
                    <p>Teacher Portal</p>
                </div>
            </div>

            <div class="teacher-profile">
                <div class="teacher-avatar">
                    <?= strtoupper(substr($teacher->first_name, 0, 1)); ?>
                </div>
                <div class="teacher-details">
                    <h3><?= $teacher->first_name . ' ' . $teacher->last_name; ?></h3>
                    <p>Teacher Account</p>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-title">Navigation</div>
            
            <a href="<?= site_url('TeacherAccess'); ?>" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-th-large"></i>
                </div>
                <div class="nav-content">
                    <h4>Dashboard</h4>
                    <p>Overview & Stats</p>
                </div>
            </a>

            <a href="<?= site_url('TeacherAccess/student_information'); ?>" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="nav-content">
                    <h4>Students</h4>
                    <p>View student records</p>
                </div>
            </a>

            <a href="<?= site_url('TeacherAccess/activity_logs'); ?>" class="nav-item active">
                <div class="nav-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="nav-content">
                    <h4>Activity Logs</h4>
                    <p>Entry & exit records</p>
                </div>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= site_url('TeacherAccess/logout'); ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1><i class="fas fa-history"></i> Activity Logs</h1>
                <p>View student entry and exit records</p>
            </div>
        </div>

        <div class="container">
            <!-- Filters -->
            <div class="filters-wrapper">
                <div class="filters-row">
                    <div class="filter-item">
                        <label><i class="fas fa-search"></i> Search by Name</label>
                        <input type="text" id="searchName" class="filter-input" placeholder="Enter student name...">
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-layer-group"></i> Grade Level</label>
                        <select id="filterGradeLevel" class="filter-select" onchange="updateGradeOptions(); updateSectionOptions();">
                            <option value="">All Levels</option>
                            <option value="Elementary">Elementary</option>
                            <option value="Junior High School">Junior High School</option>
                            <option value="Senior High School">Senior High School</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-book"></i> Grade</label>
                        <select id="filterGrade" class="filter-select">
                            <option value="">All Grades</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-users"></i> Section</label>
                        <select id="filterSection" class="filter-select">
                            <option value="">All Sections</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-calendar"></i> Date</label>
                        <input type="date" id="filterDate" class="filter-input">
                    </div>
                </div>
                <div class="actions-row">
                    <button class="btn btn-apply" onclick="applyFilters()">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                    <button class="btn btn-reset" onclick="resetFilters()">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                    <button class="btn btn-print" onclick="printActivityLogs()">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs-container">
                <div class="tab-card active" onclick="switchTab('all')">
                    <div class="tab-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="tab-content">
                        <h3>All Logs</h3>
                        <p>Entry and exit records</p>
                    </div>
                </div>
                <div class="tab-card" onclick="switchTab('entry')">
                    <div class="tab-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="tab-content">
                        <h3>Entry Logs</h3>
                        <p>Student entry records</p>
                    </div>
                </div>
                <div class="tab-card" onclick="switchTab('exit')">
                    <div class="tab-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="tab-content">
                        <h3>Exit Logs</h3>
                        <p>Student exit records</p>
                    </div>
                </div>
            </div>

            <!-- All Logs -->
            <div class="logs-container active" id="all-logs">
                <div class="logs-header">
                    <div class="logs-title">
                        <h2><i class="fas fa-list"></i> All Student Records</h2>
                        <span class="logs-count" id="allCount"><?= count($all_logs ?? []); ?> records</span>
                    </div>
                </div>
                <?php if (!empty($all_logs)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Grade Level</th>
                                <th>Grade & Section</th>
                                <th>Log Type</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_logs as $log): ?>
                            <tr class="log-row" 
                                data-name="<?= strtolower($log->first_name . ' ' . $log->last_name); ?>"
                                data-grade-level="<?= $log->grade_level; ?>"
                                data-grade="<?= $log->grade; ?>"
                                data-section="<?= strtolower($log->section); ?>"
                                data-date="<?= date('Y-m-d', strtotime($log->log_time)); ?>"
                                data-type="<?= $log->log_type; ?>">
                                <td>
                                    <div class="student-cell">
                                        <?php if (!empty($log->student_image)): ?>
                                            <img src="<?= base_url('uploads/students/' . $log->student_image); ?>" alt="Student" class="student-photo">
                                        <?php else: ?>
                                            <div class="student-photo-placeholder">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="student-details">
                                            <div class="student-name"><?= $log->first_name . ' ' . $log->last_name; ?></div>
                                            <div class="student-rfid">RFID: <?= $log->rfid_code; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><strong><?= $log->student_ids; ?></strong></td>
                                <td>
                                    <span class="badge <?php 
                                        if ($log->grade_level == 'Elementary') echo 'badge-elementary';
                                        elseif ($log->grade_level == 'Junior High School') echo 'badge-jhs';
                                        else echo 'badge-shs';
                                    ?>">
                                        <?= $log->grade_level; ?>
                                    </span>
                                </td>
                                <td><?= $log->grade . ' - ' . $log->section; ?></td>
                                <td>
                                    <?php if ($log->log_type === 'entry'): ?>
                                        <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.75rem; background: #D1FAE5; color: #065F46; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                            <i class="fas fa-sign-in-alt"></i> Entry
                                        </span>
                                    <?php else: ?>
                                        <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.75rem; background: #FEE2E2; color: #991B1B; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                            <i class="fas fa-sign-out-alt"></i> Exit
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="time-cell">
                                        <div class="time-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="time-details">
                                            <div class="time-text"><?= date('h:i A', strtotime($log->log_time)); ?></div>
                                            <div class="date-text"><?= date('M d, Y', strtotime($log->log_time)); ?></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                <div class="empty-state" id="allEmpty">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <div class="empty-text">No logs found</div>
                </div>
            </div>

            <!-- Entry Logs -->
            <div class="logs-container" id="entry-logs">
                <div class="logs-header">
                    <div class="logs-title">
                        <h2><i class="fas fa-sign-in-alt"></i> Student Entry Records</h2>
                        <span class="logs-count" id="entryCount"><?= count($entry_logs); ?> entries</span>
                    </div>
                </div>
                <?php if (!empty($entry_logs)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Grade Level</th>
                                <th>Grade & Section</th>
                                <th>Time In</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entry_logs as $log): ?>
                            <tr class="log-row" 
                                data-name="<?= strtolower($log->first_name . ' ' . $log->last_name); ?>"
                                data-grade-level="<?= $log->grade_level; ?>"
                                data-grade="<?= $log->grade; ?>"
                                data-section="<?= strtolower($log->section); ?>"
                                data-date="<?= date('Y-m-d', strtotime($log->topup_time)); ?>"
                                data-type="entry">
                                <td>
                                    <div class="student-cell">
                                        <?php if (!empty($log->student_image)): ?>
                                            <img src="<?= base_url('uploads/students/' . $log->student_image); ?>" alt="Student" class="student-photo">
                                        <?php else: ?>
                                            <div class="student-photo-placeholder">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="student-details">
                                            <div class="student-name"><?= $log->first_name . ' ' . $log->last_name; ?></div>
                                            <div class="student-rfid">RFID: <?= $log->rfid_code; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><strong><?= $log->student_ids; ?></strong></td>
                                <td>
                                    <span class="badge <?php 
                                        if ($log->grade_level == 'Elementary') echo 'badge-elementary';
                                        elseif ($log->grade_level == 'Junior High School') echo 'badge-jhs';
                                        else echo 'badge-shs';
                                    ?>">
                                        <?= $log->grade_level; ?>
                                    </span>
                                </td>
                                <td><?= $log->grade . ' - ' . $log->section; ?></td>
                                <td>
                                    <div class="time-cell">
                                        <div class="time-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="time-details">
                                            <div class="time-text"><?= date('h:i A', strtotime($log->topup_time)); ?></div>
                                            <div class="date-text"><?= date('M d, Y', strtotime($log->topup_time)); ?></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                <div class="empty-state" id="entryEmpty">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <div class="empty-text">No entry logs found</div>
                </div>
            </div>

            <!-- Exit Logs -->
            <div class="logs-container" id="exit-logs">
                <div class="logs-header">
                    <div class="logs-title">
                        <h2><i class="fas fa-sign-out-alt"></i> Student Exit Records</h2>
                        <span class="logs-count" id="exitCount"><?= count($exit_logs); ?> exits</span>
                    </div>
                </div>
                <?php if (!empty($exit_logs)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Grade Level</th>
                                <th>Grade & Section</th>
                                <th>Time Out</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($exit_logs as $log): ?>
                            <tr class="log-row" 
                                data-name="<?= strtolower($log->first_name . ' ' . $log->last_name); ?>"
                                data-grade-level="<?= $log->grade_level; ?>"
                                data-grade="<?= $log->grade; ?>"
                                data-section="<?= strtolower($log->section); ?>"
                                data-date="<?= date('Y-m-d', strtotime($log->exit_time)); ?>"
                                data-type="exit">
                                <td>
                                    <div class="student-cell">
                                        <?php if (!empty($log->student_image)): ?>
                                            <img src="<?= base_url('uploads/students/' . $log->student_image); ?>" alt="Student" class="student-photo">
                                        <?php else: ?>
                                            <div class="student-photo-placeholder">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="student-details">
                                            <div class="student-name"><?= $log->first_name . ' ' . $log->last_name; ?></div>
                                            <div class="student-rfid">RFID: <?= $log->rfid_code; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><strong><?= $log->student_ids; ?></strong></td>
                                <td>
                                    <span class="badge <?php 
                                        if ($log->grade_level == 'Elementary') echo 'badge-elementary';
                                        elseif ($log->grade_level == 'Junior High School') echo 'badge-jhs';
                                        else echo 'badge-shs';
                                    ?>">
                                        <?= $log->grade_level; ?>
                                    </span>
                                </td>
                                <td><?= $log->grade . ' - ' . $log->section; ?></td>
                                <td>
                                    <div class="time-cell">
                                        <div class="time-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="time-details">
                                            <div class="time-text"><?= date('h:i A', strtotime($log->exit_time)); ?></div>
                                            <div class="date-text"><?= date('M d, Y', strtotime($log->exit_time)); ?></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                <div class="empty-state" id="exitEmpty">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <div class="empty-text">No exit logs found</div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Sidebar Toggle Function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const toggleIcon = document.getElementById('sidebarToggleIcon');
            const body = document.body;
            
            sidebar.classList.toggle('collapsed');
            body.classList.toggle('sidebar-collapsed');
            
            if (sidebar.classList.contains('collapsed')) {
                toggleIcon.classList.remove('fa-chevron-left');
                toggleIcon.classList.add('fa-chevron-right');
                toggleIcon.parentElement.title = 'Expand Sidebar';
            } else {
                toggleIcon.classList.remove('fa-chevron-right');
                toggleIcon.classList.add('fa-chevron-left');
                toggleIcon.parentElement.title = 'Minimize Sidebar';
            }
        }

        // Grades and Sections by Level from Database
        const gradesByLevel = <?= json_encode($grades_by_level); ?>;
        const sectionsByLevel = <?= json_encode($sections_by_level); ?>;

        // Populate Grade dropdown based on selected Grade Level
        function updateGradeOptions() {
            const gradeLevel = document.getElementById('filterGradeLevel').value;
            const gradeSelect = document.getElementById('filterGrade');
            
            gradeSelect.innerHTML = '<option value="">All Grades</option>';
            
            if (!gradeLevel) return;
            
            const grades = gradesByLevel[gradeLevel] || [];
            grades.forEach(function(grade) {
                const option = document.createElement('option');
                option.value = grade;
                option.textContent = grade;
                gradeSelect.appendChild(option);
            });
        }

        // Populate Section dropdown based on selected Grade Level
        function updateSectionOptions() {
            const gradeLevel = document.getElementById('filterGradeLevel').value;
            const sectionSelect = document.getElementById('filterSection');
            
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
            
            if (!gradeLevel) return;
            
            const sections = sectionsByLevel[gradeLevel] || [];
            sections.forEach(function(section) {
                const option = document.createElement('option');
                option.value = section.toLowerCase();
                option.textContent = section;
                sectionSelect.appendChild(option);
            });
        }

        function switchTab(type) {
            document.querySelectorAll('.tab-card').forEach(card => {
                card.classList.remove('active');
            });
            event.target.closest('.tab-card').classList.add('active');
            
            document.querySelectorAll('.logs-container').forEach(container => {
                container.classList.remove('active');
            });
            document.getElementById(type + '-logs').classList.add('active');
            
            applyFilters();
        }

        function applyFilters() {
            const searchName = document.getElementById('searchName').value.toLowerCase().trim();
            const gradeLevel = document.getElementById('filterGradeLevel').value;
            const grade = document.getElementById('filterGrade').value;
            const section = document.getElementById('filterSection').value;
            const date = document.getElementById('filterDate').value;

            // Get active tab
            const activeTab = document.querySelector('.tab-card.active');
            const activeType = activeTab ? (activeTab.textContent.includes('All') ? 'all' : (activeTab.textContent.includes('Entry') ? 'entry' : 'exit')) : 'all';
            
            // Get active container
            const activeContainer = document.getElementById(activeType + '-logs');
            if (!activeContainer) return;
            
            // Only filter rows in the active container
            const allRows = activeContainer.querySelectorAll('.log-row');
            
            allRows.forEach(row => {
                const rowName = row.dataset.name;
                const rowGradeLevel = row.dataset.gradeLevel;
                const rowGrade = row.dataset.grade;
                const rowSection = row.dataset.section;
                const rowDate = row.dataset.date;
                
                const matchesSearch = !searchName || rowName.includes(searchName);
                const matchesGradeLevel = !gradeLevel || rowGradeLevel === gradeLevel;
                const matchesGrade = !grade || rowGrade === grade;
                const matchesSection = !section || rowSection === section;
                const matchesDate = !date || rowDate === date;

                if (matchesSearch && matchesGradeLevel && matchesGrade && matchesSection && matchesDate) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            updateEmptyStates();
        }

        function resetFilters() {
            document.getElementById('searchName').value = '';
            document.getElementById('filterGradeLevel').value = '';
            document.getElementById('filterGrade').value = '';
            document.getElementById('filterSection').value = '';
            document.getElementById('filterDate').value = '';
            
            updateGradeOptions();
            updateSectionOptions();
            applyFilters();
        }

        function updateEmptyStates() {
            // Entry logs
            const entryContainer = document.getElementById('entry-logs');
            if (entryContainer) {
                const entryRows = entryContainer.querySelectorAll('.log-row:not([style*="display: none"])');
                const entryEmpty = document.getElementById('entryEmpty');
                const entryTable = entryContainer.querySelector('.table-wrapper');
                const entryCount = document.getElementById('entryCount');
                
                // Update count
                const entryNum = entryRows.length;
                if (entryCount) entryCount.textContent = entryNum + (entryNum === 1 ? ' entry' : ' entries');
                
                if (entryRows.length === 0) {
                    if (entryTable) entryTable.style.display = 'none';
                    if (entryEmpty) entryEmpty.style.display = 'block';
                } else {
                    if (entryTable) entryTable.style.display = 'block';
                    if (entryEmpty) entryEmpty.style.display = 'none';
                }
            }

            // Exit logs
            const exitContainer = document.getElementById('exit-logs');
            if (exitContainer) {
                const exitRows = exitContainer.querySelectorAll('.log-row:not([style*="display: none"])');
                const exitEmpty = document.getElementById('exitEmpty');
                const exitTable = exitContainer.querySelector('.table-wrapper');
                const exitCount = document.getElementById('exitCount');
                
                // Update count
                const exitNum = exitRows.length;
                if (exitCount) exitCount.textContent = exitNum + (exitNum === 1 ? ' exit' : ' exits');
                
                if (exitRows.length === 0) {
                    if (exitTable) exitTable.style.display = 'none';
                    if (exitEmpty) exitEmpty.style.display = 'block';
                } else {
                    if (exitTable) exitTable.style.display = 'block';
                    if (exitEmpty) exitEmpty.style.display = 'none';
                }
            }

            // All logs
            const allContainer = document.getElementById('all-logs');
            if (allContainer) {
                const allRows = allContainer.querySelectorAll('.log-row:not([style*="display: none"])');
                const allEmpty = document.getElementById('allEmpty');
                const allTable = allContainer.querySelector('.table-wrapper');
                const allCount = document.getElementById('allCount');
                
                // Update count
                const allNum = allRows.length;
                if (allCount) allCount.textContent = allNum + (allNum === 1 ? ' record' : ' records');
                
                if (allRows.length === 0) {
                    if (allTable) allTable.style.display = 'none';
                    if (allEmpty) allEmpty.style.display = 'block';
                } else {
                    if (allTable) allTable.style.display = 'block';
                    if (allEmpty) allEmpty.style.display = 'none';
                }
            }
        }

        // Initial check
        updateEmptyStates();

        // Print Function
        function printActivityLogs() {
            // Get active tab
            const activeTab = document.querySelector('.tab-card.active');
            let logType = 'All';
            let containerId = 'all-logs';
            
            if (activeTab) {
                if (activeTab.textContent.includes('All')) {
                    logType = 'All';
                    containerId = 'all-logs';
                } else if (activeTab.textContent.includes('Entry')) {
                    logType = 'Entry';
                    containerId = 'entry-logs';
                } else {
                    logType = 'Exit';
                    containerId = 'exit-logs';
                }
            }
            
            // Get visible rows from active container
            const activeContainer = document.getElementById(containerId);
            if (!activeContainer) {
                alert('Container not found!');
                return;
            }
            
            const visibleRows = activeContainer.querySelectorAll('.log-row:not([style*="display: none"])');
            
            if (visibleRows.length === 0) {
                alert('No logs to print!');
                return;
            }

            // Get filter values
            const searchName = document.getElementById('searchName').value || 'All';
            const gradeLevel = document.getElementById('filterGradeLevel');
            const gradeLevelText = gradeLevel.options[gradeLevel.selectedIndex].text;
            const grade = document.getElementById('filterGrade');
            const gradeText = grade.options[grade.selectedIndex].text;
            const section = document.getElementById('filterSection');
            const sectionText = section.options[section.selectedIndex].text;
            const date = document.getElementById('filterDate').value || 'All Dates';

            // Count logs
            const totalLogs = visibleRows.length;
            
            // Generate table rows
            let tableRows = '';
            const isAllLogs = logType === 'All';
            
            visibleRows.forEach((row, index) => {
                // Get student name from dataset or first cell
                const studentName = row.dataset.name || row.querySelector('td:first-child .student-name')?.textContent.trim() || '';
                const studentId = row.querySelector('td:nth-child(2)').textContent.trim();
                let gradeLevelCell, gradeSection, logTypeCell, time;
                
                if (isAllLogs) {
                    // All logs structure: Student | Student ID | Grade Level | Grade & Section | Log Type | Time
                    gradeLevelCell = row.querySelector('td:nth-child(3)').textContent.trim();
                    gradeSection = row.querySelector('td:nth-child(4)').textContent.trim();
                    logTypeCell = row.querySelector('td:nth-child(5)').textContent.trim();
                    time = row.querySelector('td:nth-child(6)').textContent.trim();
                } else {
                    // Entry/Exit logs structure: Student | Student ID | Grade Level | Grade & Section | Time
                    gradeLevelCell = row.querySelector('td:nth-child(3)').textContent.trim();
                    gradeSection = row.querySelector('td:nth-child(4)').textContent.trim();
                    time = row.querySelector('td:nth-child(5)').textContent.trim();
                }
                
                // Capitalize first letter of student name
                const formattedName = studentName.split(' ').map(word => 
                    word.charAt(0).toUpperCase() + word.slice(1)
                ).join(' ');
                
                if (isAllLogs) {
                    tableRows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${formattedName}</td>
                            <td>${studentId}</td>
                            <td>${gradeLevelCell}</td>
                            <td>${gradeSection}</td>
                            <td>${logTypeCell}</td>
                            <td>${time}</td>
                        </tr>
                    `;
                } else {
                    tableRows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${formattedName}</td>
                            <td>${studentId}</td>
                            <td>${gradeLevelCell}</td>
                            <td>${gradeSection}</td>
                            <td>${time}</td>
                        </tr>
                    `;
                }
            });

            // Generate print date
            const now = new Date();
            const printDate = now.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            // Create print content
            const printContent = `
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Activity Logs Report - ${logType}</title>
    <style>
        @page {
            margin: 1.5cm 1cm;
            size: A4 portrait;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 9pt;
            line-height: 1.3;
            color: #333;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
        
        .print-header {
            text-align: center;
            padding: 15px;
            background: linear-gradient(135deg, #2E6B3D 0%, #1a4d2e 100%);
            color: white;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        
        .print-logo {
            width: 90px;
            height: 90px;
            margin: 0 auto 10px;
            background: white;
            padding: 6px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255,255,255,0.3);
            display: block;
        }
        
        .print-header h1 {
            font-size: 18pt;
            color: white;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .print-header h2 {
            font-size: 12pt;
            color: rgba(255,255,255,0.95);
            margin-bottom: 3px;
        }
        
        .print-header p {
            font-size: 9pt;
            color: rgba(255,255,255,0.85);
        }
        
        .report-title {
            background: linear-gradient(135deg, #2E6B3D 0%, #1f5a3a 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .report-title h2 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        
        .report-title p {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .filters-info {
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .filters-info h3 {
            color: #2E6B3D;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        
        .filter-item {
            font-size: 11px;
            padding: 8px 12px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 5px;
        }
        
        .filter-item strong {
            color: #2E6B3D;
            font-weight: 600;
        }
        
        .stats-summary {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-box {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-box h4 {
            font-size: 12px;
            margin-bottom: 8px;
            opacity: 0.9;
        }
        
        .stat-box .value {
            font-size: 32px;
            font-weight: bold;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        thead {
            background: linear-gradient(135deg, #2E6B3D 0%, #1f5a3a 100%);
            color: white;
        }
        
        th {
            padding: 12px 10px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }
        
        tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        
        tbody tr:hover {
            background: #e8f5e9;
        }
        
        td {
            padding: 10px;
            font-size: 11px;
            color: #374151;
        }
        
        td:first-child {
            font-weight: 600;
            color: #2E6B3D;
        }
        
        .print-footer {
            margin-top: 20px;
            padding: 12px 15px;
            background: #f9fafb;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            font-size: 7.5pt;
            color: #6b7280;
            border-radius: 6px;
        }
        
        .print-footer p {
            margin: 3px 0;
        }
        
        .print-footer strong {
            color: #374151;
        }
        
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .print-header { page-break-after: avoid; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
            thead { display: table-header-group; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="print-header">
        <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="print-logo">
        <h1>Holy Family Academy</h1>
        <h2>Activity Logs Report</h2>
        <p>Comprehensive Entry and Exit Tracking System</p>
    </div>
    
    <!-- Report Title -->
    <div class="report-title">
        <h2>📋 ${logType.toUpperCase()} LOGS REPORT</h2>
        <p>Generated on ${printDate}</p>
    </div>
    
    <!-- Filters Applied -->
    <div class="filters-info">
        <h3>🔍 Applied Filters:</h3>
        <div class="filters-grid">
            <div class="filter-item"><strong>Name:</strong> ${searchName}</div>
            <div class="filter-item"><strong>Grade Level:</strong> ${gradeLevelText}</div>
            <div class="filter-item"><strong>Grade:</strong> ${gradeText}</div>
            <div class="filter-item"><strong>Section:</strong> ${sectionText}</div>
            <div class="filter-item"><strong>Date:</strong> ${date}</div>
            <div class="filter-item"><strong>Log Type:</strong> ${logType} Logs</div>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="stats-summary">
        <div class="stat-box">
            <h4>📊 TOTAL ${logType.toUpperCase()} LOGS</h4>
            <div class="value">${totalLogs}</div>
        </div>
    </div>
    
    <!-- Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: ${isAllLogs ? '20%' : '30%'};">Student Name</th>
                <th style="width: ${isAllLogs ? '12%' : '15%'};">Student ID</th>
                <th style="width: ${isAllLogs ? '15%' : '25%'};">Grade Level</th>
                <th style="width: ${isAllLogs ? '15%' : '25%'};">Grade & Section</th>
                ${isAllLogs ? '<th style="width: 8%;">Log Type</th>' : ''}
                <th style="width: ${isAllLogs ? '15%' : '25%'};">Time ${logType === 'Entry' ? 'In' : (logType === 'Exit' ? 'Out' : '')}</th>
            </tr>
        </thead>
        <tbody>
            ${tableRows}
        </tbody>
    </table>
    
    <!-- Footer -->
    <div class="print-footer">
        <p><strong>Generated on:</strong> ${printDate}</p>
        <p><strong>Holy Family Academy</strong> | RFID Entrance Monitoring System with SMS Notification and Data Visualization Using a Time Log Validation Algorithm</p>
        <p style="font-size: 7pt; color: #999; margin-top: 5px;">
            This is a computer-generated report. All information is based on RFID scan data.
        </p>
    </div>
</body>
</html>
            `;

            // Open print window
            const printWindow = window.open('', '_blank', 'width=800,height=600');
            printWindow.document.write(printContent);
            printWindow.document.close();
            
            // Wait for content to load then print
            printWindow.onload = function() {
                printWindow.print();
            };
        }
    </script>
</body>
</html>
