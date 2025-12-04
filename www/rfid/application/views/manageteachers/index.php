<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Teachers - RFID Timekeeping</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-green: #10b981;
      --primary-green-dark: #059669;
      --secondary-green: #d1fae5;
      --accent-blue: #3b82f6;
      --accent-orange: #f59e0b;
      --accent-red: #ef4444;
      --accent-purple: #8b5cf6;
      --white: #ffffff;
      --gray-50: #f9fafb;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-300: #d1d5db;
      --gray-400: #9ca3af;
      --gray-500: #6b7280;
      --gray-600: #4b5563;
      --gray-700: #374151;
      --gray-800: #1f2937;
      --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', sans-serif;
      background: rgb(207, 250, 180);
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
      inset: 0;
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
      z-index: 2;
    }

    .header-content { position: relative; z-index: 2; }
    .header-content h1 { font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    .header-content p { font-size: 1.1rem; opacity: 0.9; }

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
      position: relative; /* allow absolute logout */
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
      font-size: 0.95rem;
      line-height: 1.2;
      min-height: 42px;
    }

    nav a:hover, nav a.active {
      background: #20B2AA;
      color: var(--white);
      transform: translateY(-2px);
      border-color: #20B2AA;
      box-shadow: var(--shadow-md);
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

    /* Match Dashboard icon coloring per item */
    nav a:nth-child(1) i { color: var(--accent-blue); } /* Dashboard */
    nav a:nth-child(2) i { color: var(--primary-green); } /* Student Logs */
    nav a:nth-child(3) i { color: var(--accent-orange); } /* Register Student */
    nav a:nth-child(4) i { color: var(--accent-blue); } /* Student Information */
    nav a:nth-child(5) i { color: var(--accent-orange); } /* Manage Teachers */
    nav a:nth-child(6) i { color: var(--accent-blue); } /* Student Entry */
    nav a:nth-child(7) i { color: var(--accent-orange); } /* Student Exit */
    nav a:nth-child(8) i { color: var(--accent-blue); } /* SMS Notifications */
    nav a:nth-child(9) i { color: var(--accent-purple); } /* Data Visualization */
    nav a.logout i { color: var(--white); }

    /* On hover/active, icons turn white */
    nav a:hover i, nav a.active i { color: inherit !important; }

    .container { max-width: 95%; margin: 0 auto; padding: 1rem; }

    .alert {
      padding: 1rem 1.5rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      font-weight: 500;
      animation: slideDown 0.3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .alert-success {
      background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
      color: #065f46;
      border: 2px solid #6ee7b7;
    }

    .alert-error {
      background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
      color: #991b1b;
      border: 2px solid #fca5a5;
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .quick-actions-bar {
      background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(255,255,255,0.95) 100%);
      padding: 1.25rem 1.5rem;
      border-radius: 1rem;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      border: 2px solid rgba(16, 185, 129, 0.1);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 1.5rem;
      flex-wrap: wrap;
      
    }
    .quick-actions-bar .action-btn { margin-left: auto; margin-top: 0; }
    .quick-actions-bar-header { flex: 1; }

    /* Mini Stats like Dashboard */
    .stats-grid-mini {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1rem;
      margin-bottom: 1rem;
    }
    .stat-card-mini {
      background: var(--white);
      border: 1.5px solid var(--gray-200);
      border-radius: 12px;
      padding: 1rem;
      display: flex;
      align-items: center;
      gap: .85rem;
      box-shadow: var(--shadow-md);
    }
    .stat-icon {
      width: 42px; height: 42px; border-radius: 10px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.1rem;
    }
    .stat-icon.green { background: #2E6B3D; }
    .stat-icon.blue { background: #3b82f6; }
    .stat-icon.red { background: #ef4444; }
    .stat-content { display:flex; flex-direction:column; }
    .stat-title { font-size:.8rem; color:var(--gray-600); font-weight:600; text-transform:uppercase; letter-spacing:.04em; }
    .stat-value { font-size:1.4rem; font-weight:800; color:#2E6B3D; }

    /* Search and filters */
    .toolbar {
      display:flex; gap:1rem; align-items:center; justify-content:space-between; margin: 1rem 0 0.5rem 0; flex-wrap:wrap;
    }
    .search-container { display:flex; gap:0.5rem; align-items:center; }
    .search-box-inline { display:flex; gap:.5rem; align-items:center; background:#fff; border:2px solid var(--gray-200); border-radius:10px; padding:.5rem .75rem; box-shadow: var(--shadow-md); }
    .search-box-inline input { border:none; outline:none; font-size:.95rem; min-width:240px; }
    .filter-select { border:2px solid var(--gray-200); border-radius:10px; padding:.55rem .75rem; background:#fff; font-weight:600; }
    .search-btn { padding:0.55rem 1rem; border-radius:10px; font-weight:600; font-size:0.95rem; border:none; cursor:pointer; transition:all 0.3s ease; box-shadow: var(--shadow-md); }

    .action-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.25rem;
      border-radius: 0.625rem;
      font-weight: 600;
      font-size: 0.9375rem;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .action-primary {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
    }

    .action-primary:hover {
      background: linear-gradient(135deg, #059669 0%, #047857 100%);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .teachers-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 1.5rem;
      margin-top: 1rem;
    }

    .teacher-card {
      background: var(--white);
      border-radius: 0.875rem;
      padding: 1.5rem;
      box-shadow: 0 6px 12px rgba(0,0,0,0.08);
      border: 2px solid var(--gray-100);
      transition: all 0.3s ease;
    }

    .teacher-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.12);
      border-color: var(--primary-green);
    }

    .teacher-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1rem;
    }

    .teacher-avatar {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-green) 0%, #16a085 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.5rem;
      font-weight: bold;
    }

    .teacher-info h3 {
      color: #2E6B3D;
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: 0.25rem;
    }

    .teacher-info p {
      color: var(--gray-600);
      font-size: 0.9rem;
    }

    .teacher-status {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.25rem 0.75rem;
      border-radius: 1rem;
      font-size: 0.8rem;
      font-weight: 600;
      margin: .25rem 0 0.5rem 0;
    }

    .status-active {
      background: #d1fae5;
      color: #065f46;
    }

    .status-inactive {
      background: #fee2e2;
      color: #991b1b;
    }

    .teacher-actions {
      display: flex; gap: 0.5rem; margin-top: .75rem; justify-content:flex-end;
    }

    .btn {
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      font-weight: 600;
      font-size: 0.8rem;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    .btn-edit {
      background: var(--accent-blue);
      color: white;
    }

    .btn-edit:hover {
      background: #2563eb;
      transform: translateY(-1px);
    }

    .btn-delete {
      background: var(--accent-red);
      color: white;
    }

    .btn-delete:hover {
      background: #dc2626;
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    .btn-activate {
      background: var(--primary-green);
      color: white;
    }

    .btn-activate:hover {
      background: var(--primary-green-dark);
      transform: translateY(-1px);
    }

    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: var(--gray-500);
    }

    .empty-state i {
      font-size: 3rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }

    /* Create Teacher Modal (matches system modals) */
    .modal-edit { display: none; position: fixed; inset: 0; z-index: 1000; align-items: center; justify-content: center; padding: 1rem; }
    .modal-edit.show { display: flex; }
    .modal-edit-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.45); backdrop-filter: blur(2px); }
    .modal-edit-container { position: relative; width: 95%; max-width: 760px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 24px 60px rgba(0,0,0,0.22); overflow: hidden; }
    .modal-edit-header { display:flex; align-items:center; justify-content: space-between; padding: 1rem 1.25rem; background: #2E6B3D; border-bottom: 1px solid #1f5a3a; }
    .modal-edit-title { display:flex; align-items:center; gap:.75rem; }
    .modal-edit-title i { color:#ffffff; }
    .modal-edit-title h2 { color:#ffffff; }
    .modal-edit-close { background: transparent; border: none; color:#ffffff; font-size: 1rem; cursor: pointer; }
    .modal-edit-body { padding: 1.25rem; max-height: 70vh; overflow: auto; }
    .modal-edit-footer { display:flex; justify-content:flex-end; gap:.5rem; padding: 1rem 1.25rem; border-top:1px solid #eef2e7; background:#fafafa; }
    .form-grid-2 { display:grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-grid-3 { display:grid; grid-template-columns: repeat(3,1fr); gap: 1rem; }
    .form-field-ct { display:flex; flex-direction:column; gap:.4rem; }
    .form-field-ct label { font-size:.82rem; font-weight:700; color:#374151; text-transform: uppercase; letter-spacing:.03em; }
    .form-field-ct input { padding:.85rem 1rem; border:2px solid #e5e7eb; border-radius:10px; font-size:.95rem; transition:.2s; }
    .form-field-ct input:focus { outline:none; border-color:#2E6B3D; box-shadow: 0 0 0 3px rgba(46,107,61,.12); }
    .error-text { color:#b91c1c; font-size:.8rem; display:none; }
    .btn-primary-ct { background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%); color:#fff; border:none; border-radius:10px; padding:.75rem 1.1rem; font-weight:700; cursor:pointer; }
    .btn-secondary-ct { background:#fff; border:1.5px solid #d1d5db; color:#374151; border-radius:10px; padding:.75rem 1.1rem; font-weight:700; cursor:pointer; }
    /* Section styles (match Register Student) */
    .section { margin: .75rem 0 1rem 0; }
    .section-title { background:#d9f7e6; border-radius:12px; padding:.6rem .85rem; font-weight:800; color:#14532d; display:flex; align-items:center; gap:.6rem; border:2px solid #bde8cf; }
    .hint { font-size:.78rem; color:#6b7280; margin-top:-.25rem; }
    .invalid { border-color:#ef4444 !important; box-shadow: 0 0 0 3px rgba(239,68,68,.12) !important; }
    .form-field-ct input.invalid { transition: none; }
    .disabled-btn { opacity:.6; cursor:not-allowed; }
    @media (max-width: 768px) { .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; } .modal-edit-container { width:96%; } }
      .quick-actions-bar {
        flex-direction: column;
        align-items: stretch;
      }
      .quick-actions-bar .action-btn { align-self: flex-end; }
      }
      
      .teacher-actions {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

<header>
  <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
  <div class="header-content">
    <h1><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</h1>
    
  </div>
</header>

<nav>
  <div class="nav-container">
    <a href="<?= site_url('Dashboard')?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="<?= site_url('StudentLogs')?>"><i class="fas fa-clipboard-list"></i> Student Logs</a>
    <a href="<?= site_url('StudentInfo')?>"><i class="fas fa-users"></i> Student Information</a>
    <a href="<?= site_url('ManageTeachers')?>" class="active"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a>
    
    <a href="<?= site_url('SMS')?>"><i class="fas fa-sms"></i> SMS Notifications</a>
    <a href="<?= site_url('DataVisualization')?>"><i class="fas fa-chart-pie"></i> Data Visualization</a>
    <a href="<?= site_url('Dashboard/logout')?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>

<div class="container">
  <!-- Flash Messages -->
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle"></i>
      <span><?= $this->session->flashdata('success'); ?></span>
    </div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-error">
      <i class="fas fa-exclamation-circle"></i>
      <span><?= $this->session->flashdata('error'); ?></span>
    </div>
  <?php endif; ?>

  <!-- Quick Actions -->
  <div class="quick-actions-bar">
    <div class="quick-actions-bar-header">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.25rem;">
        <h2 style="color: #2E6B3D; margin: 0;">Teacher Management</h2>
        <a href="#" onclick="openCreateTeacherModal(); return false;" class="action-btn action-primary">
          <i class="fas fa-user-plus"></i>
          Register New Teacher
        </a>
      </div>
      <p style="color: var(--gray-600); margin: 0;">Manage teacher accounts and permissions</p>
    </div>
  </div>

  <!-- Mini Stats + Toolbar -->
  <?php 
    $total = is_array($teachers) ? count($teachers) : 0;
    $active = 0; $inactive = 0; 
    if (!empty($teachers)) {
      foreach ($teachers as $t) { $t->status === 'active' ? $active++ : $inactive++; }
    }
  ?>
  <div class="stats-grid-mini">
    <div class="stat-card-mini">
      <div class="stat-icon green"><i class="fas fa-users"></i></div>
      <div class="stat-content"><div class="stat-title">Total Teachers</div><div class="stat-value" id="statTotal"><?= $total ?></div></div>
    </div>
    <div class="stat-card-mini">
      <div class="stat-icon blue"><i class="fas fa-user-check"></i></div>
      <div class="stat-content"><div class="stat-title">Active</div><div class="stat-value" id="statActive"><?= $active ?></div></div>
    </div>
    <div class="stat-card-mini">
      <div class="stat-icon red"><i class="fas fa-user-times"></i></div>
      <div class="stat-content"><div class="stat-title">Inactive</div><div class="stat-value" id="statInactive"><?= $inactive ?></div></div>
    </div>
  </div>

  <div class="toolbar">
    <div class="search-container">
      <div class="search-box-inline">
        <i class="fas fa-search" style="color:#6b7280"></i>
        <input type="text" id="teacherSearch" placeholder="Search teacher name or username..." />
      </div>
      <button type="button" id="applyFilterBtn" class="search-btn action-primary" onclick="applyFilters()">
        <i class="fas fa-search"></i>
        Search
      </button>
    </div>
    <select id="statusFilter" class="filter-select">
      <option value="all">All Status</option>
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
    </select>
  </div>

  <!-- Teachers Grid -->
  <?php if (!empty($teachers)): ?>
    <div class="teachers-grid" id="teachersGrid">
      <?php foreach ($teachers as $teacher): ?>
        <div class="teacher-card" data-name="<?= htmlspecialchars(strtolower($teacher->first_name.' '.$teacher->middle_name.' '.$teacher->last_name)) ?>" data-username="<?= htmlspecialchars(strtolower($teacher->username)) ?>" data-status="<?= $teacher->status ?>">
          <div class="teacher-header">
            <div class="teacher-avatar">
              <?= strtoupper(substr($teacher->first_name, 0, 1) . substr($teacher->last_name, 0, 1)) ?>
            </div>
            <div class="teacher-info">
              <h3><?= htmlspecialchars($teacher->first_name . ' ' . $teacher->middle_name . ' ' . $teacher->last_name) ?></h3>
              <p><i class="fas fa-user"></i> <?= htmlspecialchars($teacher->username) ?></p>
            </div>
          </div>
          
          <div class="teacher-status <?= $teacher->status === 'active' ? 'status-active' : 'status-inactive' ?>">
            <i class="fas fa-circle"></i>
            <?= ucfirst($teacher->status) ?>
          </div>

          <div class="teacher-actions">
            <a href="<?= site_url('ManageTeachers/edit/' . $teacher->teacher_id) ?>" class="btn btn-edit">
              <i class="fas fa-edit"></i>
              Edit
            </a>
            
            <a href="<?= site_url('ManageTeachers/delete/' . $teacher->teacher_id) ?>" 
               class="btn btn-delete"
               onclick="return confirm('⚠️ WARNING: This will permanently delete this teacher account. This action cannot be undone. Are you absolutely sure?')">
              <i class="fas fa-trash-alt"></i>
              Delete
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-chalkboard-teacher"></i>
      <h3>No Teachers Found</h3>
      <p>Start by registering your first teacher account.</p>
      <a href="<?= site_url('ManageTeachers/register_view') ?>" class="action-btn action-primary" style="margin-top: 1rem;">
        <i class="fas fa-user-plus"></i>
        Register First Teacher
      </a>
    </div>
  <?php endif; ?>
</div>

<!-- Create Teacher Modal -->
<div id="createTeacherModal" class="modal-edit" aria-hidden="true">
  <div class="modal-edit-overlay" onclick="closeCreateTeacherModal()"></div>
  <div class="modal-edit-container">
    <div class="modal-edit-header">
      <div class="modal-edit-title">
        <i class="fas fa-user-plus"></i>
        <h2 style="margin:0; font-size:1.1rem; font-weight:800;">Register New Teacher</h2>
      </div>
      <button class="modal-edit-close" onclick="closeCreateTeacherModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="post" action="<?= site_url('ManageTeachers/register'); ?>" onsubmit="return validateTeacherCreate()" autocomplete="off" id="createTeacherForm">
      <div class="modal-edit-body">
        <div class="section">
          <div class="section-title"><i class="fas fa-id-card"></i> Teacher Information</div>
        </div>
        <div class="form-grid-3">
          <div class="form-field-ct">
            <label>First Name <span class="required">*</span></label>
            <input type="text" name="first_name" id="ct_first_name" pattern="[A-Za-z\s]+" required placeholder="Enter first name">
            <div class="error-text" id="ct_first_name_err">Letters only</div>
          </div>
          <div class="form-field-ct">
            <label>Middle Name</label>
            <input type="text" name="middle_name" id="ct_middle_name" pattern="[A-Za-z\s]+" placeholder="Enter middle name (optional)">
            <div class="error-text" id="ct_middle_name_err">Letters only</div>
          </div>
          <div class="form-field-ct">
            <label>Last Name <span class="required">*</span></label>
            <input type="text" name="last_name" id="ct_last_name" pattern="[A-Za-z\s]+" required placeholder="Enter last name">
            <div class="error-text" id="ct_last_name_err">Letters only</div>
          </div>
        </div>
        <div class="section">
          <div class="section-title"><i class="fas fa-user"></i> Account Credentials</div>
        </div>
        <div class="form-grid-2" style="margin-top:1rem;">
          <div class="form-field-ct">
            <label>Username <span class="required">*</span></label>
            <input type="text" name="username" id="ct_username" pattern="[A-Za-z0-9_]+" required placeholder="Letters, numbers, underscore">
            <div class="error-text" id="ct_username_err">Letters, numbers, underscore only</div>
            <div class="hint">Must be unique</div>
          </div>
          <div></div>
        </div>
        <div class="form-grid-2" style="margin-top:1rem;">
          <div class="form-field-ct">
            <label>Password <span class="required">*</span></label>
            <input type="password" name="password" id="ct_password" minlength="6" required placeholder="Min 6 characters">
            <div class="error-text" id="ct_password_err">Minimum 6 characters</div>
          </div>
          <div class="form-field-ct">
            <label>Confirm Password <span class="required">*</span></label>
            <input type="password" name="confirm_password" id="ct_confirm_password" minlength="6" required placeholder="Re-enter password">
            <div class="error-text" id="ct_confirm_password_err">Passwords do not match</div>
            <div class="hint">Use a strong password</div>
          </div>
        </div>
      </div>
      <div class="modal-edit-footer">
        <button type="button" class="btn-secondary-ct" onclick="closeCreateTeacherModal()"><i class="fas fa-times"></i> Cancel</button>
        <button type="submit" id="ct_submit" class="btn-primary-ct disabled-btn" disabled><i class="fas fa-check"></i> Register Teacher</button>
      </div>
    </form>
  </div>
 </div>

<script>
  // Client-side search and filter
  const searchInput = document.getElementById('teacherSearch');
  const statusFilter = document.getElementById('statusFilter');
  const grid = document.getElementById('teachersGrid');
  const statTotal = document.getElementById('statTotal');
  const statActive = document.getElementById('statActive');
  const statInactive = document.getElementById('statInactive');

  function applyFilters() {
    if (!grid) return;
    const q = (searchInput?.value || '').trim().toLowerCase();
    const f = statusFilter?.value || 'all';
    let showTotal = 0, showActive = 0, showInactive = 0;
    grid.querySelectorAll('.teacher-card').forEach(card => {
      const name = card.getAttribute('data-name') || '';
      const user = card.getAttribute('data-username') || '';
      const st = (card.getAttribute('data-status') || '').toLowerCase();
      const matchText = !q || name.includes(q) || user.includes(q);
      const matchStatus = (f === 'all') || (st === f);
      const visible = matchText && matchStatus;
      card.style.display = visible ? '' : 'none';
      if (visible) {
        showTotal++;
        if (st === 'active') showActive++; else showInactive++;
      }
    });
    if (statTotal) statTotal.textContent = showTotal;
    if (statActive) statActive.textContent = showActive;
    if (statInactive) statInactive.textContent = showInactive;
  }

  searchInput?.addEventListener('input', applyFilters);
  statusFilter?.addEventListener('change', applyFilters);
  // Initial call in case of empty grid safeguards
  applyFilters();

  // Create Teacher Modal logic
  function openCreateTeacherModal(){ document.getElementById('createTeacherModal').classList.add('show'); wireLiveValidation(); }
  function closeCreateTeacherModal(){ document.getElementById('createTeacherModal').classList.remove('show'); }

  function setError(el, errId, cond){
    const err = document.getElementById(errId);
    if (!el) return true;
    if (cond){ el.style.borderColor = '#ef4444'; if (err) err.style.display='block'; return false; }
    el.style.borderColor = '#e5e7eb'; if (err) err.style.display='none'; return true;
  }

  function validateTeacherCreate(){
    const fn = document.getElementById('ct_first_name');
    const mn = document.getElementById('ct_middle_name');
    const ln = document.getElementById('ct_last_name');
    const un = document.getElementById('ct_username');
    const pw = document.getElementById('ct_password');
    const cpw = document.getElementById('ct_confirm_password');

    let ok = true;
    ok &= setError(fn, 'ct_first_name_err', !/^[A-Za-z\s]+$/.test(fn.value.trim()));
    ok &= setError(mn, 'ct_middle_name_err', (mn.value.trim()!=='' && !/^[A-Za-z\s]+$/.test(mn.value.trim())));
    ok &= setError(ln, 'ct_last_name_err', !/^[A-Za-z\s]+$/.test(ln.value.trim()));
    ok &= setError(un, 'ct_username_err', !/^[A-Za-z0-9_]+$/.test(un.value.trim()));
    ok &= setError(pw, 'ct_password_err', (pw.value.length < 6));
    ok &= setError(cpw, 'ct_confirm_password_err', (cpw.value !== pw.value || cpw.value.length < 6));
    return !!ok;
  }

  // Live validation + submit enable
  function wireLiveValidation(){
    const fields = ['ct_first_name','ct_middle_name','ct_last_name','ct_username','ct_password','ct_confirm_password'];
    const requiredFields = ['ct_first_name','ct_last_name','ct_username','ct_password','ct_confirm_password'];
    const touched = {};
    const rules = {
      ct_first_name: v=>/^[A-Za-z\s]+$/.test(v.trim()),
      ct_middle_name: v=>!v.trim() || /^[A-Za-z\s]+$/.test(v.trim()), // optional
      ct_last_name: v=>/^[A-Za-z\s]+$/.test(v.trim()),
      ct_username: v=>/^[A-Za-z0-9_]+$/.test(v.trim()),
      ct_password: v=>v.length>=6,
      ct_confirm_password: v=>v.length>=6 && v===document.getElementById('ct_password').value
    };
    function refresh(showAll=false){
      let all=true;
      fields.forEach(id=>{
        const el=document.getElementById(id);
        const val=el?.value||'';
        const ok=rules[id](val);
        const shouldShow = showAll || touched[id] || (!!val);
        if (shouldShow) {
          el?.classList.toggle('invalid',!ok);
          const err=document.getElementById(id+'_err');
          if(err) err.style.display= ok? 'none':'block';
        } else {
          el?.classList.remove('invalid');
          const err=document.getElementById(id+'_err');
          if(err) err.style.display='none';
        }
        if (requiredFields.includes(id)) all = all && ok && !!val.trim();
      });
      const btn=document.getElementById('ct_submit');
      if(btn){ btn.disabled=!all; btn.classList.toggle('disabled-btn',!all); }
    }
    fields.forEach(id=>{
      const el=document.getElementById(id);
      el?.addEventListener('input', ()=>{ touched[id]=true; refresh(false); });
      el?.addEventListener('blur', ()=>{ touched[id]=true; refresh(false); });
    });
    // do not show errors initially
    refresh(false);

    // Prevent numbers in name fields while typing and on paste
    const nameIds = ['ct_first_name','ct_middle_name','ct_last_name'];
    function keyFilter(e){
      if (e.key && e.key.length === 1) {
        const ok = /[A-Za-z\s]/.test(e.key);
        if (!ok) e.preventDefault();
      }
    }
    function sanitize(el){
      const v = el.value;
      const cleaned = v.replace(/[^A-Za-z\s]/g,'');
      if (cleaned !== v) el.value = cleaned;
    }
    nameIds.forEach(id=>{
      const el = document.getElementById(id);
      el?.addEventListener('keypress', keyFilter);
      el?.addEventListener('paste', (e)=>{ setTimeout(()=>{ sanitize(el); refresh(false); }, 0); });
    });
  }
  document.getElementById('createTeacherModal')?.addEventListener('transitionend', wireLiveValidation);
</script>

</body>
</html>
