<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information - Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* UPDATED: Reverted to Vertical Labels v9.0 - Force refresh */
        :root {
            --primary-green: #2E6B3D;
            --green-light: #10b981;
            --green-dark: #1f5a3a;
            --sidebar-width: 280px;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --blue: #10b981;
            --purple: #34d399;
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
            background: #f0f5f2;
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
            background: #ffffff;
            padding: 1.25rem 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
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

        .total-badge {
            background: var(--primary-green);
            color: var(--white);
            padding: 0.65rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .container {
            padding: 2rem;
            max-width: 1600px;
            margin: 0 auto;
        }

        /* Filters Section */
        .filters-section {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            border: 1px solid #d1d9d4;
        }

        .filters-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 1rem;
        }

        .filter-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-item label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--gray-700);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-item label i {
            color: var(--primary-green);
            font-size: 0.9rem;
        }

        .filter-input,
        .filter-select {
            padding: 0.85rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--gray-700);
            background: var(--white);
            transition: all 0.3s ease;
            font-family: inherit;
            font-weight: 500;
        }

        .filter-input:focus,
        .filter-select:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(46, 107, 61, 0.1);
        }

        .filter-select {
            cursor: pointer;
        }

        /* Grade Level Sections */
        .grade-level-section {
            margin-bottom: 1.5rem;
        }

        .grade-level-header {
            background: var(--primary-green);
            padding: 1rem 1.5rem;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .grade-level-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .grade-level-icon {
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--white);
        }

        .grade-level-title h2 {
            color: var(--white);
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
        }

        .grade-level-count {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .grade-level-body {
            background: #f8faf9;
            border-radius: 0 0 8px 8px;
            border: 1px solid var(--gray-200);
            border-top: none;
        }

        /* Grade Sections */
        .grade-section {
            border-bottom: 1px solid var(--gray-200);
            padding: 0 1rem;
        }

        .grade-section:last-child {
            border-bottom: none;
        }

        .grade-header {
            background: #2d8659;
            padding: 0.75rem 1rem;
            margin: 0.5rem 0;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .grade-title {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .grade-icon {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--white);
        }

        .grade-title h3 {
            font-size: 1rem;
            color: var(--white);
            font-weight: 600;
            margin: 0;
        }

        .grade-count {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
            padding: 0.35rem 0.9rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        /* Section Groups */
        .section-group {
            padding: 0.75rem 0;
            margin-bottom: 0.5rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            padding: 0.65rem 0.85rem;
            background: #3a9b6a;
            border-radius: 6px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .section-icon {
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: var(--white);
        }

        .section-title h4 {
            font-size: 0.9rem;
            color: var(--white);
            font-weight: 600;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section-count {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
            padding: 0.3rem 0.85rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* Students List */
        .students-grid {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .student-card {
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid #d1d9d4;
            transition: all 0.2s ease;
            display: flex !important;
            flex-direction: row !important;
            align-items: center;
            gap: 0;
            padding: 0.75rem;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .student-card:hover {
            border-color: var(--primary-green);
            box-shadow: 0 2px 6px rgba(46, 107, 61, 0.1);
        }

        .student-photo-section {
            flex-shrink: 0;
            padding: 0 1rem;
            border-right: 1px solid var(--gray-200);
        }

        .student-photo {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--gray-300);
            transition: all 0.2s ease;
        }

        .student-card:hover .student-photo {
            border-color: var(--primary-green);
        }

        .student-photo-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            background: #3a9b6a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
            border: 1px solid var(--gray-300);
            transition: all 0.2s ease;
        }

        .student-card:hover .student-photo-placeholder {
            border-color: var(--primary-green);
        }

        .student-id-section {
            flex-shrink: 0;
            min-width: 130px;
            padding: 0 1rem;
            border-right: 1px solid var(--gray-200);
        }

        .student-id-label {
            font-size: 0.65rem;
            color: var(--gray-600);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .student-id-value {
            font-size: 0.95rem;
            color: var(--gray-800);
            font-weight: 700;
        }

        .student-info {
            flex: 1;
            display: flex !important;
            flex-direction: row !important;
            align-items: center;
            justify-content: center;
            gap: 0;
            padding: 0 0.4rem;
        }

        .student-name {
            flex: 0 0 auto;
            max-width: 200px;
            min-width: 160px;
            padding-right: 1rem;
            border-right: 1px solid var(--gray-200);
        }

        .student-name-label {
            font-size: 0.7rem;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }

        .student-name-text {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .student-grade-section {
            display: flex !important;
            flex-direction: row !important;
            gap: 0;
            align-items: center;
            flex-shrink: 0;
            margin: 0 auto;
            flex-wrap: nowrap !important;
        }

        .grade-info {
            display: flex;
            flex-direction: column;
            width: 100px;
            padding: 0 1rem;
            border-right: 1px solid var(--gray-200);
            text-align: center;
        }

        .section-info {
            display: flex;
            flex-direction: column;
            width: 100px;
            padding: 0 1rem;
            border-right: 1px solid var(--gray-200);
            text-align: center;
        }

        .guardian-info {
            display: flex;
            flex-direction: column;
            flex: 0 0 auto;
            width: 160px;
            padding: 0 1rem;
            border-right: 1px solid var(--gray-200);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            flex: 0 0 auto;
            width: 130px;
            padding: 0 1rem;
        }

        .info-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: var(--gray-500);
        }

        .grade-info .info-label {
            color: #2d8659;
        }

        .section-info .info-label {
            color: #3a9b6a;
        }

        .guardian-info .info-label {
            color: #45a876;
        }

        .contact-info .info-label {
            color: var(--primary-green);
        }

        .info-value {
            font-size: 0.9rem;
            color: var(--gray-800);
            font-weight: 600;
        }

        .contact-info .info-value {
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow-md);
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

        /* Responsive */
        /* Force horizontal layout on desktop/tablet */
        @media (min-width: 769px) {
            .student-card {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
            }

            .student-info {
                display: flex !important;
                flex-direction: row !important;
            }

            .student-grade-section {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
            }
        }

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

            .filters-grid {
                grid-template-columns: 1fr 1fr;
            }

            .student-photo-section {
                padding: 0 0.45rem;
            }

            .student-id-section {
                min-width: 100px;
                padding: 0 0.45rem;
            }

            .student-info {
                padding: 0 0.4rem;
            }

            .student-name {
                max-width: 180px;
                min-width: 150px;
                padding-right: 0.4rem;
            }

            .grade-info {
                width: 85px;
                padding: 0 0.4rem;
                text-align: center;
            }

            .section-info {
                width: 85px;
                padding: 0 0.4rem;
                text-align: center;
            }

            .guardian-info {
                width: 140px;
                padding: 0 0.4rem;
            }

            .contact-info {
                width: 115px;
                padding: 0 0.4rem;
            }
        }

        @media (max-width: 768px) {
            .filters-grid {
                grid-template-columns: 1fr;
            }

            .grade-level-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .student-card {
                flex-direction: column;
                align-items: stretch;
                padding: 1rem;
                gap: 0.85rem;
            }

            .student-photo-section {
                border-right: none;
                border-bottom: 2px solid var(--gray-200);
                padding: 0 0 0.85rem 0;
                text-align: center;
            }

            .student-photo,
            .student-photo-placeholder {
                width: 60px;
                height: 60px;
                margin: 0 auto;
            }

            .student-id-section {
                border-right: none;
                border-bottom: 2px solid var(--gray-200);
                padding: 0 0 0.85rem 0;
                min-width: auto;
            }

            .student-info {
                flex-direction: column;
                padding: 0;
                gap: 0.85rem;
            }

            .student-name {
                border-right: none;
                border-bottom: 2px solid var(--gray-200);
                padding: 0 0 0.85rem 0;
                min-width: auto;
                width: 100%;
            }

            .student-name-text {
                font-size: 1rem;
            }

            .student-grade-section {
                width: 100%;
                gap: 0;
                flex-wrap: wrap;
            }

            .grade-info {
                padding: 0 0.85rem 0 0;
                flex: 1;
                width: auto;
                min-width: 45%;
                border-right: 2px solid var(--gray-200);
                text-align: center;
            }

            .section-info {
                padding: 0 0 0 0.85rem;
                flex: 1;
                width: auto;
                min-width: 45%;
                border-right: none;
                text-align: center;
            }

            .guardian-info {
                padding: 0.75rem 0.85rem 0 0;
                flex: 1;
                width: auto;
                min-width: 45%;
                border-right: 2px solid var(--gray-200);
                border-top: 2px solid var(--gray-200);
            }

            .contact-info {
                padding: 0.75rem 0 0 0.85rem;
                flex: 1;
                width: auto;
                min-width: 45%;
                border-right: none;
                border-top: 2px solid var(--gray-200);
            }

            .info-label {
                font-size: 0.65rem;
            }

            .info-value {
                font-size: 0.9rem;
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

            <a href="<?= site_url('TeacherAccess/student_information'); ?>" class="nav-item active">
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
                <h1><i class="fas fa-user-graduate"></i> Student Records</h1>
                <p>Organized by Grade Level, Grade & Section</p>
            </div>
        </div>

        <div class="container">
            <!-- Filters Section -->
            <div class="filters-section">
                <div class="filters-grid">
                    <div class="filter-item">
                        <label><i class="fas fa-search"></i> Search by Name</label>
                        <input type="text" id="searchName" class="filter-input" placeholder="Enter student name...">
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-layer-group"></i> Grade Level</label>
                        <select id="filterGradeLevel" class="filter-select">
                            <option value="">All Levels</option>
                            <option value="Elementary">Elementary</option>
                            <option value="Junior High School">Junior High School</option>
                            <option value="Senior High School">Senior High School</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-book"></i> Grade</label>
                        <select id="filterGrade" class="filter-select" onchange="updateSectionOptions(); applyFilters();">
                            <option value="">All Grades</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-users"></i> Section</label>
                        <select id="filterSection" class="filter-select" onchange="applyFilters()">
                            <option value="">All Sections</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Organized Students by Grade Level -->
            <?php if (!empty($organized_students)): ?>
                <?php 
                $level_icons = [
                    'Elementary' => 'fa-child',
                    'Junior High School' => 'fa-book',
                    'Senior High School' => 'fa-graduation-cap'
                ];
                
                foreach ($organized_students as $grade_level => $grades): 
                    // Count total students in this grade level
                    $level_count = 0;
                    foreach ($grades as $sections) {
                        foreach ($sections as $students) {
                            $level_count += count($students);
                        }
                    }
                ?>
                <div class="grade-level-section">
                    <div class="grade-level-header">
                        <div class="grade-level-title">
                            <div class="grade-level-icon">
                                <i class="fas <?= $level_icons[$grade_level] ?? 'fa-users'; ?>"></i>
                            </div>
                            <h2><?= $grade_level; ?></h2>
                        </div>
                        <div class="grade-level-count">
                            <?= $level_count; ?> Students
                        </div>
                    </div>

                    <div class="grade-level-body">
                        <?php foreach ($grades as $grade => $sections): 
                            // Count students in this grade
                            $grade_count = 0;
                            foreach ($sections as $students) {
                                $grade_count += count($students);
                            }
                        ?>
                        <div class="grade-section">
                            <div class="grade-header">
                                <div class="grade-title">
                                    <div class="grade-icon">
                                        <i class="fas fa-layer-group"></i>
                                    </div>
                                    <h3><?= $grade; ?></h3>
                                </div>
                                <div class="grade-count">
                                    <?= $grade_count; ?> Students
                                </div>
                            </div>

                            <?php foreach ($sections as $section => $students): ?>
                            <div class="section-group">
                                <div class="section-header">
                                    <div class="section-title">
                                        <div class="section-icon">
                                            <i class="fas fa-chalkboard"></i>
                                        </div>
                                        <h4>Section <?= $section; ?></h4>
                                    </div>
                                    <div class="section-count">
                                        <?= count($students); ?> Students
                                    </div>
                                </div>

                                <div class="students-grid">
                                    <?php foreach ($students as $student): ?>
                                    <div class="student-card" 
                                         data-search="<?= strtolower($student->first_name . ' ' . $student->last_name . ' ' . $student->student_ids); ?>">
                                        <div class="student-photo-section">
                                            <?php if (!empty($student->student_image)): ?>
                                                <img src="<?= base_url('uploads/students/' . $student->student_image); ?>" 
                                                     alt="<?= $student->first_name; ?>" class="student-photo">
                                            <?php else: ?>
                                                <div class="student-photo-placeholder">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="student-id-section">
                                            <div class="student-id-label">Student ID</div>
                                            <div class="student-id-value"><?= $student->student_ids; ?></div>
                                        </div>
                                        <div class="student-info">
                                            <div class="student-name">
                                                <div class="student-name-label">Name</div>
                                                <div class="student-name-text"><?= $student->first_name . ' ' . $student->last_name; ?></div>
                                            </div>
                                            <div class="student-grade-section">
                                                <div class="grade-info">
                                                    <div class="info-label">Grade</div>
                                                    <div class="info-value"><?= $student->grade; ?></div>
                                                </div>
                                                <div class="section-info">
                                                    <div class="info-label">Section</div>
                                                    <div class="info-value"><?= $student->section; ?></div>
                                                </div>
                                                <div class="guardian-info">
                                                    <div class="info-label">Guardian</div>
                                                    <div class="info-value"><?= !empty($student->guardian_name) && $student->guardian_name !== 'N/A' ? htmlspecialchars($student->guardian_name) : 'N/A'; ?></div>
                                                </div>
                                                <div class="contact-info">
                                                    <div class="info-label">Contact</div>
                                                    <div class="info-value"><?= isset($student->guardian_contact) ? $student->guardian_contact : 'N/A'; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-users-slash"></i>
                    </div>
                    <div class="empty-text">No students found</div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Build grade and section options from the organized data
        const gradesData = <?= json_encode(array_map(function($level, $grades) {
            return [
                'level' => $level,
                'grades' => array_keys($grades)
            ];
        }, array_keys($organized_students), $organized_students)); ?>;

        const sectionsData = <?= json_encode(array_map(function($level, $grades) {
            $sections_by_grade = [];
            foreach ($grades as $grade => $sections) {
                $sections_by_grade[$grade] = array_keys($sections);
            }
            return [
                'level' => $level,
                'sections' => $sections_by_grade
            ];
        }, array_keys($organized_students), $organized_students)); ?>;

        // Update Grade dropdown based on selected Grade Level
        function updateGradeOptions() {
            const gradeLevel = document.getElementById('filterGradeLevel').value;
            const gradeSelect = document.getElementById('filterGrade');
            
            gradeSelect.innerHTML = '<option value="">All Grades</option>';
            
            if (!gradeLevel) return;
            
            const levelData = gradesData.find(item => item.level === gradeLevel);
            if (levelData) {
                levelData.grades.forEach(grade => {
                    const option = document.createElement('option');
                    option.value = grade;
                    option.textContent = grade;
                    gradeSelect.appendChild(option);
                });
            }
            
            updateSectionOptions();
        }

        // Update Section dropdown based on selected Grade Level and Grade
        function updateSectionOptions() {
            const gradeLevel = document.getElementById('filterGradeLevel').value;
            const grade = document.getElementById('filterGrade').value;
            const sectionSelect = document.getElementById('filterSection');
            
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
            
            if (!gradeLevel) return;
            
            const levelData = sectionsData.find(item => item.level === gradeLevel);
            if (levelData) {
                if (grade && levelData.sections[grade]) {
                    levelData.sections[grade].forEach(section => {
                        const option = document.createElement('option');
                        option.value = section;
                        option.textContent = 'Section ' + section;
                        sectionSelect.appendChild(option);
                    });
                } else {
                    // Show all sections for this level
                    const allSections = new Set();
                    Object.values(levelData.sections).forEach(sections => {
                        sections.forEach(s => allSections.add(s));
                    });
                    [...allSections].sort().forEach(section => {
                        const option = document.createElement('option');
                        option.value = section;
                        option.textContent = 'Section ' + section;
                        sectionSelect.appendChild(option);
                    });
                }
            }
        }

        // Update filters when grade level changes
        document.getElementById('filterGradeLevel').addEventListener('change', function() {
            updateGradeOptions();
            applyFilters();
        });

        function applyFilters() {
            const searchName = document.getElementById('searchName').value.toLowerCase().trim();
            const gradeLevel = document.getElementById('filterGradeLevel').value;
            const grade = document.getElementById('filterGrade').value;
            const section = document.getElementById('filterSection').value;

            const studentCards = document.querySelectorAll('.student-card');

            studentCards.forEach(card => {
                const searchData = card.dataset.search;
                const cardGradeLevel = card.closest('.grade-level-section')?.querySelector('.grade-level-title h2')?.textContent || '';
                const cardGrade = card.closest('.grade-section')?.querySelector('.grade-title h3')?.textContent || '';
                const cardSection = card.closest('.section-group')?.querySelector('.section-title h4')?.textContent.replace('Section ', '') || '';

                const matchesSearch = !searchName || searchData.includes(searchName);
                const matchesGradeLevel = !gradeLevel || cardGradeLevel === gradeLevel;
                const matchesGrade = !grade || cardGrade === grade;
                const matchesSection = !section || cardSection === section;

                if (matchesSearch && matchesGradeLevel && matchesGrade && matchesSection) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });

            updateEmptyStates();
        }

        function updateEmptyStates() {
            // Hide empty sections
            document.querySelectorAll('.section-group').forEach(section => {
                const visibleCards = section.querySelectorAll('.student-card:not([style*="display: none"])');
                section.style.display = visibleCards.length === 0 ? 'none' : 'block';
            });

            // Hide empty grades
            document.querySelectorAll('.grade-section').forEach(gradeSection => {
                const visibleSections = gradeSection.querySelectorAll('.section-group:not([style*="display: none"])');
                gradeSection.style.display = visibleSections.length === 0 ? 'none' : 'block';
            });

            // Hide empty grade levels
            document.querySelectorAll('.grade-level-section').forEach(levelSection => {
                const visibleGrades = levelSection.querySelectorAll('.grade-section:not([style*="display: none"])');
                levelSection.style.display = visibleGrades.length === 0 ? 'none' : 'block';
            });
        }

        // Search on input
        document.getElementById('searchName').addEventListener('input', applyFilters);

        // Initialize filters
        updateGradeOptions();
    </script>
</body>
</html>
