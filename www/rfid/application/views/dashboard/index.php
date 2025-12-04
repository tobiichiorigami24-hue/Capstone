<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard - RFID Timekeeping</title>
  
  <!-- Google Fonts: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --primary-green: #10b981;
      --primary-green-dark: #059669;
      --secondary-green: #d1fae5;
      --accent-blue: #3b82f6;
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
      margin-left: auto;
      margin-right: auto;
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
    nav a:nth-child(1) i { color: var(--accent-blue); } /* Dashboard */
    nav a:nth-child(2) i { color: var(--primary-green); } /* Student Logs */
    nav a:nth-child(3) i { color: var(--accent-orange); } /* Student Information */
    nav a:nth-child(4) i { color: var(--accent-blue); } /* Update Photos */
    nav a:nth-child(5) i { color: var(--accent-orange); } /* Reports */
    nav a:nth-child(6) i { color: var(--accent-blue); } /* SMS Notifications */
    nav a:nth-child(7) i { color: var(--accent-purple); } /* Data Visualization */
    nav a:nth-child(8) i { color: var(--accent-red); } /* Logout */

    nav a:hover i {
      color: inherit !important;
    }

    .container {
      max-width: 95%;
      margin: 0 auto;
      padding: 1.5rem;
      min-height: calc(100vh - 200px);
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

    .dashboard-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .main-card {
      background: var(--white);
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: var(--shadow-lg);
      border: 1px solid var(--gray-200);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .card-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #2E6B3D;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .stat-card {
      background: var(--white);
      padding: 1.5rem;
      border-radius: 1rem;
      box-shadow: var(--shadow);
      border: 1px solid var(--gray-200);
      transition: all 0.2s ease;
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-green), var(--accent-blue), var(--accent-orange));
    }

    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .stat-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1rem;
    }

    .stat-icon {
      width: 3rem;
      height: 3rem;
      border-radius: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: var(--white);
    }

    .stat-icon.primary { background: var(--primary-green); }
    .stat-icon.success { background: var(--accent-blue); }
    .stat-icon.warning { background: var(--accent-orange); }
    .stat-icon.danger { background: var(--accent-red); }

    .stat-content h3 {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--gray-600);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin: 0;
    }

    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      color: #2E6B3D;
      margin: 0.25rem 0;
    }

    .stat-subtitle {
      font-size: 0.75rem;
      color: var(--gray-600);
    }

    .recent-scans-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
      background: var(--white);
      border-radius: 0.75rem;
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .recent-scans-table th {
      background: #f8f9fa;
      color: var(--gray-700);
      font-weight: 600;
      padding: 1rem;
      text-align: left;
      border-bottom: 2px solid var(--gray-200);
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .recent-scans-table td {
      padding: 1rem;
      border-bottom: 1px solid var(--gray-200);
      vertical-align: middle;
    }

    .recent-scans-table tbody tr {
      transition: background-color 0.2s ease;
    }

    .recent-scans-table tbody tr:hover {
      background: #f8f9fa;
    }

    .student-avatar {
      width: 3rem;
      height: 3rem;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--gray-200);
    }

    .log-type-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      padding: 0.25rem 0.75rem;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .log-type-entry {
      background: #dcfce7;
      color: #166534;
    }

    .log-type-exit {
      background: #fee2e2;
      color: #991b1b;
    }

    .control-buttons {
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }

    .btn {
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 0.5rem;
      font-size: 0.875rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-primary {
      background: var(--primary-green);
      color: var(--white);
    }

    .btn-primary:hover {
      background: var(--primary-green-dark);
      transform: translateY(-1px);
    }

    .btn-secondary {
      background: var(--gray-200);
      color: var(--gray-700);
    }

    .btn-secondary:hover {
      background: var(--gray-300);
      transform: translateY(-1px);
    }

    .status-indicator {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.875rem;
      color: var(--gray-600);
    }

    .status-dot {
      width: 0.5rem;
      height: 0.5rem;
      border-radius: 50%;
      background: var(--gray-400);
    }

    .status-dot.checking { background: var(--accent-orange); animation: pulse 1s infinite; }
    .status-dot.updated { background: var(--primary-green); }
    .status-dot.error { background: var(--accent-red); }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }

    /* Notification styles */
    .notification {
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--white);
      color: var(--gray-800);
      padding: 1rem 1.5rem;
      border-radius: 0.75rem;
      box-shadow: var(--shadow-xl);
      z-index: 1000;
      transform: translateX(400px);
      transition: transform 0.3s ease;
      max-width: 350px;
      border-left: 4px solid var(--primary-green);
    }

    .notification.show {
      transform: translateX(0);
    }

    .notification.success {
      border-left-color: var(--primary-green);
    }

    .notification.info {
      border-left-color: var(--accent-blue);
    }

    .notification.warning {
      border-left-color: var(--accent-orange);
    }

    .notification.error {
      border-left-color: var(--accent-red);
    }

    .notification-close {
      float: right;
      cursor: pointer;
      font-weight: bold;
      margin-left: 10px;
      opacity: 0.7;
      transition: opacity 0.2s ease;
    }

    .notification-close:hover {
      opacity: 1;
    }

    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: var(--gray-600);
    }

    .empty-state i {
      font-size: 3rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }

    @media (max-width: 768px) {
      .container {
        max-width: 98%;
        padding: 1rem;
      }
      
      nav .nav-container {
        flex-wrap: nowrap;
        justify-content: center;
        gap: 0.25rem;
        overflow-x: visible;
      }
      
      nav a {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
      }

      .dashboard-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .header-content h1 {
        font-size: 1.75rem;
      }

      .logo {
        height: 5rem;
      }
    }
  </style>
