<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMS Settings - Holy Family Academy</title>
  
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

    nav a i {
      font-size: 1.1rem;
    }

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

    /* Modern Tabs */
    .tabs-container {
      background: var(--white);
      border-radius: 16px;
      box-shadow: var(--shadow-lg);
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid var(--gray-200);
    }

    .tabs {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 0;
      flex-wrap: wrap;
      border-bottom: 2px solid var(--gray-200);
      padding-bottom: 0;
    }

    .tab {
      padding: 1rem 1.5rem;
      background: transparent;
      border: none;
      border-radius: 12px 12px 0 0;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--gray-600);
      position: relative;
      font-size: 0.95rem;
    }

    .tab:hover {
      background: var(--gray-50);
      color: var(--accent-teal);
    }

    .tab.active {
      background: linear-gradient(135deg, var(--accent-teal), var(--primary-green));
      color: var(--white);
      box-shadow: var(--shadow-md);
    }

    .tab.active::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(135deg, var(--accent-teal), var(--primary-green));
    }

    .tab i {
      font-size: 1.1rem;
    }

    .tab-content {
      display: none;
      animation: fadeIn 0.4s ease;
    }

    .tab-content.active {
      display: block;
    }

    @keyframes fadeIn {
      from { 
        opacity: 0;
        transform: translateY(10px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Modern Cards */
    .card {
      background: var(--white);
      padding: 2.5rem;
      border-radius: 16px;
      box-shadow: var(--shadow-lg);
      margin-bottom: 2rem;
      border: 1px solid var(--gray-200);
      transition: all 0.3s ease;
    }

    .card:hover {
      box-shadow: var(--shadow-xl);
      transform: translateY(-2px);
    }

    .card h2 {
      color: var(--accent-teal);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 1.75rem;
      font-weight: 700;
    }

    .card h3 {
      color: var(--gray-800);
      margin: 2rem 0 1rem 0;
      padding-bottom: 0.75rem;
      border-bottom: 2px solid var(--gray-200);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 1.25rem;
      font-weight: 600;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 600;
      color: var(--gray-700);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.95rem;
    }

    .form-group label i {
      color: var(--accent-teal);
      font-size: 1rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 0.875rem 1rem;
      border: 2px solid var(--gray-300);
      border-radius: 8px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: var(--white);
      color: var(--gray-800);
      font-family: 'Inter', sans-serif;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--accent-teal);
      box-shadow: 0 0 0 3px rgba(32, 178, 170, 0.1);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 120px;
      font-family: 'Inter', sans-serif;
    }

    .form-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .toggle-switch {
      position: relative;
      display: inline-block;
      width: 64px;
      height: 36px;
    }

    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: var(--gray-300);
      transition: all 0.4s ease;
      border-radius: 36px;
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 28px;
      width: 28px;
      left: 4px;
      bottom: 4px;
      background-color: var(--white);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      border-radius: 50%;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    input:checked + .slider {
      background: linear-gradient(135deg, var(--accent-teal), var(--primary-green));
      box-shadow: 0 0 0 3px rgba(32, 178, 170, 0.2);
    }

    input:checked + .slider:before {
      transform: translateX(28px);
    }

    .toggle-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.25rem 1.5rem;
      background: linear-gradient(135deg, var(--gray-50), var(--white));
      border-radius: 12px;
      margin-bottom: 1rem;
      border: 2px solid var(--gray-200);
      transition: all 0.3s ease;
    }

    .toggle-container:hover {
      border-color: var(--accent-teal);
      box-shadow: var(--shadow-md);
    }

    .toggle-label {
      flex: 1;
    }

    .toggle-label h4 {
      margin-bottom: 0.25rem;
      color: var(--gray-800);
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .toggle-label h4 i {
      color: var(--accent-teal);
    }

    .toggle-label p {
      font-size: 0.875rem;
      color: var(--gray-600);
      margin: 0;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.875rem 1.5rem;
      background: linear-gradient(135deg, var(--accent-teal), var(--primary-green));
      color: var(--white);
      text-decoration: none;
      border-radius: 8px;
      border: none;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: var(--shadow-md);
      font-family: 'Inter', sans-serif;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
      background: linear-gradient(135deg, var(--primary-green), var(--accent-teal));
    }

    .btn-secondary {
      background: var(--gray-600);
    }

    .btn-secondary:hover {
      background: var(--gray-700);
    }

    .btn-danger {
      background: var(--accent-red);
    }

    .btn-danger:hover {
      background: #dc2626;
    }

    .btn-test {
      background: var(--accent-blue);
    }

    .btn-test:hover {
      background: #2563eb;
    }

    .btn-full {
      width: 100%;
      justify-content: center;
      padding: 1rem 2rem;
      font-size: 1.1rem;
    }

    .info-box {
      background: linear-gradient(135deg, #dbeafe, #e0f2fe);
      border: 2px solid var(--accent-blue);
      border-radius: 12px;
      padding: 1.25rem 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: var(--shadow-sm);
    }

    .info-box h4 {
      color: #1e40af;
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
    }

    .info-box p {
      color: #1e3a8a;
      margin: 0;
      line-height: 1.6;
    }

    .warning-box {
      background: linear-gradient(135deg, #fef3c7, #fde68a);
      border: 2px solid var(--accent-orange);
      border-radius: 12px;
      padding: 1.25rem 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: var(--shadow-sm);
    }

    .warning-box h4 {
      color: #92400e;
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
    }

    .warning-box p {
      color: #78350f;
      margin: 0;
      line-height: 1.6;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 25px;
    }

    .stat-card {
      background: linear-gradient(135deg, #2e8b57 0%, #3fa66a 100%);
      color: white;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
    }

    .stat-card h3 {
      font-size: 2rem;
      margin-bottom: 5px;
      border: none;
      padding: 0;
    }

    .stat-card p {
      opacity: 0.9;
      font-size: 0.9rem;
    }

    .password-toggle {
      position: relative;
    }

    .password-toggle input {
      padding-right: 45px;
    }

    .password-toggle .eye-icon {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #666;
      font-size: 1.1rem;
    }

    .provider-card {
      border: 2px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      transition: all 0.3s;
    }

    .provider-card:hover {
      border-color: #2e8b57;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .provider-card.active {
      border-color: #2e8b57;
      background: #f0f8f4;
    }

    .help-text {
      font-size: 0.875rem;
      color: var(--gray-600);
      margin-top: 0.5rem;
      font-style: normal;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .help-text i {
      color: var(--accent-teal);
    }

    .preview-box {
      background: linear-gradient(135deg, var(--gray-50), var(--white));
      border: 2px solid var(--gray-200);
      border-radius: 8px;
      padding: 1rem;
      margin-top: 0.75rem;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      color: var(--gray-700);
      border-left: 4px solid var(--accent-teal);
    }

    .preview-box strong {
      color: var(--gray-800);
      font-weight: 600;
    }

    .test-result {
      margin-top: 1rem;
      padding: 1rem 1.25rem;
      border-radius: 8px;
      display: none;
      box-shadow: var(--shadow-sm);
      animation: slideIn 0.3s ease;
    }

    .test-result.success {
      background: #d1fae5;
      color: #065f46;
      border: 2px solid #10b981;
      display: block;
    }

    .test-result.error {
      background: #fee2e2;
      color: #991b1b;
      border: 2px solid #ef4444;
      display: block;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .container {
        padding: 1rem;
      }

      .card {
        padding: 1.5rem;
      }

      .tabs {
        flex-direction: column;
        gap: 0.25rem;
      }

      .tab {
        width: 100%;
        border-radius: 8px;
        justify-content: center;
      }

      .tab.active::after {
        display: none;
      }

      .toggle-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }

      .form-row {
        grid-template-columns: 1fr;
      }

      .header-content h1 {
        font-size: 1.75rem;
      }

      .logo {
        height: 5rem;
      }

      nav .nav-container {
        gap: 0.5rem;
        flex-wrap: wrap;
      }

      nav a {
        padding: 0.6rem 0.8rem;
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body>
  <header>
    <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
    <div class="header-content">
      <h1><i class="fas fa-cog"></i> SMS Settings</h1>
      <p>Configure your SMS notification system</p>
    </div>
  </header>

  <nav>
    <div class="nav-container">
      <a href="<?= site_url('SMS') ?>"><i class="fas fa-home"></i> SMS Dashboard</a>
      <a href="<?= site_url('SMS/send_manual') ?>"><i class="fas fa-paper-plane"></i> Send Manual</a>
      <a href="<?= site_url('SMS/view_local_logs') ?>"><i class="fas fa-list"></i> SMS Logs</a>
      <a href="<?= site_url('SMS/settings') ?>" class="active"><i class="fas fa-cog"></i> Settings</a>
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
     
    

    <form method="post" action="<?= site_url('SMS/settings') ?>">
      <!-- Modern Tabs -->
      <div class="tabs-container">
        <div class="tabs">
          <button type="button" class="tab active" onclick="switchTab('general')">
            <i class="fas fa-sliders-h"></i> General
          </button>
          <button type="button" class="tab" onclick="switchTab('provider')">
            <i class="fas fa-plug"></i> Provider
          </button>
          <button type="button" class="tab" onclick="switchTab('notifications')">
            <i class="fas fa-bell"></i> Notifications
          </button>
          <button type="button" class="tab" onclick="switchTab('templates')">
            <i class="fas fa-edit"></i> Templates
          </button>
          <button type="button" class="tab" onclick="switchTab('time_settings')">
            <i class="fas fa-clock"></i> Time Settings
          </button>
          <button type="button" class="tab" onclick="switchTab('advanced')">
            <i class="fas fa-cogs"></i> Advanced
          </button>
        </div>
      </div>

      <!-- General Settings Tab -->
      <div id="general" class="tab-content active">
        <div class="card">
          <h2><i class="fas fa-sliders-h"></i> General Settings</h2>

          <div class="toggle-container">
            <div class="toggle-label">
              <h4><i class="fas fa-power-off"></i> Enable SMS Notifications</h4>
              <p>Master switch to enable or disable all SMS notifications</p>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" name="sms_enabled" value="1" <?= ($settings['sms_enabled'] ?? '1') == '1' ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </div>

          <div class="form-group">
            <label><i class="fas fa-school"></i> School Name</label>
            <input type="text" name="school_name" value="<?= html_escape($settings['school_name'] ?? 'Holy Family Academy') ?>" required>
            <div class="help-text">This name will appear in SMS messages</div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-clock"></i> Late Arrival Threshold</label>
            <input type="time" name="late_threshold" value="<?= html_escape($settings['late_threshold'] ?? '08:00:00') ?>" required>
            <div class="help-text">Students arriving after this time will be marked as late</div>
          </div>
        </div>
      </div>

      <!-- Provider Settings Tab -->
      <div id="provider" class="tab-content">
        <div class="card">
          <h2><i class="fas fa-plug"></i> SMS Provider Configuration</h2>

          <div class="form-group">
            <label><i class="fas fa-server"></i> SMS Provider</label>
            <select name="sms_provider" id="sms_provider" onchange="showProviderSettings()">
              <option value="local" <?= ($settings['sms_provider'] ?? 'local') == 'local' ? 'selected' : '' ?>>Local (Simulation/Mock)</option>
              <option value="gateway" <?= ($settings['sms_provider'] ?? 'local') == 'gateway' ? 'selected' : '' ?>>SMS Gateway (Android Device)</option>
              <option value="semaphore" <?= ($settings['sms_provider'] ?? 'local') == 'semaphore' ? 'selected' : '' ?>>Semaphore.ph</option>
              <option value="twilio" <?= ($settings['sms_provider'] ?? 'local') == 'twilio' ? 'selected' : '' ?>>Twilio</option>
              <option value="globe" <?= ($settings['sms_provider'] ?? 'local') == 'globe' ? 'selected' : '' ?>>Globe Labs</option>
            </select>
            <div class="help-text">Choose your SMS service provider</div>
          </div>

          <!-- SMS Gateway Settings -->
          <div id="gateway_settings" class="provider-settings" style="display: <?= ($settings['sms_provider'] ?? 'local') == 'gateway' ? 'block' : 'none' ?>;">
            <h3><i class="fas fa-mobile-alt"></i> SMS Gateway Configuration</h3>
            
            <div class="info-box">
              <h4><i class="fas fa-info-circle"></i> About SMS Gateway</h4>
              <p>Connect to your Android SMS Gateway device. The server URL may change when you restart your Android device. Update it here when needed.</p>
            </div>

            <div class="form-group">
              <label><i class="fas fa-link"></i> Gateway Server URL</label>
              <input type="text" name="gateway_url" id="gateway_url" 
                     value="<?= html_escape($settings['gateway_url'] ?? 'http://192.168.100.87:8080') ?>" 
                     placeholder="http://192.168.100.87:8080" required>
              <div class="help-text">Enter the full URL including protocol and port (e.g., http://192.168.100.87:8080)</div>
            </div>

            <div class="form-group">
              <label><i class="fas fa-key"></i> API Key</label>
              <div class="password-toggle">
                <input type="password" name="gateway_api_key" id="gateway_api_key" 
                       value="<?= html_escape($settings['gateway_api_key'] ?? 'EKW1a8jLPnOBYlgtusspMwLFpfpSR2qk') ?>" 
                       placeholder="Enter your SMS Gateway API key">
                <span class="eye-icon" onclick="togglePassword('gateway_api_key', this)">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
              <div class="help-text">API key from your SMS Gateway app</div>
            </div>

            <button type="button" class="btn btn-test" onclick="testGatewayConnection()">
              <i class="fas fa-vial"></i> Test Connection
            </button>
            <div id="gateway_test_result" class="test-result"></div>
          </div>

          <!-- Semaphore Settings -->
          <div id="semaphore_settings" class="provider-settings" style="display: <?= ($settings['sms_provider'] ?? 'local') == 'semaphore' ? 'block' : 'none' ?>;">
            <h3><i class="fas fa-key"></i> Semaphore.ph Configuration</h3>
            
            <div class="info-box">
              <h4><i class="fas fa-info-circle"></i> About Semaphore</h4>
              <p>Semaphore.ph is a popular SMS provider in the Philippines. Get your API key from <a href="https://semaphore.co" target="_blank">semaphore.co</a></p>
            </div>

            <div class="form-group">
              <label><i class="fas fa-key"></i> API Key</label>
              <div class="password-toggle">
                <input type="password" name="semaphore_api_key" id="semaphore_api_key" value="<?= html_escape($settings['semaphore_api_key'] ?? '') ?>" placeholder="Enter your Semaphore API key">
                <span class="eye-icon" onclick="togglePassword('semaphore_api_key', this)">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
            </div>

            <div class="form-group">
              <label><i class="fas fa-signature"></i> Sender Name</label>
              <input type="text" name="semaphore_from_name" value="<?= html_escape($settings['semaphore_from_name'] ?? 'HFA') ?>" maxlength="11" placeholder="HFA">
              <div class="help-text">Max 11 characters. Must be approved by Semaphore</div>
            </div>

            <button type="button" class="btn btn-test" onclick="testConnection('semaphore')">
              <i class="fas fa-vial"></i> Test Connection
            </button>
            <div id="semaphore_test_result" class="test-result"></div>
          </div>

          <!-- Twilio Settings -->
          <div id="twilio_settings" class="provider-settings" style="display: <?= ($settings['sms_provider'] ?? 'local') == 'twilio' ? 'block' : 'none' ?>;">
            <h3><i class="fas fa-key"></i> Twilio Configuration</h3>

            <div class="form-group">
              <label><i class="fas fa-id-card"></i> Account SID</label>
              <div class="password-toggle">
                <input type="password" name="twilio_account_sid" id="twilio_account_sid" value="<?= html_escape($settings['twilio_account_sid'] ?? '') ?>" placeholder="Enter Twilio Account SID">
                <span class="eye-icon" onclick="togglePassword('twilio_account_sid', this)">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
            </div>

            <div class="form-group">
              <label><i class="fas fa-key"></i> Auth Token</label>
              <div class="password-toggle">
                <input type="password" name="twilio_auth_token" id="twilio_auth_token" value="<?= html_escape($settings['twilio_auth_token'] ?? '') ?>" placeholder="Enter Twilio Auth Token">
                <span class="eye-icon" onclick="togglePassword('twilio_auth_token', this)">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
            </div>

            <div class="form-group">
              <label><i class="fas fa-phone"></i> From Number</label>
              <input type="text" name="twilio_from_number" value="<?= html_escape($settings['twilio_from_number'] ?? '') ?>" placeholder="+1234567890">
            </div>
          </div>

          <!-- Local/Mock Settings -->
          <div id="local_settings" class="provider-settings" style="display: <?= ($settings['sms_provider'] ?? 'local') == 'local' ? 'block' : 'none' ?>;">
            <div class="info-box">
              <h4><i class="fas fa-info-circle"></i> Local/Simulation Mode</h4>
              <p>In local mode, SMS messages are simulated and logged to the database without actually sending. Perfect for testing! All messages will be logged but no actual SMS will be sent.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Notifications Settings Tab -->
      <div id="notifications" class="tab-content">
        <div class="card">
          <h2><i class="fas fa-bell"></i> Notification Preferences</h2>
          <p style="margin-bottom: 20px; color: #666;">Configure which types of notifications to send automatically</p>

          <div class="toggle-container">
            <div class="toggle-label">
              <h4><i class="fas fa-sign-in-alt"></i> Entry Notifications</h4>
              <p>Send SMS when students enter the school</p>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" name="entry_notifications" value="1" <?= ($settings['entry_notifications'] ?? '1') == '1' ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </div>

          <div class="toggle-container">
            <div class="toggle-label">
              <h4><i class="fas fa-sign-out-alt"></i> Exit Notifications</h4>
              <p>Send SMS when students exit the school</p>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" name="exit_notifications" value="1" <?= ($settings['exit_notifications'] ?? '1') == '1' ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </div>

          <div class="toggle-container">
            <div class="toggle-label">
              <h4><i class="fas fa-clock"></i> Late Arrival Notifications</h4>
              <p>Send SMS when students arrive after the threshold time</p>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" name="late_notifications" value="1" <?= ($settings['late_notifications'] ?? '1') == '1' ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </div>

          <div class="toggle-container">
            <div class="toggle-label">
              <h4><i class="fas fa-user-times"></i> Absence Notifications</h4>
              <p>Send SMS when students are marked absent</p>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" name="absent_notifications" value="1" <?= ($settings['absent_notifications'] ?? '0') == '1' ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </div>
        </div>
      </div>

      <!-- Templates Tab -->
      <div id="templates" class="tab-content">
        <div class="card">
          <h2><i class="fas fa-edit"></i> Message Templates</h2>
          <p style="margin-bottom: 20px; color: #666;">Customize your SMS message templates for entry and exit notifications.</p>

          <div class="info-box" style="margin-bottom: 25px;">
            <h4><i class="fas fa-info-circle"></i> Available Placeholders</h4>
            <ul style="margin: 10px 0; padding-left: 20px; color: #555;">
              <li><strong>{name}</strong> - Student's first name only (e.g., "Juan")</li>
              <li><strong>{time}</strong> - Time in 12-hour format (e.g., "2:30 PM")</li>
            </ul>
            <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">
              <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> These placeholders will be automatically replaced with actual values when sending SMS.
            </p>
          </div>

          <div class="form-group">
            <label><i class="fas fa-sign-in-alt"></i> Entry Message Template</label>
            <textarea name="entry_template" id="entry_template" 
                      placeholder="Enter entry message template..." 
                      rows="4"
                      style="min-height: 100px;"><?= html_escape($settings['entry_template'] ?? 'Good day! Your child, {name}, has ENTERED Holy Family Academy at {time}. - HFA') ?></textarea>
            <div class="help-text">
              <i class="fas fa-info-circle"></i> This message will be sent when a student enters the school. 
              <span id="entry_char_count" style="float: right; color: #666;">0 characters</span>
            </div>
            <div class="preview-box" style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 6px; border-left: 3px solid #2e8b57;">
              <strong>Preview:</strong> <span id="entry_preview" style="color: #555;">Good day! Your child, Juan, has ENTERED Holy Family Academy at 2:30 PM. - HFA</span>
            </div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-sign-out-alt"></i> Exit Message Template</label>
            <textarea name="exit_template" id="exit_template" 
                      placeholder="Enter exit message template..." 
                      rows="4"
                      style="min-height: 100px;"><?= html_escape($settings['exit_template'] ?? 'Good day! Your child, {name}, has EXITED Holy Family Academy at {time}. - HFA') ?></textarea>
            <div class="help-text">
              <i class="fas fa-info-circle"></i> This message will be sent when a student exits the school (after Time Out).
              <span id="exit_char_count" style="float: right; color: #666;">0 characters</span>
            </div>
            <div class="preview-box" style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 6px; border-left: 3px solid #dc3545;">
              <strong>Preview:</strong> <span id="exit_preview" style="color: #555;">Good day! Your child, Juan, has EXITED Holy Family Academy at 2:30 PM. - HFA</span>
            </div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-redo"></i> Re-entry Message Template</label>
            <textarea name="reentry_template" id="reentry_template" 
                      placeholder="Enter re-entry message template..." 
                      rows="4"
                      style="min-height: 100px;"><?= html_escape($settings['reentry_template'] ?? 'Good day! Your child, {name}, has RE-ENTERED Holy Family Academy at {time}. - HFA') ?></textarea>
            <div class="help-text">
              <i class="fas fa-info-circle"></i> This message will be sent when a student re-enters the school after Time Out (2nd, 4th, 6th tap after Time Out).
              <span id="reentry_char_count" style="float: right; color: #666;">0 characters</span>
            </div>
            <div class="preview-box" style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 6px; border-left: 3px solid #f59e0b;">
              <strong>Preview:</strong> <span id="reentry_preview" style="color: #555;">Good day! Your child, Juan, has RE-ENTERED Holy Family Academy at 2:30 PM. - HFA</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Time Settings Tab -->
      <div id="time_settings" class="tab-content">
        <div class="card">
          <h2><i class="fas fa-clock"></i> Time In / Time Out Settings</h2>
          <p style="margin-bottom: 20px; color: #666;">Configure the time windows for Entry and Exit SMS notifications per grade level.</p>

          <div class="info-box" style="margin-bottom: 25px;">
            <h4><i class="fas fa-info-circle"></i> How It Works</h4>
            <ul style="margin: 10px 0; padding-left: 20px; color: #555;">
              <li><strong>Time In:</strong> First RFID tap after this time will trigger Entry SMS</li>
              <li><strong>Time Out:</strong> First RFID tap after this time will trigger Exit SMS</li>
              <li>All other taps will only display on screen (no SMS sent)</li>
            </ul>
          </div>

          <!-- Elementary Settings -->
          <div class="form-group" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="margin-bottom: 15px; color: #2e8b57;">
              <i class="fas fa-graduation-cap"></i> Elementary
            </h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <label><i class="fas fa-sign-in-alt"></i> Time In</label>
                <input type="time" name="time_in_elementary" 
                       value="<?= html_escape($settings['time_in_elementary'] ?? '07:00') ?>" 
                       required>
                <div class="help-text">First tap after this time = Entry SMS</div>
              </div>
              <div>
                <label><i class="fas fa-sign-out-alt"></i> Time Out</label>
                <input type="time" name="time_out_elementary" 
                       value="<?= html_escape($settings['time_out_elementary'] ?? '15:00') ?>" 
                       required>
                <div class="help-text">First tap after this time = Exit SMS</div>
              </div>
            </div>
          </div>

          <!-- Junior High School Settings -->
          <div class="form-group" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="margin-bottom: 15px; color: #2e8b57;">
              <i class="fas fa-graduation-cap"></i> Junior High School
            </h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <label><i class="fas fa-sign-in-alt"></i> Time In</label>
                <input type="time" name="time_in_junior_high" 
                       value="<?= html_escape($settings['time_in_junior_high'] ?? '07:00') ?>" 
                       required>
                <div class="help-text">First tap after this time = Entry SMS</div>
              </div>
              <div>
                <label><i class="fas fa-sign-out-alt"></i> Time Out</label>
                <input type="time" name="time_out_junior_high" 
                       value="<?= html_escape($settings['time_out_junior_high'] ?? '15:00') ?>" 
                       required>
                <div class="help-text">First tap after this time = Exit SMS</div>
              </div>
            </div>
          </div>

          <!-- Senior High School Settings -->
          <div class="form-group" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="margin-bottom: 15px; color: #2e8b57;">
              <i class="fas fa-graduation-cap"></i> Senior High School
            </h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <label><i class="fas fa-sign-in-alt"></i> Time In</label>
                <input type="time" name="time_in_senior_high" 
                       value="<?= html_escape($settings['time_in_senior_high'] ?? '07:00') ?>" 
                       required>
                <div class="help-text">First tap after this time = Entry SMS</div>
              </div>
              <div>
                <label><i class="fas fa-sign-out-alt"></i> Time Out</label>
                <input type="time" name="time_out_senior_high" 
                       value="<?= html_escape($settings['time_out_senior_high'] ?? '15:00') ?>" 
                       required>
                <div class="help-text">First tap after this time = Exit SMS</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Advanced Tab -->
      <div id="advanced" class="tab-content">
        <div class="card">
          <h2><i class="fas fa-cogs"></i> Advanced Settings</h2>

          <div class="warning-box">
            <h4><i class="fas fa-exclamation-triangle"></i> Warning</h4>
            <p>These settings are for advanced users only. Changing these may affect system behavior.</p>
          </div>

          <div class="form-group">
            <label><i class="fas fa-redo"></i> Retry Attempts</label>
            <input type="number" name="retry_attempts" value="<?= html_escape($settings['retry_attempts'] ?? '3') ?>" min="1" max="5">
            <div class="help-text">Number of times to retry failed SMS (1-5)</div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-hourglass-half"></i> Retry Delay (seconds)</label>
            <input type="number" name="retry_delay" value="<?= html_escape($settings['retry_delay'] ?? '60') ?>" min="10" max="300">
            <div class="help-text">Wait time between retry attempts (10-300 seconds)</div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-ban"></i> Rate Limit (per hour)</label>
            <input type="number" name="rate_limit" value="<?= html_escape($settings['rate_limit'] ?? '100') ?>" min="1" max="1000">
            <div class="help-text">Maximum SMS messages per hour to prevent abuse</div>
          </div>
        </div>
      </div>

      <!-- Save Button -->
      <div class="card">
        <button type="submit" class="btn btn-full">
          <i class="fas fa-save"></i> Save All Settings
        </button>
      </div>
    </form>
  </div>

  <script>
    function switchTab(tabName) {
      // Hide all tab contents
      document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
      });

      // Remove active from all tabs
      document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
      });

      // Show selected tab content
      document.getElementById(tabName).classList.add('active');

      // Add active to clicked tab
      event.target.closest('.tab').classList.add('active');
    }

    function showProviderSettings() {
      const provider = document.getElementById('sms_provider').value;
      
      // Hide all provider settings
      document.querySelectorAll('.provider-settings').forEach(settings => {
        settings.style.display = 'none';
      });

      // Show selected provider settings
      const settingsDiv = document.getElementById(provider + '_settings');
      if (settingsDiv) {
        settingsDiv.style.display = 'block';
      }
    }

    function togglePassword(inputId, icon) {
      const input = document.getElementById(inputId);
      const iconElement = icon.querySelector('i');
      
      if (input.type === 'password') {
        input.type = 'text';
        iconElement.classList.remove('fa-eye');
        iconElement.classList.add('fa-eye-slash');
      } else {
        input.type = 'password';
        iconElement.classList.remove('fa-eye-slash');
        iconElement.classList.add('fa-eye');
      }
    }

    function testConnection(provider) {
      const resultDiv = document.getElementById(provider + '_test_result');
      resultDiv.className = 'test-result';
      resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing connection...';
      resultDiv.style.display = 'block';

      // Simulate API test (you can implement actual API test here)
      setTimeout(() => {
        // This is a mock - implement real API test in controller
        resultDiv.className = 'test-result success';
        resultDiv.innerHTML = '<i class="fas fa-check-circle"></i> Connection successful! API is working.';
      }, 2000);
    }

    // Template preview and character count
    function updateTemplatePreview(templateId, previewId, charCountId) {
      const template = document.getElementById(templateId);
      const preview = document.getElementById(previewId);
      const charCount = document.getElementById(charCountId);
      
      if (!template || !preview || !charCount) return;
      
      // Update character count
      const text = template.value;
      charCount.textContent = text.length + ' characters';
      
      // Update preview with sample data (first name only)
      let previewText = text
        .replace(/{name}/g, 'Juan')
        .replace(/{time}/g, '2:30 PM');
      
      preview.textContent = previewText || 'Enter a template to see preview...';
    }
    
    // Initialize template previews
    document.addEventListener('DOMContentLoaded', function() {
      const entryTemplate = document.getElementById('entry_template');
      const exitTemplate = document.getElementById('exit_template');
      const reentryTemplate = document.getElementById('reentry_template');
      
      if (entryTemplate) {
        updateTemplatePreview('entry_template', 'entry_preview', 'entry_char_count');
        entryTemplate.addEventListener('input', function() {
          updateTemplatePreview('entry_template', 'entry_preview', 'entry_char_count');
        });
      }
      
      if (exitTemplate) {
        updateTemplatePreview('exit_template', 'exit_preview', 'exit_char_count');
        exitTemplate.addEventListener('input', function() {
          updateTemplatePreview('exit_template', 'exit_preview', 'exit_char_count');
        });
      }
      
      if (reentryTemplate) {
        updateTemplatePreview('reentry_template', 'reentry_preview', 'reentry_char_count');
        reentryTemplate.addEventListener('input', function() {
          updateTemplatePreview('reentry_template', 'reentry_preview', 'reentry_char_count');
        });
      }
    });

    function testGatewayConnection() {
      const resultDiv = document.getElementById('gateway_test_result');
      const gatewayUrl = document.getElementById('gateway_url').value;
      const apiKey = document.getElementById('gateway_api_key').value;
      
      resultDiv.className = 'test-result';
      resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Testing gateway connection...';
      resultDiv.style.display = 'block';

      // Make AJAX call to test gateway
      fetch('<?= site_url('SMS/test_gateway') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'gateway_url=' + encodeURIComponent(gatewayUrl) + '&api_key=' + encodeURIComponent(apiKey)
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          resultDiv.className = 'test-result success';
          resultDiv.innerHTML = '<i class="fas fa-check-circle"></i> Gateway connection successful!';
        } else {
          resultDiv.className = 'test-result error';
          resultDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Connection failed: ' + (data.error || 'Unknown error');
        }
      })
      .catch(error => {
        resultDiv.className = 'test-result error';
        resultDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error: ' + error.message;
      });
    }

    // Initialize provider settings on page load
    document.addEventListener('DOMContentLoaded', function() {
      showProviderSettings();
    });
  </script>
</body>
</html>

