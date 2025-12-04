<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Test SMS - Holy Family Academy</title>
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
      max-width: 800px;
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
    }

    .btn:hover {
      background: #3fa66a;
    }

    .btn-secondary {
      background: #6c757d;
    }

    .btn-secondary:hover {
      background: #5a6268;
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

    .alert-info {
      background: #d1ecf1;
      color: #0c5460;
      border: 1px solid #bee5eb;
    }

    .sample-messages {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 4px;
      padding: 20px;
      margin-top: 20px;
    }

    .sample-messages h4 {
      color: #2e8b57;
      margin-bottom: 15px;
    }

    .message-example {
      background: white;
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 15px;
      margin: 10px 0;
      font-family: 'Courier New', monospace;
      font-size: 14px;
    }

    .phone-format {
      font-size: 12px;
      color: #666;
      margin-top: 5px;
    }

    .test-info {
      background: #e7f3ff;
      border: 1px solid #b3d9ff;
      border-radius: 4px;
      padding: 15px;
      margin-bottom: 20px;
    }

    .test-info h4 {
      color: #0066cc;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>🧪 Test SMS</h1>
    <p>Holy Family Academy - SMS Testing</p>
  </div>

  <div class="nav">
    <a href="<?= site_url('SMS') ?>"><i class="fas fa-home"></i> SMS Dashboard</a>
    <a href="<?= site_url('SMS/test') ?>" style="background: #2e8b57;"><i class="fas fa-vial"></i> Test SMS</a>
    <a href="<?= site_url('SMS/bulk_send') ?>"><i class="fas fa-bullhorn"></i> Bulk SMS</a>
    <a href="<?= site_url('SMS/view_local_logs') ?>"><i class="fas fa-file-alt"></i> Local Logs</a>
    <a href="<?= site_url('SMS/settings') ?>"><i class="fas fa-cog"></i> Settings</a>
    <a href="<?= site_url('Dashboard') ?>"><i class="fas fa-arrow-left"></i> Dashboard</a>
  </div>

  <div class="container">
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-error">
        <?= $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>


    <div class="card">
      <h2>📱 Send Test SMS</h2>
      
      <form method="post" action="<?= site_url('SMS/test') ?>">
        <div class="form-group">
          <label for="phone_number">📞 Phone Number:</label>
          <input type="text" id="phone_number" name="phone_number" placeholder="e.g., 09123456789" required>
          <div class="phone-format">
            Supports formats: 09123456789, 9123456789, +639123456789
          </div>
        </div>

        <div class="form-group">
          <label for="message">💬 Message:</label>
          <textarea id="message" name="message" placeholder="Enter your test message here..." required>Test SMS from Holy Family Academy RFID System - This is a test message sent at <?= date('h:i A, M d, Y') ?></textarea>
        </div>

        <button type="submit" class="btn">🚀 Send Test SMS</button>
      </form>
<!-- 
      <div class="sample-messages">
        <h4>📝 Sample Messages for Testing</h4>
        
        <div class="message-example">
          <strong>Entry Notification:</strong><br>
          ✅ John Doe has entered Holy Family Academy at 7:30 AM on Jan 15, 2025. Have a great day!
        </div>
        
        <div class="message-example">
          <strong>Late Arrival:</strong><br>
          ⚠️ John Doe arrived late at 8:15 AM on Jan 15, 2025. Please ensure punctuality.
        </div>
        
        <div class="message-example">
          <strong>Emergency Alert:</strong><br>
          🚨 EMERGENCY: John Doe - Student needs immediate attention. Please contact the school immediately.
        </div>
        
        <div class="message-example">
          <strong>Custom Reminder:</strong><br>
          📱 John Doe: Parent-teacher meeting tomorrow at 3:00 PM. Please attend.
        </div>
      </div>
    </div>

    <div class="card">
      <h2>🎯 Quick Test Options</h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
        <div>
          <h4>📞 Test Phone Numbers</h4>
          <ul>
            <li>09123456789</li>
            <li>9123456789</li>
            <li>+639123456789</li>
            <li>09987654321</li>
          </ul>
        </div>
        
        <div>
          <h4>🧪 Test Scenarios</h4>
          <ul>
            <li>Test with your own number</li>
            <li>Test different message lengths</li>
            <li>Test special characters</li>
            <li>Test emoji messages</li>
          </ul>
        </div>
        
        <div>
          <h4>📊 What to Check</h4>
          <ul>
            <li>Message formatting</li>
            <li>Phone number formatting</li>
            <li>Timing simulation</li>
            <li>Log file creation</li>
          </ul>
        </div>
      </div>
      -->
      
    </div>
  </div>
</body>
</html> 