</head>
<body>

<header>
  <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
  <div class="header-content">
    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
    
  </div>
</header>

<nav>
  <div class="nav-container">
    <a href="<?= site_url('Dashboard')?>" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="<?= site_url('StudentLogs')?>"><i class="fas fa-clipboard-list"></i> Student Logs</a>
    <a href="<?= site_url('StudentInfo')?>"><i class="fas fa-users"></i> Student Information</a>
    <a href="<?= site_url('ManageTeachers')?>"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a>
    
    <a href="<?= site_url('SMS')?>"><i class="fas fa-sms"></i> SMS Notifications</a>
    <a href="<?= site_url('DataVisualization')?>"><i class="fas fa-chart-pie"></i> Data Visualization</a>
    <a href="<?= site_url('Dashboard/logout')?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>

<div class="container">
  <!-- Statistics Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon primary">
          <i class="fas fa-fingerprint"></i>
        </div>
        <div class="stat-content">
          <h3>Students Tap</h3>
          <div class="stat-value" id="display-screen-count">0</div>
          <div class="stat-subtitle">Unique students tapped today</div>
        </div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon success">
          <i class="fas fa-sign-in-alt"></i>
        </div>
        <div class="stat-content">
          <h3>Entry Logs</h3>
          <div class="stat-value" id="students-logged-today">0</div>
          <div class="stat-subtitle">Students entered today</div>
        </div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon warning">
          <i class="fas fa-sign-out-alt"></i>
        </div>
        <div class="stat-content">
          <h3>Exit Logs</h3>
          <div class="stat-value" id="students-exited-today">0</div>
          <div class="stat-subtitle">Students exited today</div>
        </div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon danger">
          <i class="fas fa-shield-alt"></i>
        </div>
        <div class="stat-content">
          <h3>Visitors</h3>
          <div class="stat-value" id="unauth-attempts-today">0</div>
          <div class="stat-subtitle">Security alerts</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Dashboard Content -->
  <div class="dashboard-grid">
    <!-- System Summary Card -->
    <div class="main-card">
      <div class="card-header">
        <h2 class="card-title">
          <i class="fas fa-chart-line"></i>
          System Summary
        </h2>
      </div>
      
      <div class="status-indicator">
        <div class="status-dot" id="status-dot"></div>
        <span id="update-status">Checking for updates...</span>
        <span id="last-update-time" style="margin-left: auto; font-size: 0.75rem; color: var(--gray-500);">Last update: Never</span>
      </div>
      
      <!-- System Information -->
      <div class="system-info" style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-200);">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
          <div class="info-item">
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
              <i class="fas fa-clock" style="color: var(--accent-blue);"></i>
              <span style="font-weight: 600; color: var(--gray-700);">Server Time</span>
            </div>
            <span style="color: var(--gray-600); font-weight: 500;" id="server-time"><?= date('Y-m-d H:i:s') ?></span>
          </div>
        </div>
        
        <!-- SMS Notifications Section -->
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-200);">
          <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-sms" style="color: var(--primary-green);"></i>
            <span style="font-weight: 600; color: var(--gray-700);">SMS Notifications</span>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
            <div class="info-item">
              <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                <i class="fas fa-paper-plane" style="color: var(--accent-blue);"></i>
                <span style="font-weight: 600; color: var(--gray-700); font-size: 0.875rem;">Sent Today</span>
              </div>
              <span style="color: var(--primary-green); font-weight: 700; font-size: 1.25rem;" id="sms-sent-today">0</span>
            </div>
            <div class="info-item">
              <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                <i class="fas fa-calendar-alt" style="color: var(--accent-orange);"></i>
                <span style="font-weight: 600; color: var(--gray-700); font-size: 0.875rem;">This Month</span>
              </div>
              <span style="color: var(--accent-blue); font-weight: 700; font-size: 1.25rem;" id="sms-sent-month">0</span>
            </div>
            <div class="info-item">
              <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                <i class="fas fa-exclamation-triangle" style="color: var(--accent-red);"></i>
                <span style="font-weight: 600; color: var(--gray-700); font-size: 0.875rem;">Failed Today</span>
              </div>
              <span style="color: var(--accent-red); font-weight: 700; font-size: 1.25rem;" id="sms-failed-today">0</span>
            </div>
          </div>
        </div>
        

        <!-- Quick Actions -->
        <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--gray-200);">
          <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-bolt" style="color: var(--accent-orange);"></i>
            <span style="font-weight: 600; color: var(--gray-700);">Quick Actions</span>
          </div>
          <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
            <button class="btn btn-primary" onclick="window.location.href='<?= site_url('TopupLogs')?>'" style="font-size: 1rem; padding: 1rem 1.5rem; font-weight: 600; background: #2E6B3D; width: 100%;">
              <i class="fas fa-desktop"></i>  Display Screen
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Scans Card -->
    <div class="main-card">
      <div class="card-header">
        <h2 class="card-title">
          <i class="fas fa-history"></i>
          Recent RFID Scans
        </h2>
        <button class="btn btn-primary" onclick="fetchRealtimeUpdates()" style="background: #2E6B3D;">
          <i class="fas fa-sync-alt"></i> Refresh
        </button>
      </div>
      
      <table class="recent-scans-table" id="rfid-scan-table">
        <thead>
          <tr>
            <th><i class="fas fa-user"></i> Student</th>
            <th><i class="fas fa-graduation-cap"></i> Grade & Section</th>
            <th><i class="fas fa-tag"></i> Action</th>
            <th><i class="fas fa-clock"></i> Time</th>
          </tr>
        </thead>
        <tbody>
          <tr><td colspan="4" class="empty-state"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Visitor Registration Modal -->
