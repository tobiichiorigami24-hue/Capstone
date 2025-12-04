<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Send Manual SMS - Holy Family Academy</title>
  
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

    .alert-info {
      background: #dbeafe;
      color: #1e40af;
      border-left: 4px solid #3b82f6;
    }

    .card {
      background: var(--white);
      padding: 2rem;
      border-radius: 16px;
      box-shadow: var(--shadow-lg);
      margin-bottom: 1.5rem;
      border: 1px solid var(--gray-200);
    }

    .card h2 {
      color: var(--primary-green);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 1.75rem;
      font-weight: 700;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #555;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #ddd;
      border-radius: 6px;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #2e8b57;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 120px;
      font-family: 'Arial', sans-serif;
    }

    .form-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.5rem;
      background: var(--primary-green);
      color: var(--white);
      text-decoration: none;
      border-radius: 0.75rem;
      border: none;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: var(--shadow-md);
    }

    .btn:hover {
      background: var(--primary-green-dark);
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    .btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: none;
    }

    .btn-full {
      width: 100%;
      justify-content: center;
    }

    .btn-secondary {
      background: #6c757d;
    }

    .btn-secondary:hover {
      background: #5a6268;
    }

    .info-box {
      background: #e7f3ff;
      border: 1px solid #b3d9ff;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
    }

    .info-box h4 {
      color: #0066cc;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .help-text {
      font-size: 0.85rem;
      color: #666;
      margin-top: 5px;
      font-style: italic;
    }

    .message-preview {
      background: #f8f9fa;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 15px;
      margin-top: 10px;
      font-family: 'Arial', sans-serif;
      font-size: 0.9rem;
      color: #333;
    }

    .loading {
      display: none;
      text-align: center;
      padding: 20px;
    }

    .loading.active {
      display: block;
    }

    .loading i {
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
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

    .tabs {
      display: flex;
      gap: 0.75rem;
      margin-bottom: 2rem;
      flex-wrap: wrap;
      border-bottom: 3px solid var(--gray-200);
      padding-bottom: 0.75rem;
    }

    .tab {
      padding: 0.75rem 1.5rem;
      background: var(--gray-100);
      border: none;
      border-radius: 0.75rem 0.75rem 0 0;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--gray-700);
      font-size: 1rem;
    }

    .tab:hover {
      background: var(--gray-200);
      transform: translateY(-2px);
    }

    .tab.active {
      background: var(--primary-green);
      color: var(--white);
      box-shadow: var(--shadow-md);
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .student-select {
      max-height: 200px;
      overflow-y: auto;
    }

    .phone-input-group {
      display: flex;
      gap: 10px;
    }

    .phone-input-group input {
      flex: 1;
    }

    .phone-input-group button {
      padding: 12px 20px;
    }
  </style>
</head>
<body>
  <header>
    <div class="header-content">
      <h1><i class="fas fa-paper-plane"></i> Send Manual SMS</h1>
      <p>Send SMS notifications to parents/guardians</p>
    </div>
  </header>

  <nav>
    <div class="nav-container">
      <a href="<?= site_url('SMS') ?>"><i class="fas fa-home"></i> SMS Dashboard</a>
      <a href="<?= site_url('SMS/view_local_logs') ?>"><i class="fas fa-list"></i> SMS Logs</a>
      <a href="<?= site_url('SMS/settings') ?>"><i class="fas fa-cog"></i> Settings</a>
      <a href="<?= site_url('Dashboard') ?>"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>
  </nav>

  <div class="container">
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

    <!-- Quick Stats -->
    <div class="stats-grid">
      <div class="stat-card green">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-paper-plane"></i>
          </div>
        </div>
        <div class="stat-value" id="stat-today">-</div>
        <div class="stat-label">SMS Sent Today</div>
      </div>
      <div class="stat-card blue">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-chart-line"></i>
          </div>
        </div>
        <div class="stat-value" id="stat-month">-</div>
        <div class="stat-label">This Month</div>
      </div>
      <div class="stat-card orange">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
        </div>
        <div class="stat-value" id="stat-failed">-</div>
        <div class="stat-label">Failed Today</div>
      </div>
    </div>

    <!-- Tabs -->
    <div class="tabs">
      <button type="button" class="tab active" onclick="switchTab('single')">
        <i class="fas fa-user"></i> Single SMS
      </button>
      <button type="button" class="tab" onclick="switchTab('bulk')">
        <i class="fas fa-users"></i> Bulk SMS
      </button>
      <button type="button" class="tab" onclick="switchTab('status')">
        <i class="fas fa-search"></i> Check Status
      </button>
    </div>

    <!-- Single SMS Tab -->
    <div id="single" class="tab-content active">
      <div class="card">
        <h2><i class="fas fa-paper-plane"></i> Send Single SMS</h2>

        <form id="singleSmsForm" method="post" action="<?= site_url('SMS/send_manual') ?>">
          <div class="form-group">
            <label><i class="fas fa-user-graduate"></i> Select Student</label>
            <select name="student_id" id="student_id" class="student-select" onchange="loadStudentInfo()">
              <option value="">-- Select a student --</option>
              <?php foreach($students as $student): ?>
                <option value="<?= $student->student_id ?>" 
                        data-phone="<?= html_escape($student->guardian_contact ?? '') ?>"
                        data-name="<?= html_escape($student->first_name . ' ' . $student->last_name) ?>">
                  <?= html_escape($student->first_name . ' ' . $student->last_name) ?> 
                  (<?= html_escape($student->grade ?? 'N/A') ?>-<?= html_escape($student->section ?? 'N/A') ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <div class="help-text">Select a student to automatically fill guardian contact</div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-phone"></i> Phone Number</label>
            <div class="phone-input-group">
              <input type="text" name="phone_number" id="phone_number" 
                     placeholder="09XXXXXXXXX or +639XXXXXXXXX" required>
              <button type="button" class="btn btn-secondary" onclick="validatePhone()">
                <i class="fas fa-check"></i> Validate
              </button>
            </div>
            <div class="help-text">Enter phone number in format: 09XXXXXXXXX or +639XXXXXXXXX</div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-envelope"></i> Message Type</label>
            <select name="message_type" id="message_type" onchange="updateMessagePreview()">
              <option value="custom">Custom Message</option>
              <option value="entry">Entry Notification</option>
              <option value="exit">Exit Notification</option>
              <option value="late">Late Arrival</option>
              <option value="absent">Absence Notification</option>
              <option value="reminder">Reminder</option>
            </select>
          </div>

          <div class="form-group">
            <label><i class="fas fa-comment"></i> Message</label>
            <textarea name="message" id="message" 
                      placeholder="Enter your SMS message here..." 
                      required></textarea>
            <div class="help-text">Message length: <span id="charCount">0</span> characters (SMS limit: 160 characters per message)</div>
            <div class="message-preview" id="messagePreview" style="display: none;">
              <strong>Preview:</strong><br>
              <span id="previewText"></span>
            </div>
          </div>

          <div class="loading" id="loading">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p id="loadingText">Sending SMS to gateway...</p>
            <p style="font-size: 0.9rem; margin-top: 10px; color: #666;">
              <small>Note: Delivery time depends on network signal strength</small>
            </p>
          </div>

          <button type="submit" class="btn btn-full" id="sendBtn">
            <i class="fas fa-paper-plane"></i> Send SMS
          </button>
        </form>
      </div>
    </div>

    <!-- Bulk SMS Tab -->
    <div id="bulk" class="tab-content">
      <div class="card">
        <h2><i class="fas fa-users"></i> Send Bulk SMS</h2>

        <div class="info-box">
          <h4><i class="fas fa-info-circle"></i> Bulk SMS Information</h4>
          <p>Send the same message to multiple recipients. Use filters to select students by grade level, grade, or section, or enter phone numbers manually.</p>
        </div>

        <form id="bulkSmsForm" method="post" action="<?= site_url('SMS/send_bulk_manual') ?>">
          <!-- Filter Section -->
          <div class="form-group">
            <label><i class="fas fa-filter"></i> Filter Students</label>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
              <div>
                <label style="font-size: 0.9rem; color: #666; margin-bottom: 5px; display: block;">Grade Level</label>
                <select id="filter_grade_level" name="filter_grade_level" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                  <option value="">All Grade Levels</option>
                  <?php foreach($grade_levels as $gl): ?>
                    <option value="<?= html_escape($gl->grade_level) ?>"><?= html_escape($gl->grade_level) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label style="font-size: 0.9rem; color: #666; margin-bottom: 5px; display: block;">Grade</label>
                <select id="filter_grade" name="filter_grade" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                  <option value="">All Grades</option>
                  <?php foreach($grades as $g): ?>
                    <option value="<?= html_escape($g->grade) ?>"><?= html_escape($g->grade) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label style="font-size: 0.9rem; color: #666; margin-bottom: 5px; display: block;">Section</label>
                <select id="filter_section" name="filter_section" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                  <option value="">All Sections</option>
                  <?php foreach($sections as $s): ?>
                    <option value="<?= html_escape($s->section) ?>"><?= html_escape($s->section) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <button type="button" class="btn btn-secondary" onclick="clearFilters()" style="margin-top: 10px;">
              <i class="fas fa-times"></i> Clear Filters
            </button>
          </div>

          <!-- Select All Toggle -->
          <div class="form-group" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; margin: 0;">
              <input type="checkbox" id="selectAllStudents" onchange="toggleSelectAll()" style="width: 20px; height: 20px; cursor: pointer;">
              <strong style="font-size: 1.1rem;"><i class="fas fa-check-square"></i> Select All Filtered Students</strong>
            </label>
            <div class="help-text" style="margin-top: 8px; margin-left: 30px;">
              <span id="filteredCount">0</span> students match the current filters
            </div>
          </div>

          <!-- Student List -->
          <div class="form-group">
            <label><i class="fas fa-user-graduate"></i> Selected Students</label>
            <div id="studentListContainer" style="border: 1px solid #ddd; border-radius: 6px; padding: 10px; max-height: 300px; overflow-y: auto; background: #fff;">
              <div id="studentCheckboxes">
                <?php foreach($students as $student): ?>
                  <label style="display: block; padding: 8px; margin: 5px 0; border-radius: 4px; cursor: pointer; transition: background 0.2s;" 
                         class="student-checkbox-label"
                         data-grade-level="<?= html_escape($student->grade_level ?? '') ?>"
                         data-grade="<?= html_escape($student->grade ?? '') ?>"
                         data-section="<?= html_escape($student->section ?? '') ?>"
                         onmouseover="this.style.background='#f0f0f0'" 
                         onmouseout="this.style.background=''">
                    <input type="checkbox" 
                           name="student_ids[]" 
                           value="<?= $student->student_id ?>" 
                           class="student-checkbox"
                           data-phone="<?= html_escape($student->guardian_contact ?? '') ?>"
                           onchange="updateSelectedCount()"
                           style="margin-right: 10px; width: 18px; height: 18px; cursor: pointer;">
                    <span>
                      <?= html_escape($student->first_name . ' ' . $student->last_name) ?> 
                      (<?= html_escape($student->grade ?? 'N/A') ?>-<?= html_escape($student->section ?? 'N/A') ?>)
                      <?php if(!empty($student->guardian_contact)): ?>
                        - <?= html_escape($student->guardian_contact) ?>
                      <?php else: ?>
                        <span style="color: #dc3545;">(No contact)</span>
                      <?php endif; ?>
                    </span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="help-text" style="margin-top: 10px;">
              <strong>Selected: <span id="selectedCount">0</span> students</strong>
            </div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-phone"></i> Additional Phone Numbers (one per line)</label>
            <textarea name="additional_phones" id="additional_phones" 
                      placeholder="09XXXXXXXXX&#10;+639XXXXXXXXX&#10;09XXXXXXXXX"
                      rows="5"></textarea>
            <div class="help-text">Enter additional phone numbers, one per line</div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-comment"></i> Message</label>
            <textarea name="bulk_message" id="bulk_message" 
                      placeholder="Enter your SMS message here..." 
                      required></textarea>
            <div class="help-text">Message length: <span id="bulkCharCount">0</span> characters</div>
          </div>

          <button type="submit" class="btn btn-full">
            <i class="fas fa-paper-plane"></i> Send Bulk SMS
          </button>
        </form>
      </div>
    </div>

    <!-- Check Status Tab -->
    <div id="status" class="tab-content">
      <div class="card">
        <h2><i class="fas fa-search"></i> Check Message Status</h2>

        <form id="statusForm" onsubmit="checkStatus(event)">
          <div class="form-group">
            <label><i class="fas fa-id-badge"></i> Message ID</label>
            <input type="text" name="message_id" id="message_id" 
                   placeholder="Enter message ID to check status" required>
            <div class="help-text">Enter the message ID returned when you sent the SMS</div>
          </div>

          <button type="submit" class="btn btn-full">
            <i class="fas fa-search"></i> Check Status
          </button>
        </form>

        <div id="statusResult" style="margin-top: 20px;"></div>
      </div>
    </div>
  </div>

  <script>
    // Tab switching
    function switchTab(tabName) {
      document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
      });
      document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
      });
      document.getElementById(tabName).classList.add('active');
      event.target.closest('.tab').classList.add('active');
    }

    // Load student info when selected
    function loadStudentInfo() {
      const select = document.getElementById('student_id');
      const option = select.options[select.selectedIndex];
      if (option && option.value) {
        const phone = option.getAttribute('data-phone');
        if (phone) {
          document.getElementById('phone_number').value = phone;
        }
        updateMessagePreview();
      }
    }

    // Update message preview
    function updateMessagePreview() {
      const messageType = document.getElementById('message_type').value;
      const select = document.getElementById('student_id');
      const option = select.options[select.selectedIndex];
      const studentName = option ? option.getAttribute('data-name') : 'Student Name';
      const time = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
      const date = new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

      let preview = '';
      switch(messageType) {
        case 'entry':
          preview = `✅ ${studentName} has entered Holy Family Academy at ${time} on ${date}. Have a great day!`;
          break;
        case 'exit':
          preview = `🚪 ${studentName} has left Holy Family Academy at ${time} on ${date}. Safe travels!`;
          break;
        case 'late':
          preview = `⚠️ ${studentName} arrived late at ${time} on ${date}. Please ensure punctuality.`;
          break;
        case 'absent':
          preview = `❌ ${studentName} was absent on ${date}. Please contact the school if this is unexpected.`;
          break;
        case 'reminder':
          preview = `📝 REMINDER: ${studentName} - Important reminder message`;
          break;
        default:
          preview = `📱 ${studentName}: Your custom message here`;
      }

      document.getElementById('previewText').textContent = preview;
      document.getElementById('messagePreview').style.display = 'block';
      
      if (messageType === 'custom') {
        document.getElementById('messagePreview').style.display = 'none';
      }
    }

    // Character count
    document.getElementById('message').addEventListener('input', function() {
      const count = this.value.length;
      document.getElementById('charCount').textContent = count;
      const messages = Math.ceil(count / 160);
      if (messages > 1) {
        document.getElementById('charCount').textContent = count + ' (' + messages + ' SMS)';
      }
    });

    document.getElementById('bulk_message').addEventListener('input', function() {
      const count = this.value.length;
      document.getElementById('bulkCharCount').textContent = count;
    });

    // Filter functionality
    let allStudents = [];
    
    // Store all students data
    document.addEventListener('DOMContentLoaded', function() {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      allStudents = Array.from(checkboxes).map(cb => ({
        element: cb.closest('.student-checkbox-label'),
        checkbox: cb,
        gradeLevel: cb.closest('.student-checkbox-label').dataset.gradeLevel || '',
        grade: cb.closest('.student-checkbox-label').dataset.grade || '',
        section: cb.closest('.student-checkbox-label').dataset.section || ''
      }));
      
      // Add event listeners to filters
      document.getElementById('filter_grade_level').addEventListener('change', applyFilters);
      document.getElementById('filter_grade').addEventListener('change', applyFilters);
      document.getElementById('filter_section').addEventListener('change', applyFilters);
      
      updateFilteredCount();
    });
    
    function applyFilters() {
      const gradeLevel = document.getElementById('filter_grade_level').value;
      const grade = document.getElementById('filter_grade').value;
      const section = document.getElementById('filter_section').value;
      
      let visibleCount = 0;
      
      allStudents.forEach(student => {
        const matchesGradeLevel = !gradeLevel || student.gradeLevel === gradeLevel;
        const matchesGrade = !grade || student.grade === grade;
        const matchesSection = !section || student.section === section;
        
        if (matchesGradeLevel && matchesGrade && matchesSection) {
          student.element.style.display = 'block';
          visibleCount++;
        } else {
          student.element.style.display = 'none';
          // Uncheck if hidden
          if (student.checkbox.checked) {
            student.checkbox.checked = false;
            updateSelectedCount();
          }
        }
      });
      
      updateFilteredCount();
      
      // Uncheck "Select All" if filters changed
      document.getElementById('selectAllStudents').checked = false;
    }
    
    function clearFilters() {
      document.getElementById('filter_grade_level').value = '';
      document.getElementById('filter_grade').value = '';
      document.getElementById('filter_section').value = '';
      applyFilters();
    }
    
    function updateFilteredCount() {
      const visible = allStudents.filter(s => s.element.style.display !== 'none');
      document.getElementById('filteredCount').textContent = visible.length;
    }
    
    function toggleSelectAll() {
      const selectAll = document.getElementById('selectAllStudents').checked;
      const visibleStudents = allStudents.filter(s => s.element.style.display !== 'none');
      
      visibleStudents.forEach(student => {
        student.checkbox.checked = selectAll;
      });
      
      updateSelectedCount();
    }
    
    function updateSelectedCount() {
      const selected = document.querySelectorAll('.student-checkbox:checked').length;
      document.getElementById('selectedCount').textContent = selected;
    }

    // Validate phone number
    function validatePhone() {
      const phone = document.getElementById('phone_number').value;
      const cleaned = phone.replace(/[^0-9+]/g, '');
      
      if (cleaned.length >= 10) {
        alert('✓ Phone number format looks valid');
      } else {
        alert('✗ Please enter a valid phone number');
      }
    }

    // Check message status
    function checkStatus(event) {
      event.preventDefault();
      const messageId = document.getElementById('message_id').value;
      const resultDiv = document.getElementById('statusResult');
      
      resultDiv.innerHTML = '<div class="loading active"><i class="fas fa-spinner fa-spin"></i> Checking status...</div>';
      
      // Make AJAX call to check status
      fetch('<?= site_url('SMS/check_status') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'message_id=' + encodeURIComponent(messageId)
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          resultDiv.innerHTML = `
            <div class="alert alert-success">
              <i class="fas fa-check-circle"></i>
              <div>
                <strong>Status:</strong> ${data.status || 'Unknown'}<br>
                <strong>Message ID:</strong> ${data.message_id || messageId}<br>
                ${data.details ? '<strong>Details:</strong> ' + data.details : ''}
              </div>
            </div>
          `;
        } else {
          resultDiv.innerHTML = `
            <div class="alert alert-error">
              <i class="fas fa-exclamation-circle"></i>
              <span>Error: ${data.error || 'Failed to check status'}</span>
            </div>
          `;
        }
      })
      .catch(error => {
        resultDiv.innerHTML = `
          <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span>Error: ${error.message}</span>
          </div>
        `;
      });
    }

    // AJAX form submission for faster response
    document.getElementById('singleSmsForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const loading = document.getElementById('loading');
      const sendBtn = document.getElementById('sendBtn');
      const form = this;
      
      // Get form data
      const formData = new FormData(form);
      
      // Show loading with progress updates
      loading.classList.add('active');
      const loadingText = document.getElementById('loadingText');
      sendBtn.disabled = true;
      sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
      
      // Update loading text
      if (loadingText) {
        loadingText.textContent = 'Connecting to gateway...';
        setTimeout(() => {
          if (loadingText) loadingText.textContent = 'Sending SMS...';
        }, 500);
      }
      
      // Create alert container if it doesn't exist
      let alertContainer = document.querySelector('.container .alert');
      if (!alertContainer) {
        alertContainer = document.createElement('div');
        alertContainer.className = 'alert';
        document.querySelector('.container').insertBefore(alertContainer, document.querySelector('.container > .stats-grid'));
      }
      
      // Send via AJAX
      fetch('<?= site_url('SMS/send_manual_ajax') ?>', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        loading.classList.remove('active');
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send SMS';
        
        if (data.success) {
          alertContainer.className = 'alert alert-success';
          alertContainer.innerHTML = '<i class="fas fa-check-circle"></i> <span>' + (data.message || 'SMS sent successfully!') + '</span>';
          
          // Clear form
          form.reset();
          document.getElementById('charCount').textContent = '0';
          document.getElementById('messagePreview').style.display = 'none';
          
          // Reload statistics
          loadStatistics();
        } else {
          alertContainer.className = 'alert alert-error';
          alertContainer.innerHTML = '<i class="fas fa-exclamation-circle"></i> <span>' + (data.error || 'Failed to send SMS') + '</span>';
        }
        
        // Scroll to top to show alert
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Auto-hide alert after 5 seconds
        setTimeout(() => {
          alertContainer.style.opacity = '0';
          setTimeout(() => alertContainer.remove(), 300);
        }, 5000);
      })
      .catch(error => {
        loading.classList.remove('active');
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send SMS';
        
        alertContainer.className = 'alert alert-error';
        alertContainer.innerHTML = '<i class="fas fa-exclamation-circle"></i> <span>Error: ' + error.message + '</span>';
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    });
    
    // AJAX form submission for bulk SMS
    document.getElementById('bulkSmsForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const form = this;
      const sendBtn = form.querySelector('button[type="submit"]');
      const originalText = sendBtn.innerHTML;
      
      // Get form data
      const formData = new FormData(form);
      
      // Show loading
      sendBtn.disabled = true;
      sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending Bulk SMS...';
      
      // Create progress indicator
      let progressDiv = document.getElementById('bulkProgress');
      if (!progressDiv) {
        progressDiv = document.createElement('div');
        progressDiv.id = 'bulkProgress';
        progressDiv.className = 'alert alert-info';
        progressDiv.style.marginTop = '15px';
        form.appendChild(progressDiv);
      }
      progressDiv.style.display = 'block';
      progressDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending bulk SMS, please wait...';
      
      // Create alert container
      let alertContainer = document.querySelector('.container .alert');
      if (!alertContainer) {
        alertContainer = document.createElement('div');
        alertContainer.className = 'alert';
        document.querySelector('.container').insertBefore(alertContainer, document.querySelector('.container > .stats-grid'));
      }
      
      // Add filter criteria to form data
      formData.append('filter_grade_level', document.getElementById('filter_grade_level').value);
      formData.append('filter_grade', document.getElementById('filter_grade').value);
      formData.append('filter_section', document.getElementById('filter_section').value);
      
      // Send via AJAX
      fetch('<?= site_url('SMS/send_bulk_manual_ajax') ?>', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        sendBtn.disabled = false;
        sendBtn.innerHTML = originalText;
        progressDiv.style.display = 'none';
        
        if (data.success) {
          let message = data.message || 'Bulk SMS sent successfully!';
          
          // Show debug info if available
          if (data.debug && !data.debug.bulk_log_saved) {
            message += '<br><small style="color: orange;">⚠️ Note: Bulk log may not have been saved. ' + (data.debug.error || 'Unknown error') + '</small>';
          }
          
          alertContainer.className = 'alert alert-success';
          alertContainer.innerHTML = '<i class="fas fa-check-circle"></i> <span>' + message + '</span>';
          
          // Clear form
          form.reset();
          document.getElementById('bulkCharCount').textContent = '0';
          document.getElementById('selectedCount').textContent = '0';
          
          // Reload statistics
          loadStatistics();
        } else {
          alertContainer.className = 'alert alert-error';
          alertContainer.innerHTML = '<i class="fas fa-exclamation-circle"></i> <span>' + (data.error || 'Failed to send bulk SMS') + '</span>';
        }
        
        // Scroll to top to show alert
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Auto-hide alert after 5 seconds
        setTimeout(() => {
          alertContainer.style.opacity = '0';
          setTimeout(() => alertContainer.remove(), 300);
        }, 5000);
      })
      .catch(error => {
        sendBtn.disabled = false;
        sendBtn.innerHTML = originalText;
        progressDiv.style.display = 'none';
        
        alertContainer.className = 'alert alert-error';
        alertContainer.innerHTML = '<i class="fas fa-exclamation-circle"></i> <span>Error: ' + error.message + '</span>';
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    });

    // Load statistics
    function loadStatistics() {
      fetch('<?= site_url('SMS/get_statistics') ?>')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            document.getElementById('stat-today').textContent = data.statistics.today || 0;
            document.getElementById('stat-month').textContent = data.statistics.month || 0;
            document.getElementById('stat-failed').textContent = data.statistics.failed_today || 0;
          }
        })
        .catch(error => console.error('Error loading statistics:', error));
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
      loadStatistics();
      updateMessagePreview();
    });
  </script>
</body>
</html>

