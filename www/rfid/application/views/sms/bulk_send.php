<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bulk SMS - Holy Family Academy</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial', sans-serif;
      background: #f5f5f5;
      color: #333;
    }

    .header {
      background: #2e8b57;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .nav {
      background: #3fa66a;
      padding: 15px;
      text-align: center;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .nav a {
      color: white;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 6px;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
      border: 2px solid transparent;
    }

    .nav a:hover {
      background: #2e8b57;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .nav a.active {
      background: #2e8b57;
      border-color: rgba(255,255,255,0.3);
      font-weight: 600;
    }

    .nav a i {
      font-size: 1rem;
    }

    .container {
      max-width: 1000px;
      margin: 20px auto;
      padding: 0 20px;
    }

    .card {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .card h2 {
      color: #2e8b57;
      margin-bottom: 20px;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #555;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 12px;
      border: 2px solid #ddd;
      border-radius: 4px;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
      outline: none;
      border-color: #2e8b57;
    }

    .form-group textarea {
      height: 120px;
      resize: vertical;
    }

    .form-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .btn {
      display: inline-block;
      padding: 12px 30px;
      background: #2e8b57;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      border: none;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn:hover {
      background: #3fa66a;
    }

    .btn i {
      font-size: 1rem;
    }

    .alert {
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 4px;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .info-box {
      background: #e7f3ff;
      border: 1px solid #b3d9ff;
      border-radius: 4px;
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

    .student-count {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 4px;
      margin-bottom: 20px;
      text-align: center;
    }

    .student-count strong {
      color: #2e8b57;
      font-size: 1.2rem;
    }

    .warning-box {
      background: #fff3cd;
      border: 1px solid #ffc107;
      border-radius: 4px;
      padding: 15px;
      margin-bottom: 20px;
    }

    .warning-box h4 {
      color: #856404;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1><i class="fas fa-bullhorn"></i> Bulk SMS</h1>
    <p>Holy Family Academy - Send Messages to Multiple Parents</p>
  </div>

  <div class="nav">
    <a href="<?= site_url('SMS') ?>"><i class="fas fa-home"></i> SMS Dashboard</a>
    <a href="<?= site_url('SMS/test') ?>"><i class="fas fa-vial"></i> Test SMS</a>
    <a href="<?= site_url('SMS/bulk_send') ?>" class="active"><i class="fas fa-bullhorn"></i> Bulk SMS</a>
    <a href="<?= site_url('SMS/send_manual') ?>"><i class="fas fa-envelope"></i> Send Manual</a>
    <a href="<?= site_url('SMSLogs') ?>"><i class="fas fa-list"></i> SMS Logs</a>
    <a href="<?= site_url('SMS/view_local_logs') ?>"><i class="fas fa-file-alt"></i> Local Logs</a>
    <a href="<?= site_url('SMS/settings') ?>"><i class="fas fa-cog"></i> Settings</a>
    <a href="<?= site_url('SMS/export_logs') ?>"><i class="fas fa-download"></i> Export</a>
    <a href="<?= site_url('Dashboard') ?>"><i class="fas fa-arrow-left"></i> Dashboard</a>
  </div>

  <div class="container">
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>

    <div class="student-count">
      <strong><i class="fas fa-users"></i> Total Students: <?= count($students) ?></strong>
    </div>

    <div class="warning-box">
      <h4><i class="fas fa-exclamation-triangle"></i> Important Notice</h4>
      <p>Bulk SMS will send messages to all selected students' guardians. Make sure to:</p>
      <ul style="margin-left: 20px; margin-top: 10px;">
        <li>Review your message before sending</li>
        <li>Use filters to target specific groups (grade/section)</li>
        <li>Test with a small group first if unsure</li>
        <li>Check SMS credits/balance before bulk operations</li>
      </ul>
    </div>

    <div class="card">
      <h2><i class="fas fa-paper-plane"></i> Send Bulk SMS</h2>
      
      <form method="post" action="<?= site_url('SMS/bulk_send') ?>">
        <div class="form-row">
          <div class="form-group">
            <label for="grade_filter"><i class="fas fa-layer-group"></i> Filter by Grade:</label>
            <select id="grade_filter" name="grade_filter">
              <option value="">All Grades</option>
              <?php 
              $grades = array_unique(array_column($students, 'grade'));
              sort($grades);
              foreach($grades as $grade): 
              ?>
                <option value="<?= $grade ?>"><?= $grade ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="section_filter"><i class="fas fa-users"></i> Filter by Section:</label>
            <select id="section_filter" name="section_filter">
              <option value="">All Sections</option>
              <?php 
              $sections = array_unique(array_column($students, 'section'));
              sort($sections);
              foreach($sections as $section): 
              ?>
                <option value="<?= $section ?>"><?= $section ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="message_type"><i class="fas fa-envelope"></i> Message Type:</label>
          <select id="message_type" name="message_type" required>
            <option value="entry">Entry Notification</option>
            <option value="exit">Exit Notification</option>
            <option value="custom">Custom Message</option>
            <option value="reminder">Reminder</option>
            <option value="emergency">Emergency Alert</option>
          </select>
        </div>

        <div class="form-group" id="custom_message_group" style="display: none;">
          <label for="custom_message"><i class="fas fa-edit"></i> Custom Message:</label>
          <textarea id="custom_message" name="custom_message" placeholder="Enter your custom message here..."></textarea>
          <small style="color: #666; display: block; margin-top: 5px;">
            <i class="fas fa-info-circle"></i> Use {name} to insert student name dynamically
          </small>
        </div>

        <div class="info-box">
          <h4><i class="fas fa-info-circle"></i> Message Preview</h4>
          <p id="message_preview" style="color: #666; font-style: italic;">
            Select a message type to see preview...
          </p>
        </div>

        <button type="submit" class="btn" onclick="return confirm('Are you sure you want to send bulk SMS to all selected students? This action cannot be undone.');">
          <i class="fas fa-paper-plane"></i> Send Bulk SMS
        </button>
      </form>
    </div>

    <div class="card">
      <h2><i class="fas fa-question-circle"></i> How It Works</h2>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
        <div>
          <h4><i class="fas fa-filter"></i> Step 1: Filter</h4>
          <p>Select grade and/or section to target specific student groups. Leave blank for all students.</p>
        </div>
        <div>
          <h4><i class="fas fa-envelope"></i> Step 2: Choose Type</h4>
          <p>Select message type (entry, exit, custom, reminder, or emergency).</p>
        </div>
        <div>
          <h4><i class="fas fa-paper-plane"></i> Step 3: Send</h4>
          <p>Review and send. System will send to all matching students' guardians.</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Show/hide custom message field
    document.getElementById('message_type').addEventListener('change', function() {
      const customGroup = document.getElementById('custom_message_group');
      if (this.value === 'custom') {
        customGroup.style.display = 'block';
        document.getElementById('custom_message').required = true;
      } else {
        customGroup.style.display = 'none';
        document.getElementById('custom_message').required = false;
        updatePreview();
      }
    });

    // Update message preview
    function updatePreview() {
      const type = document.getElementById('message_type').value;
      const preview = document.getElementById('message_preview');
      
      const messages = {
        'entry': 'Good day! Your child, {name}, has ENTERED Holy Family Academy at {time}. - HFA',
        'exit': 'Good day! Your child, {name}, has EXITED Holy Family Academy at {time}. - HFA',
        'custom': document.getElementById('custom_message').value || 'Your custom message will appear here...',
        'reminder': '📝 REMINDER: {name} - Important reminder message',
        'emergency': '🚨 EMERGENCY: {name} - Emergency situation. Please contact the school immediately.'
      };
      
      preview.textContent = messages[type] || 'Select a message type...';
    }

    document.getElementById('message_type').addEventListener('change', updatePreview);
    document.getElementById('custom_message').addEventListener('input', function() {
      if (document.getElementById('message_type').value === 'custom') {
        updatePreview();
      }
    });
  </script>
</body>
</html>