<div id="visitorModal" class="modal" style="display: none;">
  <div class="modal-content" style="max-width: 500px;">
    <div class="modal-header" style="background: #2E6B3D; color: white; padding: 1.5rem; border-radius: 8px 8px 0 0;">
      <h2 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-user-plus"></i> Register Visitor RFID
      </h2>
      <span class="close" onclick="closeVisitorModal()" style="color: white; font-size: 1.5rem; font-weight: bold; cursor: pointer; position: absolute; right: 1.5rem; top: 1.5rem;">&times;</span>
    </div>
    <div class="modal-body" style="padding: 1.5rem;">
      <form id="visitorForm" onsubmit="return false;">
        <div style="margin-bottom: 1rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--gray-700);">
            Visitor Name <span style="color: var(--gray-500); font-size: 0.875rem;">(Optional)</span>
          </label>
          <input type="text" id="visitor_name" name="visitor_name" 
                 style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 1rem;"
                 placeholder="Enter visitor's full name (optional)">
        </div>
        
        <div style="margin-bottom: 1rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--gray-700);">
            RFID Code <span style="color: red;">*</span>
          </label>
          <input type="text" id="visitor_rfid" name="visitor_rfid" required 
                 style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 1rem;"
                 placeholder="Scan or enter RFID code" pattern="[0-9]+" maxlength="20">
          <small style="color: var(--gray-600); font-size: 0.875rem; display: block; margin-top: 0.25rem;">
            Numbers only
          </small>
        </div>
        
        <div style="margin-bottom: 1rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--gray-700);">
            Purpose of Visit
          </label>
          <input type="text" id="visitor_purpose" name="visitor_purpose" 
                 style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 1rem;"
                 placeholder="e.g., Meeting, Delivery, etc.">
        </div>
        
        <div style="margin-bottom: 1rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--gray-700);">
            Contact Number
          </label>
          <input type="text" id="visitor_contact" name="visitor_contact" 
                 style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: 6px; font-size: 1rem;"
                 placeholder="09XXXXXXXXX" pattern="09\d{9}" maxlength="11">
        </div>
        
        <div id="visitorFormMessage" style="margin-bottom: 1rem; padding: 0.75rem; border-radius: 6px; display: none;"></div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
          <button type="button" onclick="closeVisitorModal()" 
                  style="flex: 1; padding: 0.75rem; background: var(--gray-300); color: var(--gray-700); border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
            Cancel
          </button>
          <button type="button" id="registerVisitorBtn" onclick="registerVisitorClick()"
                  style="flex: 1; padding: 0.75rem; background: #2E6B3D; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-save"></i> Register
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Styles -->
<style>
  .modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
  }
  
  .modal-content {
    background-color: white;
    margin: 5% auto;
    border-radius: 8px;
    box-shadow: var(--shadow-xl);
    animation: modalSlideIn 0.3s ease-out;
  }
  
  @keyframes modalSlideIn {
    from {
      transform: translateY(-50px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }
  
  .modal-header {
    position: relative;
  }
  
  .close:hover {
    opacity: 0.7;
  }
</style>

<!-- Audio element for notifications -->
<audio id="notification-sound" preload="auto">
  <source src="data:audio/mpeg;base64,SUQzBAAAAAAAI1RTU0UAAAAPAAADTGF2ZjU4LjIwLjEwMAAAAAAAAAAAAAAA//tQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAWGluZwAAAA8AAAACAAAFbgBtbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1tbW1t//////////////////////////////////////////////////////////////////8AAAAATGF2YzU4LjM1AAAAAAAAAAAAAAAAJAYAAAAAAAAABW4A" type="audio/mpeg">
</audio>

<!-- Fallback audio element -->
<audio id="fallback-sound" preload="auto">
  <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT" type="audio/wav">
</audio>

<script>
// Real-time update variables
let lastCheckTime = new Date().toISOString();
let isUpdating = false;
// Removed entry/exit tracking variables

// Audio context for generating notification sounds
// Audio notifications removed
let audioContext = null;
let soundEnabled = false;

// Base URL for images
const BASE_URL = '<?= base_url() ?>';
const UPLOADS_PATH = 'uploads/students/';

// Initialize audio context
function initAudioContext() {
  try {
    if (typeof AudioContext !== 'undefined' || typeof webkitAudioContext !== 'undefined') {
      audioContext = new (AudioContext || webkitAudioContext)();
    }
  } catch (e) {
    console.log('Audio context not supported:', e);
  }
}

// Function to test sound
// testSound removed

// Function to toggle sound on/off
// toggleSound removed

// Function to play notification sound
function playNotificationSound() {
  if (!soundEnabled) return;
  
  // Try Web Audio API first (most reliable)
  if (audioContext) {
    try {
      // Resume audio context if suspended (required by some browsers)
      if (audioContext.state === 'suspended') {
        audioContext.resume();
      }
      
      const oscillator = audioContext.createOscillator();
      const gainNode = audioContext.createGain();
      
      oscillator.connect(gainNode);
      gainNode.connect(audioContext.destination);
      
      // Create a pleasant notification sound (two-tone beep)
      oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
      oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.1);
      oscillator.frequency.setValueAtTime(800, audioContext.currentTime + 0.2);
      
      gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
      gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
      
      oscillator.start(audioContext.currentTime);
      oscillator.stop(audioContext.currentTime + 0.3);
      
      return;
    } catch (e) {
      console.log('Web Audio API failed:', e);
    }
  }
  
  // Fallback: Create audio using data URL
  try {
    const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
    audio.volume = 0.3;
    audio.play().catch(e => {
      console.log('Dynamic audio failed:', e);
      
      // Final fallback: Try existing audio elements
      const existingAudio = document.getElementById('notification-sound');
      if (existingAudio) {
        existingAudio.volume = 0.3;
        existingAudio.currentTime = 0;
        existingAudio.play().catch(e2 => {
          console.log('All audio methods failed:', e2);
          showNotification('🔇 Sound not available - check browser settings', 'warning', 3000);
        });
      }
    });
  } catch (e) {
    console.log('Audio creation failed:', e);
  }
}

// Function to update the recent scans table
function updateRecentScansTable(data) {
  const tbody = document.querySelector('#rfid-scan-table tbody');
  tbody.innerHTML = '';
  if (!data || data.length === 0) {
    tbody.innerHTML = '<tr><td colspan="4" class="empty-state"><i class="fas fa-inbox"></i><br>No recent scans</td></tr>';
    return;
  }
  
  data.forEach(scan => {
    // Debug: Log the scan data to console
    console.log('Scan data:', scan);
    
    // Build image HTML
    let img = '';
    if (scan.student_image && scan.student_image !== '' && scan.student_image !== 'null') {
      const imageUrl = BASE_URL + UPLOADS_PATH + scan.student_image;
      console.log('Image URL:', imageUrl);
      img = `<img src="${imageUrl}" alt="Student" class="student-avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
             <div class="student-avatar" style="background: var(--gray-200); display: none; align-items: center; justify-content: center;"><i class="fas fa-user"></i></div>`;
    } else {
      console.log('No student image found for:', scan.first_name, scan.last_name);
      img = '<div class="student-avatar" style="background: var(--gray-200); display: flex; align-items: center; justify-content: center;"><i class="fas fa-user"></i></div>';
    }
    
    const name = (scan.first_name || '') + ' ' + (scan.last_name || '');
    const gradeAndSection = (scan.grade || '') + (scan.section ? ' - ' + scan.section : '');
    
    // Determine action type and badge styling
    const action = scan.action || scan.log_type || 'entry';
    let actionBadge = '';
    if (action === 'entry') {
      actionBadge = '<span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.75rem; background: #D1FAE5; color: #065F46; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;"><i class="fas fa-sign-in-alt"></i> Entry</span>';
    } else if (action === 'exit') {
      actionBadge = '<span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.75rem; background: #FEE2E2; color: #991B1B; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;"><i class="fas fa-sign-out-alt"></i> Exit</span>';
    } else if (action === 're-entry') {
      actionBadge = '<span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.75rem; background: #DBEAFE; color: #1E40AF; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;"><i class="fas fa-redo"></i> Re-entry</span>';
    } else {
      actionBadge = '<span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.75rem; background: #F3F4F6; color: #6B7280; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">Unknown</span>';
    }
    
    // Format time - use log_time, topup_time, or exit_time depending on what's available
    let timeStr = '';
    if (scan.log_time) {
      const time = new Date(scan.log_time);
      timeStr = time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
    } else if (scan.topup_time) {
      const time = new Date(scan.topup_time);
      timeStr = time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
    } else if (scan.exit_time) {
      const time = new Date(scan.exit_time);
      timeStr = time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
    }
    
    // Display screen - show student info, action, and time
    tbody.innerHTML += `<tr>
      <td>
        <div style="display: flex; align-items: center; gap: 0.75rem;">
          ${img}
          <div>
            <div style="font-weight: 600; color: var(--gray-800);">${name}</div>
          </div>
        </div>
      </td>
      <td style="color: var(--gray-600);">${gradeAndSection}</td>
      <td>${actionBadge}</td>
      <td style="color: var(--gray-600); font-size: 0.875rem; font-weight: 500;">
        <i class="fas fa-clock" style="margin-right: 0.5rem; color: var(--accent-blue);"></i>${timeStr || 'N/A'}
      </td>
    </tr>`;
  });
}

// Function to show notification
function showNotification(message, type = 'success', duration = 5000) {
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.innerHTML = `
    <span class="notification-close" onclick="this.parentElement.remove()">&times;</span>
    ${message}
  `;
  
  document.body.appendChild(notification);
  
  // Play notification sound
  playNotificationSound();
  
  // Show notification
  setTimeout(() => {
    notification.classList.add('show');
  }, 100);
  
  // Auto remove after duration
  setTimeout(() => {
    notification.classList.remove('show');
    setTimeout(() => {
      if (notification.parentElement) {
        notification.remove();
      }
    }, 300);
  }, duration);
}

// Function to update summary stats
function updateSummaryStats(data) {
  // Update unique students tapped count
  const uniqueTapped = data.unique_students_tapped || data.total_scans || 0;
  document.getElementById('display-screen-count').textContent = uniqueTapped;
  
  // Update entry logs count
  const entryLogs = data.students_logged || 0;
  document.getElementById('students-logged-today').textContent = entryLogs;
  
  // Update exit logs count
  const exitLogs = data.students_exited || 0;
  document.getElementById('students-exited-today').textContent = exitLogs;
  
  // Update SMS statistics
  if (data.sms_stats) {
    const smsTodayElement = document.getElementById('sms-sent-today');
    const smsMonthElement = document.getElementById('sms-sent-month');
    const smsFailedElement = document.getElementById('sms-failed-today');
    
    if (smsTodayElement) {
      smsTodayElement.textContent = data.sms_stats.today || 0;
    }
    if (smsMonthElement) {
      smsMonthElement.textContent = data.sms_stats.month || 0;
    }
    if (smsFailedElement) {
      smsFailedElement.textContent = data.sms_stats.failed_today || 0;
    }
  }
}

// Function to update status indicator
function updateStatusIndicator(status, message) {
  const statusElement = document.getElementById('update-status'); 
  const timeElement = document.getElementById('last-update-time');
  const statusDot = document.getElementById('status-dot');
  
  if (statusElement) {
    statusElement.textContent = message;
  }
  
  if (statusDot) {
    statusDot.className = `status-dot ${status}`;
  }
  
  if (timeElement && status === 'updated') {
    const now = new Date();
    timeElement.textContent = `Last update: ${now.toLocaleTimeString()}`;
  }
}

// Function to check for new entries
function checkForNewEntries() {
  if (isUpdating) return;
  
  updateStatusIndicator('checking', 'Checking for updates...');
  
  fetch(`<?= base_url('index.php/Dashboard/check_new_entries') ?>?last_check=${encodeURIComponent(lastCheckTime)}`)
    .then(res => res.json())
    .then(data => {
      if (data.has_changes) {
        // New entries detected, fetch full update
        updateStatusIndicator('checking', 'New entries detected! Updating...');
        fetchRealtimeUpdates();
      } else {
        updateStatusIndicator('updated', 'Up to date');
        setTimeout(() => {
          updateStatusIndicator('checking', 'Checking for updates...');
        }, 2000);
      }
      lastCheckTime = data.current_time;
    })
    .catch(error => {
      console.error('Error checking for new entries:', error);
      updateStatusIndicator('error', 'Connection error');
    });
}

// Function to fetch real-time updates
// Visitor Registration Modal Functions
function openVisitorModal() {
  document.getElementById('visitorModal').style.display = 'block';
  document.getElementById('visitorForm').reset();
  document.getElementById('visitorFormMessage').style.display = 'none';
  
  // Prevent Enter key from doing anything in the form
  const visitorForm = document.getElementById('visitorForm');
  const allInputs = visitorForm.querySelectorAll('input');
  
  allInputs.forEach(input => {
    input.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.keyCode === 13) {
        e.preventDefault();
        e.stopPropagation();
        return false;
      }
    }, true);
  });
  
  document.getElementById('visitor_rfid').focus();
}

