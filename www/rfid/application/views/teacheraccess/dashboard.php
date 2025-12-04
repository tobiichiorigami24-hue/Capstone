<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Holy Family Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-green: #2E6B3D;
            --green-light: #10b981;
            --green-dark: #1f5a3a;
            --sidebar-width: 280px;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --blue: #3b82f6;
            --purple: #8b5cf6;
            --orange: #f97316;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        /* Sidebar Header */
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

        /* Sidebar Navigation */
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

        /* Sidebar Footer */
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

        /* Top Bar */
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

        .top-actions {
            display: flex;
            gap: 0.75rem;
        }

        .action-btn {
            padding: 0.65rem 1.25rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-green), var(--green-light));
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Container */
        .container {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary-green), var(--green-light));
            color: var(--white);
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-text h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            font-size: 1rem;
            opacity: 0.95;
        }

        .welcome-icon {
            font-size: 4rem;
            opacity: 0.2;
        }

        /* Statistics Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            padding: 1.75rem;
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            border-left: 4px solid;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card:nth-child(1) { border-left-color: var(--primary-green); }
        .stat-card:nth-child(2) { border-left-color: var(--blue); }
        .stat-card:nth-child(3) { border-left-color: var(--purple); }
        .stat-card:nth-child(4) { border-left-color: var(--orange); }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: var(--white);
        }

        .stat-card:nth-child(1) .stat-icon {
            background: linear-gradient(135deg, var(--primary-green), var(--green-light));
        }

        .stat-card:nth-child(2) .stat-icon {
            background: linear-gradient(135deg, var(--blue), #2563eb);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: linear-gradient(135deg, var(--purple), #7c3aed);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: linear-gradient(135deg, var(--orange), #ea580c);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--gray-800);
            line-height: 1;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Recent Students */
        .recent-students {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--green-light);
        }

        /* Table */
        .students-table {
            width: 100%;
            border-collapse: collapse;
        }

        .students-table thead {
            background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
        }

        .students-table th {
            padding: 1rem 1.25rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-700);
        }

        .students-table tbody tr {
            border-bottom: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .students-table tbody tr:hover {
            background: var(--gray-50);
        }

        .students-table td {
            padding: 1rem 1.25rem;
            color: var(--gray-700);
            font-size: 0.9rem;
        }

        .student-name {
            font-weight: 600;
            color: var(--gray-800);
        }

        .grade-badge {
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .grade-badge.elementary {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
        }

        .grade-badge.jhs {
            background: linear-gradient(135deg, #e9d5ff, #d8b4fe);
            color: #6b21a8;
        }

        .grade-badge.shs {
            background: linear-gradient(135deg, #fed7aa, #fdba74);
            color: #9a3412;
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
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .welcome-banner {
                flex-direction: column;
                text-align: center;
            }

            .top-bar {
                flex-direction: column;
                gap: 1rem;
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
            
            <a href="<?= site_url('TeacherAccess'); ?>" class="nav-item active">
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
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Dashboard</h1>
                <p>Welcome back, <?= $teacher->first_name; ?>!</p>
            </div>
            <div class="top-actions">
                <button class="action-btn btn-primary">
                    <i class="fas fa-calendar-day"></i>
                    <?= date('M d, Y'); ?>
                </button>
            </div>
        </div>

        <!-- Container -->
        <div class="container">
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <div class="welcome-text">
                    <h2>Hello, <?= $teacher->first_name; ?>! 👋</h2>
                    <p>Here's what's happening with your students today</p>
                </div>
                <div class="welcome-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value"><?= number_format($total_students); ?></div>
                            <div class="stat-label">Total Students</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value"><?= number_format($elementary_count); ?></div>
                            <div class="stat-label">Elementary</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-child"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value"><?= number_format($jhs_count); ?></div>
                            <div class="stat-label">Junior High</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value"><?= number_format($shs_count); ?></div>
                            <div class="stat-label">Senior High</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="recent-students">
                <h2 class="section-title">
                    <i class="fas fa-clock"></i>
                    Recent Student Registrations
                </h2>
                
                <?php if (!empty($recent_students)): ?>
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Grade Level</th>
                            <th>Grade</th>
                            <th>Section</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_students as $student): ?>
                        <tr>
                            <td><?= $student->student_id ?></td>
                            <td class="student-name"><?= $student->first_name ?> <?= $student->last_name ?></td>
                            <td>
                                <?php 
                                $badge_class = '';
                                if ($student->grade_level == 'Elementary') {
                                    $badge_class = 'elementary';
                                } elseif ($student->grade_level == 'Junior High School') {
                                    $badge_class = 'jhs';
                                } else {
                                    $badge_class = 'shs';
                                }
                                ?>
                                <span class="grade-badge <?= $badge_class ?>"><?= $student->grade_level ?></span>
                            </td>
                            <td><?= $student->grade ?></td>
                            <td><?= $student->section ?></td>
                            <td><?= date('M d, Y', strtotime($student->created_at)) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p style="text-align: center; color: var(--gray-600); padding: 2rem;">No recent students found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
