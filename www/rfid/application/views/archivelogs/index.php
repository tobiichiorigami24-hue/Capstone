<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Archive Logs - RFID System</title>
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-green: #2E6B3D;
      --white: #ffffff;
      --gray-50: #f9fafb;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-600: #4b5563;
      --gray-800: #1f2937;
      --accent-blue: #3b82f6;
      --accent-orange: #f59e0b;
      --accent-purple: #8b5cf6;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background: rgb(207, 250, 180);
      color: var(--gray-800);
      line-height: 1.6;
      min-height: 100vh;
    }
    .container { max-width: 1400px; margin: 2rem auto; padding: 0 1rem; }
    
    /* Page Header */
    .page-header {
      background: white;
      color: var(--primary-green);
      padding: 2rem;
      border-radius: 16px;
      margin-bottom: 2rem;
      box-shadow: 0 4px 20px rgba(46, 107, 61, 0.15);
      position: relative;
      border: 2px solid rgba(46, 107, 61, 0.1);
    }
    .page-header h1 {
      font-size: 2rem;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      color: var(--primary-green);
    }
    .page-header p {
      color: var(--gray-600);
      font-size: 1rem;
    }
    .back-button {
      position: absolute;
      top: 2rem;
      right: 2rem;
      padding: 0.75rem 1.5rem;
      background: white;
      color: var(--primary-green);
      border: 2px solid white;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.3s;
      font-size: 0.95rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    .back-button:hover {
      background: #f0f9f4;
      border-color: var(--primary-green);
      transform: translateX(-3px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    /* Stats Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-bottom: 2rem;
    }
    .stat-card {
      background: var(--white);
      padding: 1.5rem;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-left: 4px solid var(--primary-green);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .stat-value {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--primary-green);
      line-height: 1;
    }
    .stat-label {
      color: var(--gray-600);
      font-size: 0.9rem;
      margin-top: 0.5rem;
      font-weight: 500;
    }
    
    /* Tabs */
    .tabs {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      background: var(--white);
      padding: 0.5rem;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .tab {
      flex: 1;
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      text-align: center;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      border: 2px solid transparent;
      color: var(--gray-600);
    }
    .tab:hover {
      background: var(--gray-50);
    }
    .tab.active {
      background: var(--primary-green);
      color: white;
      border-color: var(--primary-green);
    }
    
    /* Tab Content */
    .tab-content {
      display: none;
    }
    .tab-content.active {
      display: block;
    }
    
    /* Archive List */
    .archive-list {
      background: var(--white);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .archive-list h2 {
      color: var(--primary-green);
      margin-bottom: 1.5rem;
      font-size: 1.5rem;
    }
    .archive-item {
      padding: 1.25rem;
      border: 2px solid var(--gray-200);
      border-radius: 12px;
      margin-bottom: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s;
      background: var(--gray-50);
    }
    .archive-item:hover {
      border-color: var(--primary-green);
      box-shadow: 0 4px 12px rgba(46, 107, 61, 0.15);
      background: white;
      transform: translateX(4px);
    }
    .archive-info h3 {
      color: var(--primary-green);
      margin-bottom: 0.5rem;
      font-size: 1.1rem;
    }
    .archive-info p {
      color: var(--gray-600);
      font-size: 0.9rem;
    }
    .btn {
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.3s;
      border: none;
      cursor: pointer;
      font-size: 0.9rem;
    }
    .btn-primary {
      background: var(--primary-green);
      color: var(--white);
    }
    .btn-primary:hover {
      background: #245230;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(46, 107, 61, 0.3);
    }
    .btn-success {
      background: #10b981;
      color: white;
    }
    .btn-success:hover {
      background: #059669;
    }
    .btn-secondary {
      background: var(--gray-200);
      color: var(--gray-800);
    }
    .btn-secondary:hover {
      background: var(--gray-300);
    }
    
    /* Students Table */
    .students-table-container {
      background: var(--white);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--gray-200);
    }
    .table-header h3 {
      color: var(--primary-green);
      margin: 0;
      font-size: 1.3rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .bulk-actions {
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    table th {
      background: var(--gray-50);
      padding: 0.75rem;
      text-align: left;
      font-weight: 600;
      color: var(--gray-800);
      border-bottom: 2px solid var(--gray-200);
      font-size: 0.85rem;
      text-transform: uppercase;
    }
    table td {
      padding: 1rem 0.75rem;
      border-bottom: 1px solid var(--gray-100);
    }
    table tr:hover {
      background: var(--gray-50);
    }
    .student-info {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .student-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
    }
    .student-details h4 {
      margin: 0;
      color: var(--gray-800);
      font-size: 0.95rem;
    }
    .student-details p {
      margin: 0;
      color: var(--gray-600);
      font-size: 0.8rem;
    }
    
    .empty-state {
      text-align: center;
      padding: 3rem;
      color: var(--gray-600);
    }
    .empty-state i {
      font-size: 3rem;
      opacity: 0.3;
      margin-bottom: 1rem;
      display: block;
    }
    
    /* Alerts */
    .alert {
      padding: 1rem 1.5rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .alert-success {
      background: #d1fae5;
      color: #065f46;
      border: 2px solid #6ee7b7;
    }
    .alert-error {
      background: #fee2e2;
      color: #991b1b;
      border: 2px solid #fca5a5;
    }
    
    /* Restore Confirmation Modal */
    .modal-restore {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 10000;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(3px);
    }
    .modal-restore.show {
      display: flex;
    }
    .modal-restore-content {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      max-width: 500px;
      width: 90%;
      box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35);
      animation: modalSlideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    @keyframes modalSlideUp {
      from {
        transform: translateY(50px) scale(0.92);
        opacity: 0;
      }
      to {
        transform: translateY(0) scale(1);
        opacity: 1;
      }
    }
    .modal-restore-icon {
      width: 64px;
      height: 64px;
      background: #fef3c7;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      font-size: 2rem;
      color: #f59e0b;
    }
    .modal-restore-title {
      text-align: center;
      color: var(--primary-green);
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .modal-restore-message {
      text-align: center;
      color: var(--gray-600);
      margin-bottom: 1.5rem;
      line-height: 1.6;
    }
    .modal-restore-actions {
      display: flex;
      gap: 1rem;
      justify-content: center;
    }
    .btn-modal {
      padding: 0.75rem 2rem;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      border: none;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }
    .btn-modal-cancel {
      background: var(--gray-200);
      color: var(--gray-800);
    }
    .btn-modal-cancel:hover {
      background: var(--gray-300);
    }
    .btn-modal-confirm {
      background: #10b981;
      color: white;
    }
    .btn-modal-confirm:hover {
      background: #059669;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .action-btn-export {
      padding: 0.875rem 1.5rem;
      background: #2E6B3D;
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.3s;
      font-size: 0.95rem;
      box-shadow: 0 2px 8px rgba(46, 107, 61, 0.2);
    }
    .action-btn-export:hover {
      background: #245230;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(46, 107, 61, 0.3);
    }
    .action-btn-export-danger {
      padding: 0.875rem 1.5rem;
      background: #dc2626;
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.3s;
      font-size: 0.95rem;
      box-shadow: 0 2px 8px rgba(220, 38, 38, 0.2);
    }
    .action-btn-export-danger:hover {
      background: #b91c1c;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    }
    
    /* Export Confirmation Modal */
    .modal-export {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 10001;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(3px);
      align-items: center;
      justify-content: center;
    }
    .modal-export.show {
      display: flex;
    }
    .modal-export-content {
      background: white;
      border-radius: 16px;
      padding: 2rem;
      max-width: 500px;
      width: 90%;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      animation: modalSlideUp 0.3s ease-out;
    }
    .modal-export-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .modal-export-icon {
      width: 48px;
      height: 48px;
      background: #2E6B3D;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.5rem;
    }
    .modal-export-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--gray-800);
    }
    .modal-export-body {
      margin-bottom: 1.5rem;
    }
    .modal-export-body p {
      color: var(--gray-600);
      line-height: 1.6;
      margin-bottom: 0.5rem;
    }
    .modal-export-actions {
      display: flex;
      gap: 1rem;
      justify-content: flex-end;
    }
    .btn-export-cancel {
      padding: 0.75rem 1.5rem;
      background: var(--gray-200);
      color: var(--gray-800);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-export-cancel:hover {
      background: var(--gray-300);
    }
    .btn-export-confirm {
      padding: 0.75rem 1.5rem;
      background: #2E6B3D;
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }
    .btn-export-confirm:hover {
      background: #245230;
      transform: translateY(-2px);
    }
    
    /* Download Success Modal */
    .modal-download {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 10002;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(3px);
      align-items: center;
      justify-content: center;
    }
    .modal-download.show {
      display: flex;
    }
    .modal-download-content {
      background: white;
      border-radius: 16px;
      padding: 2rem;
      max-width: 600px;
      width: 90%;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      animation: modalSlideUp 0.3s ease-out;
    }
    .modal-download-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .modal-download-icon {
      width: 48px;
      height: 48px;
      background: #10b981;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.5rem;
    }
    .modal-download-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--gray-800);
    }
    .modal-download-body {
      margin-bottom: 1.5rem;
    }
    .modal-download-body p {
      color: var(--gray-600);
      line-height: 1.6;
      margin-bottom: 1rem;
    }
    .download-files-list {
      background: var(--gray-50);
      border-radius: 10px;
      padding: 1rem;
      margin-top: 1rem;
    }
    .download-file-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.75rem;
      background: white;
      border-radius: 8px;
      margin-bottom: 0.5rem;
      border: 1px solid var(--gray-200);
    }
    .download-file-item:last-child {
      margin-bottom: 0;
    }
    .download-file-name {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--gray-800);
      font-weight: 500;
    }
    .download-file-icon {
      color: #2E6B3D;
    }
    .btn-download-file {
      padding: 0.5rem 1rem;
      background: #2E6B3D;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      font-size: 0.875rem;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }
    .btn-download-file:hover {
      background: #245230;
      transform: translateY(-2px);
    }
    .modal-download-actions {
      display: flex;
      justify-content: flex-end;
    }
    .btn-download-close {
      padding: 0.75rem 1.5rem;
      background: #2E6B3D;
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-download-close:hover {
      background: #245230;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
      <h1><i class="fas fa-archive" style="color: var(--primary-green);"></i> Archive Logs</h1>
      <p>View archived logs and restore graduated students back to active status</p>
      <a href="<?= site_url('MarkGraduates') ?>" class="back-button">
        <i class="fas fa-arrow-left"></i> Back to Mark Graduates
      </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?= $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-value"><?= $total_archived_students ?? 0 ?></div>
        <div class="stat-label">Archived Students</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $total_archived_entry_logs ?? 0 ?></div>
        <div class="stat-label">Archived Entry Logs</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $total_archived_exit_logs ?? 0 ?></div>
        <div class="stat-label">Archived Exit Logs</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $total_archived_sms_logs ?? 0 ?></div>
        <div class="stat-label">Archived SMS Logs</div>
      </div>
    </div>

    <!-- Action Buttons -->
    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: center;">
      <button class="action-btn-export" onclick="exportArchivedLogs('all')" title="Export all archived logs to ONE Excel file">
        <i class="fas fa-file-export"></i> Export All (One File)
      </button>
      <button class="action-btn-export" onclick="exportArchivedLogs('individual')" title="Export each student to separate Excel files">
        <i class="fas fa-file-export"></i> Export All (Individual Files)
      </button>
      <button class="action-btn-export" onclick="exportSelectedStudents()" id="exportSelectedBtn" disabled title="Export only selected students to individual files">
        <i class="fas fa-file-export"></i> Export Selected (<span id="selectedCount">0</span>)
      </button>
      <button class="action-btn-export-danger" onclick="exportAndDeleteLogs('all')" title="Export all logs to files and delete from database">
        <i class="fas fa-file-export"></i> Export & Delete All
      </button>
      <button class="action-btn-export" onclick="showExportModeInfo()" title="Learn about export modes">
        <i class="fas fa-info-circle"></i> Export Help
      </button>
    </div>
    <div style="margin-bottom: 1.5rem; padding: 1rem; background: #f0f9f4; border-left: 4px solid #2E6B3D; border-radius: 8px;">
      <p style="margin: 0; color: var(--gray-700); font-size: 0.9rem;">
        <i class="fas fa-info-circle" style="color: #2E6B3D;"></i> 
        <strong>Export Options:</strong> 
        <strong>All (One File)</strong> - Exports all students to a single Excel file. 
        <strong>All (Individual Files)</strong> - Exports each student to a separate Excel file (packaged in ZIP if multiple). 
        <strong>Export Selected</strong> - Export only the students you select in the "Restore Students" tab below.
      </p>
    </div>

    <!-- Tabs -->
    <div class="tabs">
      <div class="tab active" onclick="switchTab('archives')">
        <i class="fas fa-folder"></i> Archive List
      </div>
      <div class="tab" onclick="switchTab('restore')">
        <i class="fas fa-undo"></i> Restore Students (<?= count($graduated_students ?? []) ?>)
      </div>
    </div>

    <!-- Archive List Tab -->
    <div id="archivesTab" class="tab-content active">
      <div class="archive-list">
        <h2><i class="fas fa-folder-open"></i> Archives by Graduation Year</h2>
        
        <?php if (isset($setup_needed) && $setup_needed): ?>
          <div class="empty-state" style="background: #fef3c7; border: 2px solid #f59e0b; border-radius: 8px; padding: 2rem;">
            <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
            <h3 style="color: #92400e; margin-bottom: 1rem;">Archive System Setup Required</h3>
            <p style="color: #78350f; margin-bottom: 1.5rem;">
              The archive system needs to be set up first. Please run the SQL script to create the necessary tables and columns.
            </p>
            <div style="background: #fff; padding: 1rem; border-radius: 8px; text-align: left; max-width: 600px; margin: 0 auto;">
              <p style="color: #78350f; margin-bottom: 0.5rem;"><strong>Steps to setup:</strong></p>
              <ol style="color: #78350f; margin-left: 1.5rem;">
                <li>Open the file: <code>create_archive_system.sql</code></li>
                <li>Run it in your database (phpMyAdmin, MySQL Workbench, etc.)</li>
                <li>Refresh this page</li>
              </ol>
            </div>
          </div>
        <?php elseif (!empty($archives)): ?>
          <?php foreach ($archives as $archive): ?>
            <div class="archive-item">
              <div class="archive-info">
                <h3><?= htmlspecialchars($archive->grade_level ?? 'All') ?> - <?= htmlspecialchars($archive->graduation_year) ?></h3>
                <p><i class="fas fa-users"></i> <?= $archive->student_count ?> students archived</p>
              </div>
              <a href="<?= site_url('ArchiveLogs/view') ?>?year=<?= $archive->graduation_year ?>&level=<?= urlencode($archive->grade_level ?? '') ?>" 
                 class="btn btn-primary">
                <i class="fas fa-eye"></i> View Logs
              </a>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="empty-state">
            <i class="fas fa-archive"></i>
            <h3>No Archives Yet</h3>
            <p>Archived logs will appear here once students are marked as graduated.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Restore Students Tab -->
    <div id="restoreTab" class="tab-content">
      <?php if (!empty($graduated_students)): ?>
        <div class="students-table-container">
          <div class="table-header">
            <h3><i class="fas fa-undo"></i> Graduated Students (Restore to Active / Export)</h3>
            <div class="bulk-actions">
              <button class="btn btn-secondary" onclick="selectAllStudents()">
                <i class="fas fa-check-square"></i> Select All
              </button>
              <button class="btn btn-secondary" onclick="deselectAllStudents()">
                <i class="fas fa-square"></i> Deselect All
              </button>
              <button class="btn btn-success" onclick="restoreSelected()" id="restoreBtn" disabled>
                <i class="fas fa-undo"></i> Restore Selected to Active
              </button>
            </div>
          </div>

          <form id="restoreForm" method="post" action="<?= site_url('ArchiveLogs/restore_students') ?>" style="display: none;">
            <!-- Form will be submitted programmatically -->
          </form>
          
          <table>
              <thead>
                <tr>
                  <th style="width: 40px;"><input type="checkbox" id="selectAllCheckbox" onchange="toggleAllStudents(this)"></th>
                  <th>Student</th>
                  <th>Student ID</th>
                  <th>Grade Level</th>
                  <th>Grade</th>
                  <th>Section</th>
                  <th>Graduation Year</th>
                  <th>Graduation Date</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($graduated_students as $student): ?>
                  <tr>
                    <td>
                      <input type="checkbox" name="student_ids[]" value="<?= $student->student_id ?>" class="student-checkbox" onchange="updateSelectionCount()">
                    </td>
                    <td>
                      <div class="student-info">
                        <img src="<?= base_url('uploads/students/' . ($student->student_image ?? 'default.png')) ?>" 
                             alt="Photo" class="student-avatar"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
                        <div class="student-details">
                          <h4><?= htmlspecialchars(trim($student->first_name . ' ' . $student->middle_name . ' ' . $student->last_name)) ?></h4>
                          <p><?= htmlspecialchars($student->student_ids ?? '-') ?></p>
                        </div>
                      </div>
                    </td>
                    <td><?= htmlspecialchars($student->student_ids ?? '-') ?></td>
                    <td><?= htmlspecialchars($student->grade_level ?? '-') ?></td>
                    <td><?= htmlspecialchars($student->grade ?? '-') ?></td>
                    <td><?= htmlspecialchars($student->section ?? '-') ?></td>
                    <td><?= htmlspecialchars($student->graduation_year ?? '-') ?></td>
                    <td><?= htmlspecialchars($student->graduation_date ?? '-') ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-user-graduate"></i>
          <h3>No Graduated Students</h3>
          <p>There are no graduated students to restore at this time.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Restore Confirmation Modal -->
  <div class="modal-restore" id="restoreConfirmModal">
    <div class="modal-restore-content">
      <div class="modal-restore-icon">
        <i class="fas fa-exclamation-triangle"></i>
      </div>
      <h2 class="modal-restore-title">Restore Students?</h2>
      <div class="modal-restore-message" id="restoreConfirmMessage">
        <!-- Message will be inserted here -->
      </div>
      <div class="modal-restore-actions">
        <button class="btn-modal btn-modal-cancel" onclick="closeRestoreModal()">
          <i class="fas fa-times"></i> Cancel
        </button>
        <button class="btn-modal btn-modal-confirm" onclick="confirmRestore()">
          <i class="fas fa-check"></i> Yes, Restore
        </button>
      </div>
    </div>
  </div>

  <script>
    function switchTab(tabName) {
      // Hide all tabs
      document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
      });
      document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
      });
      
      // Show selected tab
      document.getElementById(tabName + 'Tab').classList.add('active');
      event.target.closest('.tab').classList.add('active');
    }

    // Student Selection Functions (for both restore and export)
    function toggleAllStudents(checkbox) {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      checkboxes.forEach(cb => cb.checked = checkbox.checked);
      updateSelectionCount();
    }

    function selectAllStudents() {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      checkboxes.forEach(cb => cb.checked = true);
      const selectAll = document.getElementById('selectAllCheckbox');
      if (selectAll) selectAll.checked = true;
      updateSelectionCount();
    }

    function deselectAllStudents() {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      checkboxes.forEach(cb => cb.checked = false);
      const selectAll = document.getElementById('selectAllCheckbox');
      if (selectAll) selectAll.checked = false;
      updateSelectionCount();
    }

    function updateSelectionCount() {
      const checked = document.querySelectorAll('.student-checkbox:checked').length;
      const total = document.querySelectorAll('.student-checkbox').length;
      
      // Update export selected button
      const exportBtn = document.getElementById('exportSelectedBtn');
      const selectedCount = document.getElementById('selectedCount');
      if (exportBtn) {
        exportBtn.disabled = checked === 0;
        if (selectedCount) {
          selectedCount.textContent = checked;
        }
        if (checked > 0) {
          exportBtn.title = `Export ${checked} selected student(s) to individual Excel files`;
        }
      }
      
      // Update restore button
      const restoreBtn = document.getElementById('restoreBtn');
      if (restoreBtn) {
        restoreBtn.disabled = checked === 0;
        if (checked > 0) {
          restoreBtn.innerHTML = `<i class="fas fa-undo"></i> Restore ${checked} Selected to Active`;
        } else {
          restoreBtn.innerHTML = `<i class="fas fa-undo"></i> Restore Selected to Active`;
        }
      }
      
      // Update select all checkbox
      const selectAll = document.getElementById('selectAllCheckbox');
      if (selectAll) {
        selectAll.checked = (checked === total && total > 0);
      }
    }

    // Restore Functions
    function restoreUpdateButton() {
      updateSelectionCount();
    }

    let selectedStudentIds = [];
    
    function restoreSelected() {
      const checked = document.querySelectorAll('.student-checkbox:checked');
      console.log('Checked checkboxes:', checked.length);
      
      if (checked.length === 0) {
        alert('Please select at least one student to restore.');
        return;
      }
      
      // Store selected IDs - make sure we get the values correctly
      selectedStudentIds = [];
      checked.forEach(cb => {
        if (cb.value) {
          selectedStudentIds.push(cb.value);
        }
      });
      
      console.log('Selected student IDs:', selectedStudentIds);
      
      if (selectedStudentIds.length === 0) {
        alert('Error: No valid student IDs found. Please try again.');
        return;
      }
      
      // Show confirmation modal
      const message = document.getElementById('restoreConfirmMessage');
      message.innerHTML = `
        <p><strong>Are you sure you want to restore ${selectedStudentIds.length} student(s) to active status?</strong></p>
        <p style="margin-top: 0.5rem; font-size: 0.9rem;">
          This will change their status from <strong>'graduated'</strong> back to <strong>'active'</strong> so they can be managed again in Mark Graduates.
        </p>
      `;
      
      document.getElementById('restoreConfirmModal').classList.add('show');
    }
    
    function closeRestoreModal() {
      document.getElementById('restoreConfirmModal').classList.remove('show');
      selectedStudentIds = [];
    }
    
    function confirmRestore() {
      // Get selected IDs from checkboxes directly (most reliable)
      const checked = document.querySelectorAll('.student-checkbox:checked');
      const ids = Array.from(checked).map(cb => cb.value).filter(id => id && id !== '');
      
      if (ids.length === 0) {
        alert('Error: No students selected. Please select at least one student.');
        closeRestoreModal();
        return;
      }
      
      console.log('Confirming restore for IDs:', ids);
      
      // Close modal
      closeRestoreModal();
      
      // Show loading state
      const btn = document.getElementById('restoreBtn');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Restoring...';
      
      // Use the existing form
      const form = document.getElementById('restoreForm');
      
      // Clear any existing inputs
      form.innerHTML = '';
      
      // Add all checked student IDs
      ids.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'student_ids[]';
        input.value = id;
        form.appendChild(input);
        console.log('Added student ID:', id);
      });
      
      // Add CSRF token if exists
      const csrfToken = document.querySelector('input[name="<?= $this->security->get_csrf_token_name() ?>"]');
      if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = csrfToken.name;
        csrfInput.value = csrfToken.value;
        form.appendChild(csrfInput);
      }
      
      console.log('Submitting form with', ids.length, 'student IDs');
      form.submit();
    }
    
    // Export Functions
    function exportArchivedLogs(mode) {
      const deleteFlag = '0';
      let url = '<?= site_url('ArchiveLogs/export_logs') ?>?mode=' + mode;
      if (deleteFlag === '1') {
        url += '&delete=1';
      }
      window.location.href = url;
    }
    
    function exportSelectedStudents() {
      const checked = document.querySelectorAll('.student-checkbox:checked');
      if (checked.length === 0) {
        alert('Please select at least one student to export.');
        return;
      }
      
      const ids = Array.from(checked).map(cb => cb.value).filter(id => id && id !== '');
      if (ids.length === 0) {
        alert('Error: No valid student IDs found.');
        return;
      }
      
      // Show confirmation
      const confirmed = confirm(`Export ${ids.length} selected student(s) to individual Excel files?\n\nEach student will have their own Excel file. Multiple files will be packaged in a ZIP file.`);
      if (!confirmed) return;
      
      const url = '<?= site_url('ArchiveLogs/export_logs') ?>?mode=individual&student_ids=' + ids.join(',');
      window.location.href = url;
    }
    
    function exportAndDeleteLogs(mode) {
      const confirmed = confirm('WARNING: This will export and then DELETE all student data from the database!\n\nAre you sure you want to continue?');
      if (!confirmed) return;
      
      let url = '<?= site_url('ArchiveLogs/export_logs') ?>?mode=' + mode + '&delete=1';
      window.location.href = url;
    }
    
    function showExportModeInfo() {
      alert('Export Modes:\n\n' +
            '1. All (One File) - Exports all students to a single Excel file with multiple sheets.\n\n' +
            '2. All (Individual Files) - Exports each student to a separate Excel file. Multiple files are packaged in a ZIP.\n\n' +
            '3. Export Selected - Select students in the "Restore Students" tab, then click this button to export only selected students.\n\n' +
            'Each Excel file contains:\n' +
            '- Student Summary\n' +
            '- Entry Summary (unique days per year)\n' +
            '- SMS Logs Details');
    }
    
    // Close modal when clicking outside
    document.getElementById('restoreConfirmModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeRestoreModal();
      }
    });
    // Initialize selection count on page load
    document.addEventListener('DOMContentLoaded', function() {
      updateSelectionCount();
    });

    function closeDownloadModal() {
      document.getElementById('downloadModal').classList.remove('show');
    }

    // Check for exported files in success message
    document.addEventListener('DOMContentLoaded', function() {
      const successAlert = document.querySelector('.alert-success');
      if (successAlert) {
        const message = successAlert.textContent;
        // Check if message contains exported files
        if (message.includes('exported') && message.includes('file(s)')) {
          // Extract file names from message
          const fileMatch = message.match(/archived_logs_[^,]+\.xls/g);
          if (fileMatch && fileMatch.length > 0) {
            // Show download modal after a short delay
            setTimeout(function() {
              showDownloadModal(fileMatch);
            }, 500);
          }
        }
      }
    });

    function showDownloadModal(files) {
      const modal = document.getElementById('downloadModal');
      const filesList = document.getElementById('downloadFilesList');
      filesList.innerHTML = '';
      
      files.forEach(function(file) {
        const fileItem = document.createElement('div');
        fileItem.className = 'download-file-item';
        fileItem.innerHTML = `
          <div class="download-file-name">
            <i class="fas fa-file-excel download-file-icon"></i>
            <span>${file}</span>
          </div>
          <a href="<?= base_url('exports/') ?>${file}" class="btn-download-file" download="${file}">
            <i class="fas fa-download"></i> Download
          </a>
        `;
        filesList.appendChild(fileItem);
      });
      
      modal.classList.add('show');
    }
  </script>


  <!-- Download Success Modal -->
  <div class="modal-download" id="downloadModal">
    <div class="modal-download-content">
      <div class="modal-download-header">
        <div class="modal-download-icon">
          <i class="fas fa-check-circle"></i>
        </div>
        <div class="modal-download-title">Export Successful!</div>
      </div>
      <div class="modal-download-body">
        <p>Your archived logs have been successfully exported to an Excel file.</p>
        <p>Click the download button below to save the Excel file to your computer:</p>
        <div class="download-files-list" id="downloadFilesList">
          <!-- Files will be added here dynamically -->
        </div>
      </div>
      <div class="modal-download-actions">
        <button class="btn-download-close" onclick="closeDownloadModal()">Close</button>
      </div>
    </div>
  </div>
</body>
</html>