function closeVisitorModal() {
  document.getElementById('visitorModal').style.display = 'none';
  document.getElementById('visitorForm').reset();
  document.getElementById('visitorFormMessage').style.display = 'none';
  
  // Reset button state
  const registerBtn = document.getElementById('registerVisitorBtn');
  if (registerBtn) {
    registerBtn.disabled = false;
    registerBtn.innerHTML = '<i class="fas fa-save"></i> Register';
  }
}

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById('visitorModal');
  if (event.target == modal) {
    closeVisitorModal();
  }
}

// Register Visitor Function - Only called by button click
function registerVisitorClick() {
  const formData = {
    visitor_name: document.getElementById('visitor_name').value.trim(),
    visitor_rfid: document.getElementById('visitor_rfid').value.trim(),
    visitor_purpose: document.getElementById('visitor_purpose').value.trim(),
    visitor_contact: document.getElementById('visitor_contact').value.trim()
  };
  
  // Validate RFID code (numbers only)
  if (!/^\d+$/.test(formData.visitor_rfid)) {
    showVisitorMessage('RFID code must contain numbers only.', 'error');
    return;
  }
  
  if (!formData.visitor_rfid) {
    showVisitorMessage('RFID code is required.', 'error');
    return;
  }
  
  // Show loading state
  const submitBtn = document.getElementById('registerVisitorBtn');
  const originalText = submitBtn.innerHTML;
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
  
  // Clear any previous messages
  document.getElementById('visitorFormMessage').style.display = 'none';
  
  // Send AJAX request
  fetch('<?= site_url("Dashboard/register_visitor") ?>', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: JSON.stringify(formData)
  })
  .then(async response => {
    const text = await response.text();
    if (!response.ok) {
      let errorMsg = `HTTP error! status: ${response.status}`;
      try {
        const json = JSON.parse(text);
        errorMsg = json.error || errorMsg;
      } catch (e) {
        console.error('Response text:', text);
        errorMsg = text || errorMsg;
      }
      throw new Error(errorMsg);
    }
    return JSON.parse(text);
  })
  .then(data => {
    if (data.success) {
      showVisitorMessage(data.message || 'Visitor registered successfully!', 'success');
      setTimeout(() => {
        closeVisitorModal();
        // Refresh dashboard stats
        if (typeof fetchRealtimeUpdates === 'function') {
          fetchRealtimeUpdates();
        }
      }, 1500);
    } else {
      showVisitorMessage(data.error || 'Failed to register visitor. Please try again.', 'error');
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showVisitorMessage('An error occurred: ' + error.message, 'error');
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalText;
  });
}

