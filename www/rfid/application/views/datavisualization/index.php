<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Visualization - RFID System</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <style>
        :root {
            --primary-green: #10b981;
            --primary-green-dark: #059669;
            --secondary-green: #d1fae5;
            --accent-teal: #20B2AA;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
            --accent-orange: #f59e0b;
            --accent-red: #ef4444;
            --accent-pink: #ec4899;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: rgb(205, 253, 176);
            color: var(--gray-800);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header Styles */
        header {
            background: #2E6B3D;
            color: var(--white);
            padding: 2rem 0;
            text-align: center;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .logo {
            position: absolute;
            top: 50%;
            left: 1rem;
            height: 7rem;
            width: auto;
            transform: translateY(-50%);
            z-index: 10;
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .header-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header-content p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Navigation */
        nav {
            background: #E0F7FA;
            padding: 1rem 0;
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 2px solid #2E6B3D;
        }

        nav .nav-container {
            max-width: 95%;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: nowrap;
        }

        nav a {
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 600;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
            min-width: fit-content;
            border: 2px solid transparent;
            background: #E0F7FA;
        }

        nav a:hover {
            background: #20B2AA;
            color: var(--white);
            transform: translateY(-2px);
            border-color: #20B2AA;
            box-shadow: var(--shadow-md);
        }

        nav a.active {
            background: #20B2AA;
            color: var(--white);
            border-color: #20B2AA;
            box-shadow: var(--shadow-lg);
        }

        nav a.logout {
            background: var(--accent-red);
            color: var(--white);
            border-color: var(--accent-red);
        }

        nav a.logout:hover {
            background: #dc2626;
            border-color: #dc2626;
            transform: translateY(-2px);
        }

        /* Navigation icons with colors */
        nav a:nth-child(1) i { color: var(--accent-blue); }
        nav a:nth-child(2) i { color: var(--primary-green); }
        nav a:nth-child(3) i { color: var(--accent-orange); }
        nav a:nth-child(4) i { color: var(--accent-blue); }
        nav a:nth-child(5) i { color: var(--accent-orange); }
        nav a:nth-child(6) i { color: var(--accent-blue); }
        nav a:nth-child(7) i { color: var(--accent-purple); }
        nav a:nth-child(8) i { color: var(--accent-red); }

        nav a:hover i {
            color: inherit !important;
        }

        /* Main Container */
        .container {
            max-width: 95%;
            margin: 0 auto;
            padding: 1.5rem;
            min-height: calc(100vh - 200px);
        }

        /* Auto-refresh Indicator removed */

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--accent-teal);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .stat-card.blue::before {
            background: var(--accent-blue);
        }

        .stat-card.purple::before {
            background: var(--accent-purple);
        }

        .stat-card.orange::before {
            background: var(--accent-orange);
        }

        .stat-card.green::before {
            background: var(--primary-green);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--white);
            background: var(--accent-teal);
        }

        .stat-card.blue .stat-icon {
            background: var(--accent-blue);
        }

        .stat-card.purple .stat-icon {
            background: var(--accent-purple);
        }

        .stat-card.orange .stat-icon {
            background: var(--accent-orange);
        }

        .stat-card.green .stat-icon {
            background: var(--primary-green);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.95rem;
            color: var(--gray-600);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-sublabel {
            font-size: 0.85rem;
            color: var(--gray-500);
            margin-top: 0.5rem;
            padding-top: 0.5rem;
            border-top: 1px solid var(--gray-200);
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 2rem;
            margin-bottom: 2.5rem;
        }

        .chart-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
        }

        .chart-card:hover {
            box-shadow: var(--shadow-xl);
        }

        .chart-card.full-width {
            grid-column: 1 / -1;
        }

        .chart-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-100);
        }

        .chart-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
            background: var(--accent-teal);
        }

        .chart-title {
            flex: 1;
        }

        .chart-title h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .chart-title p {
            font-size: 0.9rem;
            color: var(--gray-600);
        }

        .chart-container {
            position: relative;
            height: 350px;
        }

        .chart-container.tall {
            height: 450px;
        }

        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .data-table th,
        .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }

        .data-table th {
            background: var(--gray-50);
            font-weight: 700;
            color: var(--gray-700);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .data-table tbody tr:hover {
            background: var(--gray-50);
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .student-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gray-200);
        }

        .student-details {
            flex: 1;
        }

        .student-name {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .student-meta {
            font-size: 0.85rem;
            color: var(--gray-600);
        }

        .badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge.success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge.info {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge.warning {
            background: #fed7aa;
            color: #92400e;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }

            .chart-card.full-width {
                grid-column: 1;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            header h1 {
                font-size: 1.8rem;
            }

            .logo {
                height: 5rem;
            }

            nav .nav-container {
                gap: 0.5rem;
            }

            nav a {
                padding: 0.6rem 0.8rem;
                font-size: 0.85rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid var(--gray-200);
            border-radius: 50%;
            border-top-color: var(--primary-green);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Refresh Button */
        .refresh-btn {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-teal));
            color: var(--white);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: var(--shadow-md);
        }

        .refresh-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .refresh-btn i {
            transition: transform 0.3s ease;
        }

        .refresh-btn:hover i {
            transform: rotate(180deg);
        }

        /* Period Selector */
        .period-selector {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .period-btn {
            padding: 0.5rem 1rem;
            border: 2px solid var(--gray-200);
            background: var(--white);
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        .period-btn:hover {
            border-color: var(--primary-green);
            color: var(--primary-green);
        }

        .period-btn.active {
            background: var(--primary-green);
            color: var(--white);
            border-color: var(--primary-green);
        }

        /* No Data Message */
        .no-data {
            text-align: center;
            padding: 3rem;
            color: var(--gray-500);
        }

        .no-data i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
        <div class="header-content">
            <h1><i class="fas fa-chart-pie"></i> Data Visualization</h1>
            
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="<?= site_url('Dashboard')?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= site_url('StudentLogs')?>"><i class="fas fa-clipboard-list"></i> Student Logs</a>
            <a href="<?= site_url('StudentInfo')?>"><i class="fas fa-users"></i> Student Information</a>
            <a href="<?= site_url('ManageTeachers')?>"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a>
            
            <a href="<?= site_url('SMS')?>"><i class="fas fa-sms"></i> SMS Notifications</a>
            <a href="<?= site_url('DataVisualization')?>" class="active"><i class="fas fa-chart-pie"></i> Data Visualization</a>
            <a href="<?= site_url('Dashboard/logout')?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    

    <!-- Main Container -->
    <div class="container">
        <!-- Statistics Overview -->
        <div class="stats-grid">
            <div class="stat-card green">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value" id="totalStudents"><?= number_format($total_students) ?></div>
                <div class="stat-label">Total Students</div>
                <div class="stat-sublabel">Registered in the system</div>
            </div>

            <div class="stat-card blue">
                <div class="stat-icon">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <div class="stat-value" id="todayEntries"><?= number_format($today_entry_logs) ?></div>
                <div class="stat-label">Today's Entries</div>
                <div class="stat-sublabel"><?= number_format($unique_students_today) ?> unique students</div>
            </div>

            <div class="stat-card purple">
                <div class="stat-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <div class="stat-value" id="todayExits"><?= number_format($today_exit_logs) ?></div>
                <div class="stat-label">Today's Exits</div>
                <div class="stat-sublabel">As of <?= date('g:i A') ?></div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <div class="stat-value"><?= number_format($week_entry_logs) ?></div>
                <div class="stat-label">This Week's Entries</div>
                <div class="stat-sublabel"><?= number_format($week_exit_logs) ?> exits</div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-grid">
            <!-- Student Distribution by Grade Level -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="chart-title">
                        <h3>Student Distribution</h3>
                        <p>By Grade Level</p>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="gradeLevelChart"></canvas>
                </div>
            </div>

            <!-- Daily Attendance Trend -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="chart-title">
                        <h3>Daily Attendance</h3>
                        <p>Last 30 Days</p>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="dailyAttendanceChart"></canvas>
                </div>
            </div>


            <!-- Monthly Trends -->
            <div class="chart-card full-width">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="chart-title">
                        <h3>Monthly Trends</h3>
                        <p>Entry and Exit logs over the last 12 months</p>
                    </div>
                </div>
                <div class="chart-container tall">
                    <canvas id="monthlyTrendsChart"></canvas>
                </div>
            </div>

            <!-- Gender Distribution -->
            <?php if (!empty($gender_distribution)): ?>
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <div class="chart-title">
                        <h3>Gender Distribution</h3>
                        <p>Student demographics</p>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
            <?php endif; ?>

            
        </div>
    </div>

    <script>
        // Chart.js Configuration
        Chart.defaults.font.family = 'Inter';
        Chart.defaults.color = '#4b5563';

        // Colors
        const colors = {
            primary: '#10b981',
            teal: '#20B2AA',
            blue: '#3b82f6',
            purple: '#8b5cf6',
            orange: '#f59e0b',
            red: '#ef4444',
            pink: '#ec4899',
            green: '#2E6B3D',
        };

        // 1. Student Distribution by Grade Level
        <?php
        $gradeLevelLabels = [];
        $gradeLevelData = [];
        foreach ($students_by_grade_level as $item) {
            $gradeLevelLabels[] = $item->grade_level;
            $gradeLevelData[] = $item->count;
        }
        ?>
        const gradeLevelCtx = document.getElementById('gradeLevelChart').getContext('2d');
        new Chart(gradeLevelCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($gradeLevelLabels) ?>,
                datasets: [{
                    data: <?= json_encode($gradeLevelData) ?>,
                    backgroundColor: [colors.primary, colors.teal, colors.blue, colors.purple],
                    borderWidth: 3,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: { size: 12, weight: '600' }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });

        // 2. Daily Attendance Trend
        <?php
        $dateLabels = [];
        $entryData = [];
        $exitData = [];
        
        // Create array of last 30 days
        $dates = [];
        for ($i = 29; $i >= 0; $i--) {
            $dates[] = date('Y-m-d', strtotime("-$i days"));
        }
        
        // Map log data to dates
        $entryMap = [];
        foreach ($entry_logs_by_date as $log) {
            $entryMap[$log->log_date] = $log->count;
        }
        $exitMap = [];
        foreach ($exit_logs_by_date as $log) {
            $exitMap[$log->log_date] = $log->count;
        }
        
        // Fill data arrays
        foreach ($dates as $date) {
            $dateLabels[] = date('M d', strtotime($date));
            $entryData[] = isset($entryMap[$date]) ? $entryMap[$date] : 0;
            $exitData[] = isset($exitMap[$date]) ? $exitMap[$date] : 0;
        }
        ?>
        const dailyAttendanceCtx = document.getElementById('dailyAttendanceChart').getContext('2d');
        new Chart(dailyAttendanceCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($dateLabels) ?>,
                datasets: [
                    {
                        label: 'Entries',
                        data: <?= json_encode($entryData) ?>,
                        borderColor: colors.teal,
                        backgroundColor: colors.teal + '20',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3
                    },
                    {
                        label: 'Exits',
                        data: <?= json_encode($exitData) ?>,
                        borderColor: colors.orange,
                        backgroundColor: colors.orange + '20',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { font: { size: 12, weight: '600' } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#e5e7eb' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Removed: Peak Hours Analysis and Day of Week Analysis

        // 5. Monthly Trends
        <?php
        $monthLabels = [];
        $monthEntryData = [];
        $monthExitData = [];
        
        // Create array of last 12 months
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $months[] = date('Y-m', strtotime("-$i months"));
        }
        
        // Map log data
        $monthEntryMap = [];
        foreach ($monthly_entry_trends as $log) {
            $monthEntryMap[$log->month] = $log->count;
        }
        $monthExitMap = [];
        foreach ($monthly_exit_trends as $log) {
            $monthExitMap[$log->month] = $log->count;
        }
        
        // Fill arrays
        foreach ($months as $month) {
            $monthLabels[] = date('M Y', strtotime($month . '-01'));
            $monthEntryData[] = isset($monthEntryMap[$month]) ? $monthEntryMap[$month] : 0;
            $monthExitData[] = isset($monthExitMap[$month]) ? $monthExitMap[$month] : 0;
        }
        ?>
        const monthlyTrendsCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
        new Chart(monthlyTrendsCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($monthLabels) ?>,
                datasets: [
                    {
                        label: 'Entries',
                        data: <?= json_encode($monthEntryData) ?>,
                        borderColor: colors.teal,
                        backgroundColor: colors.teal + '20',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    },
                    {
                        label: 'Exits',
                        data: <?= json_encode($monthExitData) ?>,
                        borderColor: colors.orange,
                        backgroundColor: colors.orange + '20',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { font: { size: 12, weight: '600' } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#e5e7eb' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 6. Gender Distribution
        <?php if (!empty($gender_distribution)): ?>
        <?php
        $genderLabels = [];
        $genderData = [];
        foreach ($gender_distribution as $item) {
            $genderLabels[] = ucfirst($item->gender);
            $genderData[] = $item->count;
        }
        ?>
        const genderCtx = document.getElementById('genderChart').getContext('2d');
        new Chart(genderCtx, {
            type: 'pie',
            data: {
                labels: <?= json_encode($genderLabels) ?>,
                datasets: [{
                    data: <?= json_encode($genderData) ?>,
                    backgroundColor: [colors.blue, colors.pink, colors.purple],
                    borderWidth: 3,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: { size: 12, weight: '600' }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>

        // Update live stats periodically (without page reload)
        setInterval(function() {
            fetch('<?= site_url("DataVisualization/get_realtime_data") ?>')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('totalStudents').textContent = data.total_students.toLocaleString();
                    document.getElementById('todayEntries').textContent = data.today_entry_logs.toLocaleString();
                    document.getElementById('todayExits').textContent = data.today_exit_logs.toLocaleString();
                })
                .catch(error => console.error('Error fetching realtime data:', error));
        }, 30000);
        
    </script>
</body>
</html>

