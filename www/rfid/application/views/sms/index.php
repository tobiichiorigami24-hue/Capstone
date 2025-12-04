<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Notifications - Holy Family Academy</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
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

        /* Header */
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

        nav a i {
            font-size: 1.1rem;
        }

        /* Container */
        .container {
            max-width: 95%;
            margin: 0 auto;
            padding: 1.5rem;
            min-height: calc(100vh - 200px);
        }

        /* Flash Messages */
        .alert {
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: slideIn 0.3s ease;
            box-shadow: var(--shadow-md);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert i {
            font-size: 1.5rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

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
            border: 1px solid var(--gray-200);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .stat-card.green::before {
            background: var(--primary-green);
        }

        .stat-card.blue::before {
            background: var(--accent-blue);
        }

        .stat-card.orange::before {
            background: var(--accent-orange);
        }

        .stat-card.purple::before {
            background: var(--accent-purple);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .stat-header {
            display: flex;
            align-items: center;
            gap: 1rem;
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
        }

        .stat-card.green .stat-icon {
            background: var(--primary-green);
        }

        .stat-card.blue .stat-icon {
            background: var(--accent-blue);
        }

        .stat-card.orange .stat-icon {
            background: var(--accent-orange);
        }

        .stat-card.purple .stat-icon {
            background: var(--accent-purple);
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

        /* Quick Actions */
        .quick-actions {
            margin-bottom: 2.5rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .section-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-900);
        }

        .section-header i {
            font-size: 2rem;
            color: var(--primary-green);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            border: 2px solid var(--gray-200);
            text-align: center;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
            border-color: var(--accent-teal);
        }

        .action-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--white);
            background: linear-gradient(135deg, var(--primary-green), var(--accent-teal));
        }

        .action-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.75rem;
        }

        .action-card p {
            font-size: 0.95rem;
            color: var(--gray-600);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: var(--accent-teal);
            color: var(--white);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: var(--shadow-md);
        }

        .btn:hover {
            background: #1a9a8f;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn i {
            margin-right: 0.5rem;
        }

        /* Recent Logs Table */
        .logs-section {
            background: var(--white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
        }

        .table-wrapper {
            overflow-x: auto;
            margin-top: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: var(--gray-50);
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            color: var(--gray-700);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--gray-200);
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-200);
            color: var(--gray-700);
        }

        tbody tr:hover {
            background: var(--gray-50);
        }

        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-badge.success {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.error {
            background: #fee2e2;
            color: #991b1b;
        }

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

        /* Responsive */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .actions-grid {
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
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
        <div class="header-content">
            <h1><i class="fas fa-sms"></i> SMS Notifications</h1>
            
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="<?= site_url('Dashboard')?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= site_url('StudentLogs')?>"><i class="fas fa-clipboard-list"></i> Student Logs</a>
            <a href="<?= site_url('StudentInfo')?>"><i class="fas fa-users"></i> Student Information</a>
            <a href="<?= site_url('ManageTeachers')?>"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a>
            
            <a href="<?= site_url('SMS')?>" class="active"><i class="fas fa-sms"></i> SMS Notifications</a>
            <a href="<?= site_url('DataVisualization')?>"><i class="fas fa-chart-pie"></i> Data Visualization</a>
            <a href="<?= site_url('Dashboard/logout')?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?= $this->session->flashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $this->session->flashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <!-- SMS Statistics -->
        <div class="stats-grid">
            <div class="stat-card green">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($sms_stats['today'] ?? 0) ?></div>
                <div class="stat-label">SMS Sent Today</div>
            </div>

            <div class="stat-card blue">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($sms_stats['month'] ?? 0) ?></div>
                <div class="stat-label">This Month</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($sms_stats['failed_today'] ?? 0) ?></div>
                <div class="stat-label">Failed Today</div>
            </div>

            <div class="stat-card purple">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format(count($students)) ?></div>
                <div class="stat-label">Total Parents</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="section-header">
                <i class="fas fa-rocket"></i>
                <h2>Quick Actions</h2>
            </div>
            <div class="actions-grid">
                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <h3>Send Message</h3>
                    <p>Send SMS notification to individual parent or guardian</p>
                    <a href="<?= site_url('SMS/send_manual') ?>" class="btn">
                        <i class="fas fa-envelope"></i> Send Now
                    </a>
                </div>

                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3>Settings</h3>
                    <p>Configure SMS provider, notification types, and message templates</p>
                    <a href="<?= site_url('SMS/settings') ?>" class="btn">
                        <i class="fas fa-wrench"></i> Configure
                    </a>
                </div>

                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>View Logs</h3>
                    <p>Check SMS delivery history and parent notification records</p>
                    <a href="<?= site_url('SMS/view_local_logs') ?>" class="btn">
                        <i class="fas fa-list"></i> View All
                    </a>
                </div>

                <div class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <h3>Export Logs</h3>
                    <p>Download SMS logs as CSV for record keeping</p>
                    <a href="<?= site_url('SMS/export_logs') ?>" class="btn">
                        <i class="fas fa-file-csv"></i> Export
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent SMS Logs -->
        <div class="logs-section">
            <div class="section-header">
                <i class="fas fa-clock"></i>
                <h2>Recent SMS Notifications</h2>
            </div>

            <?php if(empty($recent_logs)): ?>
                <div class="no-data">
                    <i class="fas fa-inbox"></i>
                    <p>No SMS notifications sent yet.</p>
                </div>
            <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Guardian Phone</th>
                                <th>Message Preview</th>
                                <th>Status</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_logs as $log): ?>
                                <tr>
                                    <td>
                                        <?php 
                                        $student = null;
                                        foreach($students as $s) {
                                            if($s->student_id == $log->student_id) {
                                                $student = $s;
                                                break;
                                            }
                                        }
                                        echo $student ? '<strong>' . $student->first_name . ' ' . $student->last_name . '</strong>' : 'Unknown';
                                        ?>
                                    </td>
                                    <td><?= $log->phone_number ?></td>
                                    <td><?= substr($log->message, 0, 60) . (strlen($log->message) > 60 ? '...' : '') ?></td>
                                    <td>
                                        <span class="status-badge <?= $log->success ? 'success' : 'error' ?>">
                                            <?= $log->success ? '✓ Delivered' : '✗ Failed' ?>
                                        </span>
                                    </td>
                                    <td><?= date('M d, Y g:i A', strtotime($log->sent_at)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

