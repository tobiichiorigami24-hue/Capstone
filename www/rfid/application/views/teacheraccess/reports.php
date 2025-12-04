<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Teacher Portal</title>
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
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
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
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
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
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Page Header */
        .page-header {
            background: var(--white);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
            border: 2px solid var(--gray-200);
        }

        .page-header h2 {
            font-size: 1.5rem;
            color: var(--gray-800);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--gray-600);
            font-size: 0.95rem;
        }

        /* Statistics Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            padding: 1.75rem;
            border-radius: 16px;
            border: 2px solid var(--gray-200);
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--green-light);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-title {
            font-size: 0.85rem;
            color: var(--gray-600);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: var(--white);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, var(--primary-green), var(--green-light));
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, var(--blue), #2563eb);
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, var(--purple), #7c3aed);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, var(--orange), #ea580c);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--gray-800);
            margin-bottom: 0.25rem;
        }

        /* Two Column Layout */
        .two-column-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .section-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            border: 2px solid var(--gray-200);
            box-shadow: var(--shadow-md);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .section-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-green), var(--green-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
        }

        .section-title h3 {
            font-size: 1.25rem;
            color: var(--gray-800);
            font-weight: 700;
        }

        .section-title p {
            font-size: 0.85rem;
            color: var(--gray-600);
        }

        /* Stat List */
        .stat-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            background: var(--gray-50);
            border-radius: 12px;
            border: 2px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            background: var(--gray-100);
            border-color: var(--green-light);
        }

        .stat-item-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .stat-item-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: var(--white);
        }

        .stat-item-icon.blue {
            background: linear-gradient(135deg, var(--blue), #2563eb);
        }

        .stat-item-icon.purple {
            background: linear-gradient(135deg, var(--purple), #7c3aed);
        }

        .stat-item-icon.orange {
            background: linear-gradient(135deg, var(--orange), #ea580c);
        }

        .stat-item-label {
            font-size: 0.95rem;
            color: var(--gray-700);
            font-weight: 600;
        }

        .stat-item-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--gray-800);
        }

        /* Quick Summary */
        .quick-summary {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            border: 2px solid var(--gray-200);
            box-shadow: var(--shadow-md);
        }

        .quick-summary h3 {
            font-size: 1.25rem;
            color: var(--gray-800);
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
        }

        .summary-item {
            padding: 1.25rem;
            background: var(--gray-50);
            border-radius: 12px;
            border: 2px solid var(--gray-200);
            text-align: center;
            transition: all 0.3s ease;
        }

        .summary-item:hover {
            background: var(--gray-100);
            transform: scale(1.05);
        }

        .summary-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
        }

        .summary-icon.green {
            background: linear-gradient(135deg, var(--primary-green), var(--green-light));
        }

        .summary-icon.red {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .summary-icon.blue {
            background: linear-gradient(135deg, var(--blue), #2563eb);
        }

        .summary-label {
            font-size: 0.85rem;
            color: var(--gray-600);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .summary-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--gray-800);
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

            .two-column-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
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

            <a href="<?= site_url('TeacherAccess/activity_logs'); ?>" class="nav-item">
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
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1><i class="fas fa-chart-bar"></i> Attendance Reports</h1>
                <p>View comprehensive attendance reports and statistics</p>
            </div>
        </div>

        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h2>
                    <i class="fas fa-chart-line"></i>
                    Attendance Reports & Statistics
                </h2>
                <p>Real-time attendance statistics for <?= date('F d, Y'); ?></p>
            </div>

            <!-- Statistics Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">Total Students</div>
                        <div class="stat-icon green">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?= $total_students; ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">Elementary</div>
                        <div class="stat-icon blue">
                            <i class="fas fa-child"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?= $elementary_count; ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">Junior High</div>
                        <div class="stat-icon purple">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?= $jhs_count; ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">Senior High</div>
                        <div class="stat-icon orange">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?= $shs_count; ?></div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="two-column-grid">
                <!-- Today's Attendance -->
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="section-title">
                            <h3>Today's Attendance</h3>
                            <p>Real-time attendance statistics for <?= date('F d, Y'); ?></p>
                        </div>
                    </div>
                    <div class="stat-list">
                        <div class="stat-item">
                            <div class="stat-item-left">
                                <div class="stat-item-icon blue">
                                    <i class="fas fa-sign-in-alt"></i>
                                </div>
                                <span class="stat-item-label">Students Entered</span>
                            </div>
                            <span class="stat-item-value"><?= $today_entries; ?></span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-left">
                                <div class="stat-item-icon purple">
                                    <i class="fas fa-sign-out-alt"></i>
                                </div>
                                <span class="stat-item-label">Students Exited</span>
                            </div>
                            <span class="stat-item-value"><?= $today_exits; ?></span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-left">
                                <div class="stat-item-icon orange">
                                    <i class="fas fa-school"></i>
                                </div>
                                <span class="stat-item-label">Currently On Campus</span>
                            </div>
                            <span class="stat-item-value"><?= $currently_on_campus; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Grade Level Breakdown -->
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="section-title">
                            <h3>Grade Level Breakdown</h3>
                            <p>Student distribution by grade level</p>
                        </div>
                    </div>
                    <div class="stat-list">
                        <div class="stat-item">
                            <div class="stat-item-left">
                                <div class="stat-item-icon blue">
                                    <i class="fas fa-child"></i>
                                </div>
                                <span class="stat-item-label">Elementary</span>
                            </div>
                            <span class="stat-item-value"><?= $elementary_count; ?></span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-left">
                                <div class="stat-item-icon purple">
                                    <i class="fas fa-book"></i>
                                </div>
                                <span class="stat-item-label">Junior High School</span>
                            </div>
                            <span class="stat-item-value"><?= $jhs_count; ?></span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-left">
                                <div class="stat-item-icon orange">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <span class="stat-item-label">Senior High School</span>
                            </div>
                            <span class="stat-item-value"><?= $shs_count; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Summary -->
            <div class="quick-summary">
                <h3>
                    <i class="fas fa-clipboard-list"></i>
                    Quick Summary
                </h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="summary-label">Total Entries (Today)</div>
                        <div class="summary-value"><?= $today_entries; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-icon red">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="summary-label">Total Exits (Today)</div>
                        <div class="summary-value"><?= $today_exits; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-icon blue">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="summary-label">On Campus Now</div>
                        <div class="summary-value"><?= $currently_on_campus; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
