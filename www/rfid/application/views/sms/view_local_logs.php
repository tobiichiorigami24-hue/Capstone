<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMS Logs - Holy Family Academy</title>
  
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

    /* Filters Card */
    .filters-card {
      background: var(--white);
      padding: 2rem;
      border-radius: 16px;
      box-shadow: var(--shadow-lg);
      margin-bottom: 1.5rem;
      border: 1px solid var(--gray-200);
    }

    .filters-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 15px;
    }

    .filter-group {
      display: flex;
      flex-direction: column;
    }

    .filter-group label {
      font-size: 0.9rem;
      color: #666;
      margin-bottom: 8px;
      font-weight: 500;
    }

    .filter-group select,
    .filter-group input {
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.3s;
    }

    .filter-group select:focus,
    .filter-group input:focus {
      outline: none;
      border-color: #2e8b57;
    }

    .filter-actions {
      display: flex;
      flex-direction: row;
      gap: 10px;
      justify-content: flex-end;
      flex-wrap: wrap;
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }

    .btn-primary {
      background: var(--primary-green);
      color: var(--white);
    }

    .btn-primary:hover {
      background: var(--primary-green-dark);
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    .btn-secondary {
      background: var(--gray-600);
      color: var(--white);
    }

    .btn-secondary:hover {
      background: var(--gray-700);
    }

    .btn-success {
      background: var(--primary-green);
      color: var(--white);
    }

    .btn-success:hover {
      background: var(--primary-green-dark);
    }

    /* Logs Table */
    .logs-card {
      background: var(--white);
      padding: 2rem;
      border-radius: 16px;
      box-shadow: var(--shadow-lg);
      border: 1px solid var(--gray-200);
    }

    .logs-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 15px;
    }

    .logs-header h2 {
      color: #2e8b57;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .table-container {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background: #f8f9fa;
    }

    th {
      padding: 15px;
      text-align: left;
      font-weight: 600;
      color: #333;
      border-bottom: 2px solid #dee2e6;
    }

    td {
      padding: 15px;
      border-bottom: 1px solid #dee2e6;
    }

    tbody tr:hover {
      background: #f8f9fa;
    }

    .status-badge {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-block;
    }

    .status-badge.success {
      background: #d4edda;
      color: #155724;
    }

    .status-badge.failed {
      background: #f8d7da;
      color: #721c24;
    }

    .status-badge.warning {
      background: #fff3cd;
      color: #856404;
    }

    .message-preview {
      max-width: 300px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .message-full {
      max-width: 400px;
      word-wrap: break-word;
      white-space: normal;
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #999;
    }

    .empty-state i {
      font-size: 4rem;
      margin-bottom: 20px;
      opacity: 0.5;
    }

    .loading {
      text-align: center;
      padding: 40px;
      color: #666;
    }

    .loading i {
      font-size: 2rem;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .pagination {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 20px;
    }

    .pagination button {
      padding: 8px 16px;
      border: 1px solid #ddd;
      background: white;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .pagination button:hover:not(:disabled) {
      background: #2e8b57;
      color: white;
      border-color: #2e8b57;
    }

    .pagination button:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .badge {
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 0.75rem;
      font-weight: 600;
    }

    .badge-primary {
      background: #e7f3ff;
      color: #0066cc;
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
      background-color: var(--white);
      margin: 2% auto;
      padding: 0;
      border-radius: 16px;
      width: 95%;
      max-width: 1400px;
      max-height: 90vh;
      box-shadow: var(--shadow-xl);
      display: flex;
      flex-direction: column;
    }

    .modal-header {
      padding: 1.5rem 2rem;
      background: #2e8b57;
      color: var(--white);
      border-radius: 16px 16px 0 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h2 {
      margin: 0;
      color: var(--white);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .close-modal {
      color: var(--white);
      font-size: 2rem;
      font-weight: bold;
      cursor: pointer;
      background: none;
      border: none;
      padding: 0;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: background 0.3s;
    }

    .close-modal:hover {
      background: rgba(255,255,255,0.2);
    }

    .modal-body {
      padding: 2rem;
      overflow-y: auto;
      flex: 1;
    }

    .load-more-container {
      text-align: center;
      margin-top: 20px;
      padding: 20px;
    }

    .view-all-btn {
      margin-top: 15px;
    }

    @media (max-width: 768px) {
      .filters-grid {
        grid-template-columns: 1fr;
      }
      
      .filter-actions {
        justify-content: stretch;
      }
      
      .filter-actions .btn {
        flex: 1;
        min-width: 120px;
      }
      
      .table-container {
        font-size: 0.9rem;
      }
      
      th, td {
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="header-content">
      <h1><i class="fas fa-list-alt"></i> SMS Logs</h1>
      <p>Comprehensive SMS notification tracking and analytics</p>
    </div>
  </header>

  <nav>
    <div class="nav-container">
      <a href="<?= site_url('SMS') ?>"><i class="fas fa-home"></i> SMS Dashboard</a>
      <a href="<?= site_url('SMS/send_manual') ?>"><i class="fas fa-paper-plane"></i> Send Manual</a>
      <a href="<?= site_url('SMS/settings') ?>"><i class="fas fa-cog"></i> Settings</a>
      <a href="<?= site_url('SMS/view_local_logs') ?>" class="active"><i class="fas fa-list"></i> SMS Logs</a>
      <a href="<?= site_url('Dashboard') ?>"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>
  </nav>

  <div class="container">
    <!-- Statistics Cards -->
    <div class="stats-grid">
      <div class="stat-card green">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-envelope"></i>
          </div>
        </div>
        <div class="stat-value" id="stat-total">-</div>
        <div class="stat-label">Total Messages</div>
      </div>
      <div class="stat-card green">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
          </div>
        </div>
        <div class="stat-value" id="stat-sent">-</div>
        <div class="stat-label">Sent Successfully</div>
      </div>
      <div class="stat-card orange">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-times-circle"></i>
          </div>
        </div>
        <div class="stat-value" id="stat-failed">-</div>
        <div class="stat-label">Failed</div>
      </div>
      <div class="stat-card blue">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-percentage"></i>
          </div>
        </div>
        <div class="stat-value" id="stat-rate">-</div>
        <div class="stat-label">Success Rate</div>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
      <h2 style="margin-bottom: 20px; color: #2e8b57;">
        <i class="fas fa-filter"></i> Filter Logs
      </h2>
      
      <div class="filters-grid">
        <div class="filter-group">
          <label><i class="fas fa-calendar"></i> Time Period</label>
          <select id="filter-period">
            <option value="all" selected>All Time</option>
            <option value="day">Today</option>
            <option value="week">Last 7 Days</option>
            <option value="month">This Month</option>
          </select>
        </div>

        <div class="filter-group">
          <label><i class="fas fa-check-circle"></i> Status</label>
          <select id="filter-status">
            <option value="all">All Status</option>
            <option value="success">Sent Successfully</option>
            <option value="failed">Failed</option>
          </select>
        </div>

        <div class="filter-group">
          <label><i class="fas fa-layer-group"></i> Grade Level</label>
          <select id="filter-grade-level">
            <option value="">All Grade Levels</option>
            <?php foreach($grade_levels as $gl): ?>
              <option value="<?= html_escape($gl->grade_level) ?>"><?= html_escape($gl->grade_level) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="filter-group">
          <label><i class="fas fa-book"></i> Grade</label>
          <select id="filter-grade">
            <option value="">All Grades</option>
            <?php foreach($grades as $g): ?>
              <option value="<?= html_escape($g->grade) ?>"><?= html_escape($g->grade) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="filter-group">
          <label><i class="fas fa-users"></i> Section</label>
          <select id="filter-section">
            <option value="">All Sections</option>
            <?php foreach($sections as $s): ?>
              <option value="<?= html_escape($s->section) ?>"><?= html_escape($s->section) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="filter-actions">
        <button class="btn btn-primary" onclick="applyFilters()">
          <i class="fas fa-search"></i> Apply Filters
        </button>
        <button class="btn btn-secondary" onclick="clearFilters()">
          <i class="fas fa-times"></i> Clear All
        </button>
        <button class="btn btn-success" onclick="exportLogs()">
          <i class="fas fa-download"></i> Export CSV
        </button>
        <button class="btn btn-secondary" onclick="refreshLogs()">
          <i class="fas fa-sync-alt"></i> Refresh
        </button>
      </div>
    </div>

    <!-- Tabs for Single and Bulk SMS Logs -->
    <div class="logs-card" style="margin-top: 25px;">
      <div style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #dee2e6;">
        <button class="btn btn-primary" id="tab-single" onclick="switchLogTab('single')" style="border-radius: 6px 6px 0 0; margin-bottom: -2px;">
          <i class="fas fa-user"></i> Single SMS Logs
        </button>
        <button class="btn btn-secondary" id="tab-bulk" onclick="switchLogTab('bulk')" style="border-radius: 6px 6px 0 0; margin-bottom: -2px;">
          <i class="fas fa-users"></i> Bulk SMS Logs
        </button>
      </div>

      <!-- Single SMS Logs Tab -->
      <div id="single-logs-tab">
        <div class="logs-header">
          <h2>
            <i class="fas fa-table"></i> 
            Single SMS Logs 
            <span class="badge badge-primary" id="logs-count">0</span>
          </h2>
        </div>

        <div id="loading-indicator" class="loading" style="display: none;">
          <i class="fas fa-spinner"></i>
          <p>Loading logs...</p>
        </div>

        <div id="logs-container">
          <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>No logs to display</h3>
            <p>Apply filters to view SMS logs</p>
          </div>
        </div>

        <div id="load-more-container" class="load-more-container" style="display: none;">
          <button class="btn btn-primary" onclick="loadMoreLogs()">
            <i class="fas fa-arrow-down"></i> Load More
          </button>
        </div>

        <div id="view-all-btn-container" class="view-all-btn" style="text-align: center; margin-top: 15px; display: none;">
          <button class="btn btn-success" onclick="openViewAllModal()">
            <i class="fas fa-list"></i> View All Single SMS Logs
          </button>
        </div>
      </div>

      <!-- Bulk SMS Logs Tab -->
      <div id="bulk-logs-tab" style="display: none;">
        <?php if(!$bulk_logs_enabled): ?>
          <div class="empty-state" style="padding: 40px;">
            <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i>
            <h3>Bulk SMS Logs Not Available</h3>
            <p>Please run the SQL script <code>bulk_sms_logs_table.sql</code> to enable bulk SMS logging.</p>
            <p style="margin-top: 15px; font-size: 0.9rem; color: #666;">
              Future bulk SMS sends will be tracked with filter criteria once the table is created.
            </p>
          </div>
        <?php else: ?>
          <div class="logs-header">
            <h2>
              <i class="fas fa-users"></i> 
              Bulk SMS Logs 
              <span class="badge badge-primary" id="bulk-logs-count">0</span>
            </h2>
          </div>

          <div id="bulk-loading-indicator" class="loading" style="display: none;">
            <i class="fas fa-spinner"></i>
            <p>Loading bulk logs...</p>
          </div>

          <div id="bulk-logs-container">
            <div class="empty-state">
              <i class="fas fa-inbox"></i>
              <h3>No bulk logs to display</h3>
              <p>Apply filters to view bulk SMS logs</p>
            </div>
          </div>

          <div id="bulk-load-more-container" class="load-more-container" style="display: none;">
            <button class="btn btn-primary" onclick="loadMoreBulkLogs()">
              <i class="fas fa-arrow-down"></i> Load More
            </button>
          </div>

          <div id="view-all-bulk-btn-container" class="view-all-btn" style="text-align: center; margin-top: 15px; display: none;">
            <button class="btn btn-success" onclick="openViewAllBulkModal()">
              <i class="fas fa-list"></i> View All Bulk SMS Logs
            </button>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Modal for View All Single SMS Logs -->
  <div id="viewAllModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>
          <i class="fas fa-list"></i> 
          All Single SMS Logs 
          <span class="badge badge-primary" id="modal-logs-count">0</span>
        </h2>
        <button class="close-modal" onclick="closeViewAllModal()">&times;</button>
      </div>
      <div class="modal-body">
        <div id="modal-loading-indicator" class="loading" style="display: none;">
          <i class="fas fa-spinner"></i>
          <p>Loading all logs...</p>
        </div>
        <div id="modal-logs-container">
          <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>No logs to display</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for View All Bulk SMS Logs -->
  <div id="viewAllBulkModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>
          <i class="fas fa-users"></i> 
          All Bulk SMS Logs 
          <span class="badge badge-primary" id="modal-bulk-logs-count">0</span>
        </h2>
        <button class="close-modal" onclick="closeViewAllBulkModal()">&times;</button>
      </div>
      <div class="modal-body">
        <div id="modal-bulk-loading-indicator" class="loading" style="display: none;">
          <i class="fas fa-spinner"></i>
          <p>Loading all bulk logs...</p>
        </div>
        <div id="modal-bulk-logs-container">
          <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>No bulk logs to display</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    let currentFilters = {
      period: 'all', // Changed default to 'all' to show all logs
      status: 'all',
      grade_level: '',
      grade: '',
      section: ''
    };

    let allLogs = [];
    let displayedCount = 0;
    let allBulkLogs = [];
    let displayedBulkCount = 0;
    const LOGS_PER_PAGE = 10;

    // Load logs on page load
    document.addEventListener('DOMContentLoaded', function() {
      applyFilters();
    });

    function applyFilters() {
      currentFilters = {
        period: document.getElementById('filter-period').value,
        status: document.getElementById('filter-status').value,
        grade_level: document.getElementById('filter-grade-level').value,
        grade: document.getElementById('filter-grade').value,
        section: document.getElementById('filter-section').value
      };

      loadLogs();
    }

    function clearFilters() {
      document.getElementById('filter-period').value = 'day';
      document.getElementById('filter-status').value = 'all';
      document.getElementById('filter-grade-level').value = '';
      document.getElementById('filter-grade').value = '';
      document.getElementById('filter-section').value = '';
      
      applyFilters();
    }

    function refreshLogs() {
      loadLogs();
    }

    function loadLogs() {
      const loadingIndicator = document.getElementById('loading-indicator');
      const logsContainer = document.getElementById('logs-container');
      const loadMoreContainer = document.getElementById('load-more-container');
      
      loadingIndicator.style.display = 'block';
      logsContainer.innerHTML = '';
      loadMoreContainer.style.display = 'none';
      displayedCount = 0;

      // Build query string
      const params = new URLSearchParams(currentFilters);
      
      fetch('<?= site_url('SMS/get_filtered_logs') ?>?' + params.toString())
        .then(response => response.json())
        .then(data => {
          loadingIndicator.style.display = 'none';
          
          if (data.success && data.logs.length > 0) {
            allLogs = data.logs;
            displayedCount = Math.min(LOGS_PER_PAGE, allLogs.length);
            
            // Display only first 10 logs
            displayLogs(allLogs.slice(0, displayedCount));
            updateStatistics(data.stats);
            document.getElementById('logs-count').textContent = data.count;
            
            // Show Load More button if there are more logs
            if (allLogs.length > displayedCount) {
              loadMoreContainer.style.display = 'block';
            }
            
            // Show View All button
            document.getElementById('view-all-btn-container').style.display = 'block';
          } else {
            logsContainer.innerHTML = `
              <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No logs found</h3>
                <p>Try adjusting your filters</p>
              </div>
            `;
            updateStatistics({total: 0, sent: 0, failed: 0, success_rate: 0});
            document.getElementById('logs-count').textContent = '0';
            allLogs = [];
            document.getElementById('view-all-btn-container').style.display = 'none';
          }
        })
        .catch(error => {
          loadingIndicator.style.display = 'none';
          logsContainer.innerHTML = `
            <div class="empty-state">
              <i class="fas fa-exclamation-triangle"></i>
              <h3>Error loading logs</h3>
              <p>${error.message}</p>
            </div>
          `;
          allLogs = [];
          document.getElementById('view-all-btn-container').style.display = 'none';
        });
    }

    function loadMoreLogs() {
      const logsContainer = document.getElementById('logs-container');
      const loadMoreContainer = document.getElementById('load-more-container');
      
      // Load next 10 logs
      const nextBatch = allLogs.slice(displayedCount, displayedCount + LOGS_PER_PAGE);
      displayedCount += nextBatch.length;
      
      // Append to existing table
      const tableBody = logsContainer.querySelector('tbody');
      if (tableBody) {
        nextBatch.forEach(log => {
          const statusClass = log.success ? 'success' : 'failed';
          const statusText = log.success ? 'Sent' : 'Failed';
          const messagePreview = log.message.length > 50 
            ? log.message.substring(0, 50) + '...' 
            : log.message;

          const row = document.createElement('tr');
          row.innerHTML = `
            <td>#${log.id}</td>
            <td><strong>${log.student_name || 'N/A'}</strong></td>
            <td>
              <span class="badge badge-primary">
                ${log.grade || 'N/A'}-${log.section || 'N/A'}
              </span>
              <br>
              <small style="color: #666;">${log.grade_level || 'N/A'}</small>
            </td>
            <td>${log.phone_number}</td>
            <td class="message-preview" title="${log.message}">${messagePreview}</td>
            <td>
              <span class="status-badge ${statusClass}">
                ${statusText}
              </span>
              ${!log.success && log.error_message ? `<br><small style="color: #dc3545;" title="${log.error_message}">${log.error_message.substring(0, 30)}...</small>` : ''}
            </td>
            <td>${log.sent_at_formatted}</td>
            <td><span class="badge badge-primary">${log.provider}</span></td>
          `;
          tableBody.appendChild(row);
        });
      }
      
      // Hide Load More button if all logs are displayed
      if (displayedCount >= allLogs.length) {
        loadMoreContainer.style.display = 'none';
      }
    }

    function displayLogs(logs) {
      const container = document.getElementById('logs-container');
      
      let html = `
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Grade/Section</th>
                <th>Phone Number</th>
                <th>Message</th>
                <th>Status</th>
                <th>Sent At</th>
                <th>Provider</th>
              </tr>
            </thead>
            <tbody>
      `;

      logs.forEach(log => {
        const statusClass = log.success ? 'success' : 'failed';
        const statusText = log.success ? 'Sent' : 'Failed';
        const messagePreview = log.message.length > 50 
          ? log.message.substring(0, 50) + '...' 
          : log.message;

        html += `
          <tr>
            <td>#${log.id}</td>
            <td><strong>${log.student_name || 'N/A'}</strong></td>
            <td>
              <span class="badge badge-primary">
                ${log.grade || 'N/A'}-${log.section || 'N/A'}
              </span>
              <br>
              <small style="color: #666;">${log.grade_level || 'N/A'}</small>
            </td>
            <td>${log.phone_number}</td>
            <td class="message-preview" title="${log.message}">${messagePreview}</td>
            <td>
              <span class="status-badge ${statusClass}">
                ${statusText}
              </span>
              ${!log.success && log.error_message ? `<br><small style="color: #dc3545;" title="${log.error_message}">${log.error_message.substring(0, 30)}...</small>` : ''}
            </td>
            <td>${log.sent_at_formatted}</td>
            <td><span class="badge badge-primary">${log.provider}</span></td>
          </tr>
        `;
      });

      html += `
            </tbody>
          </table>
        </div>
      `;

      container.innerHTML = html;
    }

    function updateStatistics(stats) {
      document.getElementById('stat-total').textContent = stats.total || 0;
      document.getElementById('stat-sent').textContent = stats.sent || 0;
      document.getElementById('stat-failed').textContent = stats.failed || 0;
      document.getElementById('stat-rate').textContent = (stats.success_rate || 0) + '%';
    }

    function exportLogs() {
      const params = new URLSearchParams(currentFilters);
      window.location.href = '<?= site_url('SMS/export_logs') ?>?' + params.toString();
    }

    // Modal functions
    function openViewAllModal() {
      const modal = document.getElementById('viewAllModal');
      const modalContainer = document.getElementById('modal-logs-container');
      const modalLoading = document.getElementById('modal-loading-indicator');
      
      modal.style.display = 'block';
      modalLoading.style.display = 'block';
      modalContainer.innerHTML = '';

      // Build query string
      const params = new URLSearchParams(currentFilters);
      
      fetch('<?= site_url('SMS/get_filtered_logs') ?>?' + params.toString())
        .then(response => response.json())
        .then(data => {
          modalLoading.style.display = 'none';
          
          if (data.success && data.logs.length > 0) {
            displayModalLogs(data.logs);
            document.getElementById('modal-logs-count').textContent = data.count;
          } else {
            modalContainer.innerHTML = `
              <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No logs found</h3>
                <p>Try adjusting your filters</p>
              </div>
            `;
            document.getElementById('modal-logs-count').textContent = '0';
          }
        })
        .catch(error => {
          modalLoading.style.display = 'none';
          modalContainer.innerHTML = `
            <div class="empty-state">
              <i class="fas fa-exclamation-triangle"></i>
              <h3>Error loading logs</h3>
              <p>${error.message}</p>
            </div>
          `;
        });
    }

    function closeViewAllModal() {
      document.getElementById('viewAllModal').style.display = 'none';
    }

    function displayModalLogs(logs) {
      const container = document.getElementById('modal-logs-container');
      
      let html = `
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Grade/Section</th>
                <th>Phone Number</th>
                <th>Message</th>
                <th>Status</th>
                <th>Sent At</th>
                <th>Provider</th>
              </tr>
            </thead>
            <tbody>
      `;

      logs.forEach(log => {
        const statusClass = log.success ? 'success' : 'failed';
        const statusText = log.success ? 'Sent' : 'Failed';
        const messagePreview = log.message.length > 50 
          ? log.message.substring(0, 50) + '...' 
          : log.message;

        html += `
          <tr>
            <td>#${log.id}</td>
            <td><strong>${log.student_name || 'N/A'}</strong></td>
            <td>
              <span class="badge badge-primary">
                ${log.grade || 'N/A'}-${log.section || 'N/A'}
              </span>
              <br>
              <small style="color: #666;">${log.grade_level || 'N/A'}</small>
            </td>
            <td>${log.phone_number}</td>
            <td class="message-preview" title="${log.message}">${messagePreview}</td>
            <td>
              <span class="status-badge ${statusClass}">
                ${statusText}
              </span>
              ${!log.success && log.error_message ? `<br><small style="color: #dc3545;" title="${log.error_message}">${log.error_message.substring(0, 30)}...</small>` : ''}
            </td>
            <td>${log.sent_at_formatted}</td>
            <td><span class="badge badge-primary">${log.provider}</span></td>
          </tr>
        `;
      });

      html += `
            </tbody>
          </table>
        </div>
      `;

      container.innerHTML = html;
    }

    // Bulk SMS Logs Modal functions
    function openViewAllBulkModal() {
      const modal = document.getElementById('viewAllBulkModal');
      const modalContainer = document.getElementById('modal-bulk-logs-container');
      const modalLoading = document.getElementById('modal-bulk-loading-indicator');
      
      if (!modal || !modalContainer) return;
      
      modal.style.display = 'block';
      modalLoading.style.display = 'block';
      modalContainer.innerHTML = '';

      // Build query string
      const params = new URLSearchParams({
        period: currentFilters.period || 'all',
        grade_level: currentFilters.grade_level || '',
        grade: currentFilters.grade || '',
        section: currentFilters.section || ''
      });
      
      fetch('<?= site_url('SMS/get_bulk_logs') ?>?' + params.toString())
        .then(response => response.json())
        .then(data => {
          modalLoading.style.display = 'none';
          
          if (data.success && data.logs.length > 0) {
            displayModalBulkLogs(data.logs);
            const modalCount = document.getElementById('modal-bulk-logs-count');
            if (modalCount) modalCount.textContent = data.count;
          } else {
            modalContainer.innerHTML = `
              <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No bulk logs found</h3>
                <p>${data.error || 'Try adjusting your filters'}</p>
              </div>
            `;
            const modalCount = document.getElementById('modal-bulk-logs-count');
            if (modalCount) modalCount.textContent = '0';
          }
        })
        .catch(error => {
          modalLoading.style.display = 'none';
          modalContainer.innerHTML = `
            <div class="empty-state">
              <i class="fas fa-exclamation-triangle"></i>
              <h3>Error loading bulk logs</h3>
              <p>${error.message || 'Unknown error occurred'}</p>
            </div>
          `;
        });
    }

    function closeViewAllBulkModal() {
      const modal = document.getElementById('viewAllBulkModal');
      if (modal) modal.style.display = 'none';
    }

    function displayModalBulkLogs(logs) {
      const container = document.getElementById('modal-bulk-logs-container');
      
      if (!container) return;
      
      let html = `
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Message</th>
                <th>Recipients</th>
                <th>Success/Failed</th>
                <th>Success Rate</th>
                <th>Filters Used</th>
                <th>Sent At</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
      `;

      logs.forEach(log => {
        const statusClass = log.failed_count === 0 ? 'success' : (log.success_count === 0 ? 'failed' : 'warning');
        const statusText = log.failed_count === 0 ? 'All Sent' : (log.success_count === 0 ? 'All Failed' : 'Partial');
        
        // Build filters display
        let filters = [];
        if (log.grade_level && log.grade_level !== 'N/A') filters.push(`Level: ${log.grade_level}`);
        if (log.grade && log.grade !== 'N/A') filters.push(`Grade: ${log.grade}`);
        if (log.section && log.section !== 'N/A') filters.push(`Section: ${log.section}`);
        if (log.additional_phones_count > 0) filters.push(`+${log.additional_phones_count} manual`);
        const filtersText = filters.length > 0 ? filters.join(', ') : 'No filters';
        
        const messagePreview = log.message.length > 60 
          ? log.message.substring(0, 60) + '...' 
          : log.message;

        html += `
          <tr>
            <td>#${log.id}</td>
            <td class="message-preview" title="${log.message}">${messagePreview}</td>
            <td><strong>${log.recipient_count}</strong> recipients</td>
            <td>
              <span style="color: #28a745;">✓ ${log.success_count}</span> / 
              <span style="color: #dc3545;">✗ ${log.failed_count}</span>
            </td>
            <td>
              <strong style="color: ${log.success_rate >= 90 ? '#28a745' : log.success_rate >= 50 ? '#ffc107' : '#dc3545'};">
                ${log.success_rate}%
              </strong>
            </td>
            <td>
              <small style="color: #666;">${filtersText}</small>
              ${log.error_message ? `<br><small style="color: #dc3545;" title="${log.error_message}">Error: ${log.error_message.substring(0, 30)}...</small>` : ''}
            </td>
            <td>${log.sent_at_formatted}</td>
            <td>
              <span class="status-badge ${statusClass}">
                ${statusText}
              </span>
            </td>
          </tr>
        `;
      });

      html += `
            </tbody>
          </table>
        </div>
      `;

      container.innerHTML = html;
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      const modal = document.getElementById('viewAllModal');
      const bulkModal = document.getElementById('viewAllBulkModal');
      if (event.target == modal) {
        closeViewAllModal();
      }
      if (event.target == bulkModal) {
        closeViewAllBulkModal();
      }
    }

    // Tab switching for Single/Bulk logs
    let currentLogTab = 'single';
    
    function switchLogTab(tab) {
      currentLogTab = tab;
      
      // Update button styles
      document.getElementById('tab-single').className = tab === 'single' ? 'btn btn-primary' : 'btn btn-secondary';
      document.getElementById('tab-bulk').className = tab === 'bulk' ? 'btn btn-primary' : 'btn btn-secondary';
      
      // Show/hide tabs
      document.getElementById('single-logs-tab').style.display = tab === 'single' ? 'block' : 'none';
      document.getElementById('bulk-logs-tab').style.display = tab === 'bulk' ? 'block' : 'none';
      
      // Load appropriate logs
      if (tab === 'bulk') {
        // Check if bulk logs tab is available
        const bulkTab = document.getElementById('bulk-logs-tab');
        if (bulkTab && bulkTab.style.display !== 'none') {
          loadBulkLogs();
        }
      } else {
        loadLogs();
      }
    }

    function loadBulkLogs() {
      const loadingIndicator = document.getElementById('bulk-loading-indicator');
      const logsContainer = document.getElementById('bulk-logs-container');
      const bulkLogsCount = document.getElementById('bulk-logs-count');
      const loadMoreContainer = document.getElementById('bulk-load-more-container');
      const viewAllBtnContainer = document.getElementById('view-all-bulk-btn-container');
      
      // Check if elements exist
      if (!loadingIndicator || !logsContainer) {
        console.error('Bulk logs elements not found');
        return;
      }
      
      loadingIndicator.style.display = 'block';
      logsContainer.innerHTML = '';
      if (loadMoreContainer) loadMoreContainer.style.display = 'none';
      displayedBulkCount = 0;

      // Build query string - default to 'all' for bulk logs to show everything
      const params = new URLSearchParams({
        period: currentFilters.period || 'all',
        grade_level: currentFilters.grade_level || '',
        grade: currentFilters.grade || '',
        section: currentFilters.section || ''
      });
      
      fetch('<?= site_url('SMS/get_bulk_logs') ?>?' + params.toString())
        .then(response => response.json())
        .then(data => {
          loadingIndicator.style.display = 'none';
          
          if (data.success && data.logs.length > 0) {
            allBulkLogs = data.logs;
            displayedBulkCount = Math.min(LOGS_PER_PAGE, allBulkLogs.length);
            
            // Display only first 10 logs
            displayBulkLogs(allBulkLogs.slice(0, displayedBulkCount));
            updateBulkStatistics(data.stats);
            if (bulkLogsCount) {
              bulkLogsCount.textContent = data.count;
            }
            
            // Show Load More button if there are more logs
            if (allBulkLogs.length > displayedBulkCount && loadMoreContainer) {
              loadMoreContainer.style.display = 'block';
            }
            
            // Show View All button
            if (viewAllBtnContainer) {
              viewAllBtnContainer.style.display = 'block';
            }
          } else {
            logsContainer.innerHTML = `
              <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No bulk logs found</h3>
                <p>${data.error || 'Try adjusting your filters'}</p>
              </div>
            `;
            updateBulkStatistics({total: 0, total_recipients: 0, total_success: 0, total_failed: 0, avg_success_rate: 0});
            if (bulkLogsCount) {
              bulkLogsCount.textContent = '0';
            }
            allBulkLogs = [];
            if (viewAllBtnContainer) viewAllBtnContainer.style.display = 'none';
          }
        })
        .catch(error => {
          loadingIndicator.style.display = 'none';
          logsContainer.innerHTML = `
            <div class="empty-state">
              <i class="fas fa-exclamation-triangle"></i>
              <h3>Error loading bulk logs</h3>
              <p>${error.message || 'Unknown error occurred'}</p>
            </div>
          `;
          allBulkLogs = [];
          if (viewAllBtnContainer) viewAllBtnContainer.style.display = 'none';
        });
    }

    function loadMoreBulkLogs() {
      const logsContainer = document.getElementById('bulk-logs-container');
      const loadMoreContainer = document.getElementById('bulk-load-more-container');
      
      if (!logsContainer || !allBulkLogs.length) return;
      
      // Load next 10 logs
      const nextBatch = allBulkLogs.slice(displayedBulkCount, displayedBulkCount + LOGS_PER_PAGE);
      displayedBulkCount += nextBatch.length;
      
      // Append to existing table
      const tableBody = logsContainer.querySelector('tbody');
      if (tableBody) {
        nextBatch.forEach(log => {
          const statusClass = log.failed_count === 0 ? 'success' : (log.success_count === 0 ? 'failed' : 'warning');
          const statusText = log.failed_count === 0 ? 'All Sent' : (log.success_count === 0 ? 'All Failed' : 'Partial');
          
          // Build filters display
          let filters = [];
          if (log.grade_level && log.grade_level !== 'N/A') filters.push(`Level: ${log.grade_level}`);
          if (log.grade && log.grade !== 'N/A') filters.push(`Grade: ${log.grade}`);
          if (log.section && log.section !== 'N/A') filters.push(`Section: ${log.section}`);
          if (log.additional_phones_count > 0) filters.push(`+${log.additional_phones_count} manual`);
          const filtersText = filters.length > 0 ? filters.join(', ') : 'No filters';
          
          const messagePreview = log.message.length > 60 
            ? log.message.substring(0, 60) + '...' 
            : log.message;

          const row = document.createElement('tr');
          row.innerHTML = `
            <td>#${log.id}</td>
            <td class="message-preview" title="${log.message}">${messagePreview}</td>
            <td><strong>${log.recipient_count}</strong> recipients</td>
            <td>
              <span style="color: #28a745;">✓ ${log.success_count}</span> / 
              <span style="color: #dc3545;">✗ ${log.failed_count}</span>
            </td>
            <td>
              <strong style="color: ${log.success_rate >= 90 ? '#28a745' : log.success_rate >= 50 ? '#ffc107' : '#dc3545'};">
                ${log.success_rate}%
              </strong>
            </td>
            <td>
              <small style="color: #666;">${filtersText}</small>
              ${log.error_message ? `<br><small style="color: #dc3545;" title="${log.error_message}">Error: ${log.error_message.substring(0, 30)}...</small>` : ''}
            </td>
            <td>${log.sent_at_formatted}</td>
            <td>
              <span class="status-badge ${statusClass}">
                ${statusText}
              </span>
            </td>
          `;
          tableBody.appendChild(row);
        });
      }
      
      // Hide Load More button if all logs are displayed
      if (displayedBulkCount >= allBulkLogs.length && loadMoreContainer) {
        loadMoreContainer.style.display = 'none';
      }
    }

    function displayBulkLogs(logs) {
      const container = document.getElementById('bulk-logs-container');
      
      if (!container) {
        console.error('bulk-logs-container element not found');
        return;
      }
      
      let html = `
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Message</th>
                <th>Recipients</th>
                <th>Success/Failed</th>
                <th>Success Rate</th>
                <th>Filters Used</th>
                <th>Sent At</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
      `;

      logs.forEach(log => {
        const statusClass = log.failed_count === 0 ? 'success' : (log.success_count === 0 ? 'failed' : 'warning');
        const statusText = log.failed_count === 0 ? 'All Sent' : (log.success_count === 0 ? 'All Failed' : 'Partial');
        
        // Build filters display
        let filters = [];
        if (log.grade_level && log.grade_level !== 'N/A') filters.push(`Level: ${log.grade_level}`);
        if (log.grade && log.grade !== 'N/A') filters.push(`Grade: ${log.grade}`);
        if (log.section && log.section !== 'N/A') filters.push(`Section: ${log.section}`);
        if (log.additional_phones_count > 0) filters.push(`+${log.additional_phones_count} manual`);
        const filtersText = filters.length > 0 ? filters.join(', ') : 'No filters';
        
        const messagePreview = log.message.length > 60 
          ? log.message.substring(0, 60) + '...' 
          : log.message;

        html += `
          <tr>
            <td>#${log.id}</td>
            <td class="message-preview" title="${log.message}">${messagePreview}</td>
            <td><strong>${log.recipient_count}</strong> recipients</td>
            <td>
              <span style="color: #28a745;">✓ ${log.success_count}</span> / 
              <span style="color: #dc3545;">✗ ${log.failed_count}</span>
            </td>
            <td>
              <strong style="color: ${log.success_rate >= 90 ? '#28a745' : log.success_rate >= 50 ? '#ffc107' : '#dc3545'};">
                ${log.success_rate}%
              </strong>
            </td>
            <td>
              <small style="color: #666;">${filtersText}</small>
              ${log.error_message ? `<br><small style="color: #dc3545;" title="${log.error_message}">Error: ${log.error_message.substring(0, 30)}...</small>` : ''}
            </td>
            <td>${log.sent_at_formatted}</td>
            <td>
              <span class="status-badge ${statusClass}">
                ${statusText}
              </span>
            </td>
          </tr>
        `;
      });

      html += `
            </tbody>
          </table>
        </div>
      `;

      container.innerHTML = html;
    }

    function updateBulkStatistics(stats) {
      // Update stats cards for bulk logs
      const statTotal = document.getElementById('stat-total');
      const statSent = document.getElementById('stat-sent');
      const statFailed = document.getElementById('stat-failed');
      const statRate = document.getElementById('stat-rate');
      
      if (statTotal) statTotal.textContent = stats.total || 0;
      if (statSent) statSent.textContent = stats.total_success || 0;
      if (statFailed) statFailed.textContent = stats.total_failed || 0;
      if (statRate) statRate.textContent = (stats.avg_success_rate || 0) + '%';
    }

    // Override applyFilters to load appropriate tab
    const originalApplyFilters = applyFilters;
    applyFilters = function() {
      originalApplyFilters();
      if (currentLogTab === 'bulk') {
        loadBulkLogs();
      }
    };
  </script>
</body>
</html>