function showVisitorMessage(message, type) {
  const messageDiv = document.getElementById('visitorFormMessage');
  messageDiv.style.display = 'block';
  messageDiv.textContent = message;
  messageDiv.style.backgroundColor = type === 'success' ? '#D1FAE5' : '#FEE2E2';
  messageDiv.style.color = type === 'success' ? '#065F46' : '#991B1B';
  messageDiv.style.border = `1px solid ${type === 'success' ? '#10B981' : '#EF4444'}`;
}

function fetchRealtimeUpdates() {
  if (isUpdating) return;
  
  isUpdating = true;
  updateStatusIndicator('checking', 'Fetching latest data...');
  
  fetch('<?= base_url('index.php/Dashboard/get_realtime_updates') ?>')
    .then(res => res.json())
    .then(data => {
      updateSummaryStats(data);
      updateRecentScansTable(data.recent_scans);
      lastCheckTime = data.timestamp;
      
      // Add visual feedback for new entries
      if (data.recent_scans && data.recent_scans.length > 0) {
        highlightNewEntries();
        updateStatusIndicator('updated', 'Updated with new entries!');
      } else {
        updateStatusIndicator('updated', 'Data updated');
      }
      
      // Reset status after 3 seconds
      setTimeout(() => {
        updateStatusIndicator('checking', 'Checking for updates...');
      }, 3000);
    })
    .catch(error => {
      console.error('Error fetching real-time updates:', error);
      updateStatusIndicator('error', 'Update failed');
    })
    .finally(() => {
      isUpdating = false;
    });
}

// Function to highlight new entries
function highlightNewEntries() {
  const table = document.getElementById('rfid-scan-table');
  const rows = table.querySelectorAll('tbody tr');
  
  if (rows.length > 0) {
    // Highlight the first row (newest entry)
    rows[0].style.backgroundColor = '#e8f5e8';
    rows[0].style.transition = 'background-color 0.5s ease';
    
    // Remove highlight after 3 seconds
    setTimeout(() => {
      rows[0].style.backgroundColor = '';
    }, 3000);
  }
}

// Initialize real-time updates
function initializeRealtimeUpdates() {
  // Initialize audio context
  initAudioContext();
  
  // Initial load
  fetchRealtimeUpdates();
  
  // Check for new entries every 2 seconds
  setInterval(checkForNewEntries, 2000);
  
  // Fallback: full refresh every 30 seconds
  setInterval(fetchRealtimeUpdates, 30000);
  
  // Show welcome notification
  setTimeout(() => {
    showNotification('🚀 Real-time updates enabled! The dashboard will automatically refresh when new students log in.', 'info', 8000);
  }, 2000);
}

// Handle page visibility changes
document.addEventListener('visibilitychange', function() {
  if (!document.hidden) {
    // Page became visible again, refresh data
    fetchRealtimeUpdates();
    showNotification('🔄 Dashboard refreshed - checking for missed updates', 'info', 3000);
  }
});

// Function to update server time
function updateServerTime() {
  const serverTimeElement = document.getElementById('server-time');
  if (serverTimeElement) {
    const now = new Date();
    serverTimeElement.textContent = now.toLocaleString();
  }
}

// Start real-time updates when page loads
document.addEventListener('DOMContentLoaded', function() {
  initializeRealtimeUpdates();
  
  // Update server time every second
  setInterval(updateServerTime, 1000);
  updateServerTime(); // Initial update
});

// Also start immediately if DOM is already loaded
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeRealtimeUpdates);
} else {
  initializeRealtimeUpdates();
}
</script>

</body>
</html>