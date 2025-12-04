<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register Teacher - RFID Timekeeping</title>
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
    .header-content h1 { font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
    .header-content p { font-size: 1rem; opacity: 0.9; }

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

    nav a:hover, nav a.active {
      background: #20B2AA;
      color: var(--white);
      transform: translateY(-2px);
      border-color: #20B2AA;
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

    .card {
      background: var(--white);
      border-radius: 0.875rem;
      padding: 2rem;
      box-shadow: 0 6px 12px rgba(0,0,0,0.08);
      border: 2px solid rgba(16, 185, 129, 0.1);
      max-width: 600px;
      margin: 0 auto;
    }

    .card-header {
      text-align: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--gray-200);
    }

    .card-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #2E6B3D;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      margin-bottom: 0.5rem;
    }

    .card-subtitle {
      color: var(--gray-600);
      font-size: 1rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    .form-group h3 {
      font-size: 0.9375rem;
      font-weight: 600;
      color: #1e5631;
      display: flex;
      align-items: center;
      gap: 0.625rem;
      padding: 0.75rem 1rem;
      margin-bottom: 1.25rem;
      background: linear-gradient(135deg, #d1f4e0 0%, #b8eacc 100%);
      border-radius: 10px;
      border-left: 4px solid #2E6B3D;
    }

    .form-group h3 i {
      color: #2E6B3D;
      font-size: 1rem;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: white;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    label {
      font-weight: 500;
      color: var(--gray-700);
      margin-bottom: 0.5rem;
      display: block;
      font-size: 0.95rem;
    }

    label.required::after {
      content: " *";
      color: var(--accent-red);
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 0.875rem 1.125rem;
      border-radius: 10px;
      border: 2px solid #e5e7eb;
      background: var(--white);
      font-size: 0.9375rem;
      outline: none;
      transition: all 0.2s ease;
      font-family: inherit;
    }

    input[type="text"]:focus, input[type="password"]:focus {
      border-color: #2E6B3D;
      box-shadow: 0 0 0 3px rgba(46, 107, 61, 0.1);
      background: #eef8f1;
    }

    .field-help {
      font-size: 0.8rem;
      color: var(--gray-500);
      margin-top: 0.25rem;
      font-style: italic;
    }

    .error-field {
      border-color: var(--accent-red) !important;
      background-color: #fef2f2 !important;
    }

    .valid-field {
      border-color: #2E6B3D !important;
      background-color: #f0fdf4 !important;
    }

    .error-message {
      color: var(--accent-red);
      font-weight: 500;
      font-size: 0.85rem;
      margin-top: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .button-container {
      display: flex;
      justify-content: space-between;
      gap: 1rem;
      margin-top: 2rem;
      padding-top: 2rem;
      border-top: 2px solid var(--gray-200);
    }

    .btn {
      padding: 0.875rem 1.75rem;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.9375rem;
      cursor: pointer;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.625rem;
      text-decoration: none;
      border: none;
      text-align: center;
      min-width: 180px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
      color: var(--white);
      border: none;
      box-shadow: 0 2px 8px rgba(46, 107, 61, 0.25);
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #245230 0%, #1a3d23 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(46, 107, 61, 0.4);
    }

    .btn-secondary {
      background: var(--white);
      color: var(--gray-700);
      border: 2px solid var(--gray-300);
    }

    .btn-secondary:hover {
      background: var(--gray-50);
      border-color: var(--gray-400);
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
      
      .button-container {
        flex-direction: column;
      }
      
      .btn {
        width: 100%;
        min-width: auto;
      }
    }
  </style>
</head>
<body>

<header>
  <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
  <div class="header-content">
    <h1><i class="fas fa-user-plus"></i> Register Teacher</h1>
    <p>Create a new teacher account for the RFID system</p>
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
  <div class="card">
    
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?= $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?= $this->session->flashdata('error'); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('ManageTeachers/register'); ?>" id="teacherForm">
      
      <div class="form-grid">
        
        <!-- Teacher Information -->
        <div class="form-group full-width">
          <h3><i class="fas fa-user-graduate"></i> Teacher Information</h3>
        </div>

        <div class="form-group">
          <label for="first_name" class="required">First Name</label>
          <input type="text" name="first_name" id="first_name" 
                 value="<?= $this->session->flashdata('old_input')['first_name'] ?? '' ?>"
                 pattern="[A-Za-z\s]+" required 
                 placeholder="Enter first name"
                 class="<?= form_error('first_name') ? 'error-field' : '' ?>">
          <div class="field-help">Letters only</div>
          <div class="error-message" id="first_name_error" style="display: none;"></div>
          <?php if (form_error('first_name')): ?>
            <div class="error-message"><?= form_error('first_name'); ?></div>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="middle_name" class="required">Middle Name</label>
          <input type="text" name="middle_name" id="middle_name" 
                 value="<?= $this->session->flashdata('old_input')['middle_name'] ?? '' ?>"
                 pattern="[A-Za-z\s]+" required 
                 placeholder="Enter middle name"
                 class="<?= form_error('middle_name') ? 'error-field' : '' ?>">
          <div class="field-help">Letters only</div>
          <div class="error-message" id="middle_name_error" style="display: none;"></div>
          <?php if (form_error('middle_name')): ?>
            <div class="error-message"><?= form_error('middle_name'); ?></div>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="last_name" class="required">Last Name</label>
          <input type="text" name="last_name" id="last_name" 
                 value="<?= $this->session->flashdata('old_input')['last_name'] ?? '' ?>"
                 pattern="[A-Za-z\s]+" required 
                 placeholder="Enter last name"
                 class="<?= form_error('last_name') ? 'error-field' : '' ?>">
          <div class="field-help">Letters only</div>
          <div class="error-message" id="last_name_error" style="display: none;"></div>
          <?php if (form_error('last_name')): ?>
            <div class="error-message"><?= form_error('last_name'); ?></div>
          <?php endif; ?>
        </div>

        <!-- Account Credentials -->
        <div class="form-group full-width">
          <h3><i class="fas fa-key"></i> Account Credentials</h3>
        </div>

        <div class="form-group">
          <label for="username" class="required">Username</label>
          <input type="text" name="username" id="username" 
                 value="<?= $this->session->flashdata('old_input')['username'] ?? '' ?>"
                 pattern="[A-Za-z0-9_]+" required 
                 placeholder="Enter username"
                 class="<?= form_error('username') ? 'error-field' : '' ?>">
          <div class="field-help">Letters, numbers, and underscores only</div>
          <div class="error-message" id="username_error" style="display: none;"></div>
          <?php if (form_error('username')): ?>
            <div class="error-message"><?= form_error('username'); ?></div>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="password" class="required">Password</label>
          <input type="password" name="password" id="password" 
                 required 
                 placeholder="Enter password"
                 class="<?= form_error('password') ? 'error-field' : '' ?>">
          <div class="field-help">Minimum 6 characters</div>
          <div class="error-message" id="password_error" style="display: none;"></div>
          <?php if (form_error('password')): ?>
            <div class="error-message"><?= form_error('password'); ?></div>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="confirm_password" class="required">Confirm Password</label>
          <input type="password" name="confirm_password" id="confirm_password" 
                 required 
                 placeholder="Confirm password"
                 class="<?= form_error('confirm_password') ? 'error-field' : '' ?>">
          <div class="field-help">Must match password</div>
          <div class="error-message" id="confirm_password_error" style="display: none;"></div>
          <?php if (form_error('confirm_password')): ?>
            <div class="error-message"><?= form_error('confirm_password'); ?></div>
          <?php endif; ?>
        </div>

      </div>

      <!-- Buttons -->
      <div class="button-container">
        <a href="<?= site_url('ManageTeachers') ?>" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i>
          Back to Teachers
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-user-plus"></i>
          Register Teacher
        </button>
      </div>

    </form>

  </div>
</div>

<script>
function validateForm() {
  let isValid = true;
  
  clearErrorStyling();
  
  const requiredFields = document.querySelectorAll('input[required]');
  requiredFields.forEach(field => {
    if (!field.value.trim()) {
      showFieldError(field, 'This field is required.');
      isValid = false;
    } else if (field.type === 'text') {
      if (field.name === 'first_name' || field.name === 'middle_name' || field.name === 'last_name') {
        if (!/^[A-Za-z\s]+$/.test(field.value)) {
          showFieldError(field, 'Only letters and spaces allowed.');
          isValid = false;
        }
      } else if (field.name === 'username') {
        if (!/^[A-Za-z0-9_]+$/.test(field.value)) {
          showFieldError(field, 'Only letters, numbers, and underscores allowed.');
          isValid = false;
        }
      }
    }
  });

  // Check password match
  const password = document.getElementById('password').value;
  const confirmPassword = document.getElementById('confirm_password').value;
  
  if (password && confirmPassword && password !== confirmPassword) {
    showFieldError(document.getElementById('confirm_password'), 'Passwords do not match.');
    isValid = false;
  }

  if (password && password.length < 6) {
    showFieldError(document.getElementById('password'), 'Password must be at least 6 characters long.');
    isValid = false;
  }

  if (!isValid) {
    const firstError = document.querySelector('.error-field');
    if (firstError) {
      firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

  return isValid;
}

function showFieldError(field, message) {
  field.classList.add('error-field');
  
  const errorContainer = document.getElementById(field.name + '_error');
  if (errorContainer) {
    errorContainer.textContent = message;
    errorContainer.style.display = 'flex';
  }
}

function clearErrorStyling() {
  document.querySelectorAll('.error-field').forEach(field => {
    field.classList.remove('error-field');
  });
  
  const errorContainers = [
    'first_name_error', 'middle_name_error', 'last_name_error', 
    'username_error', 'password_error', 'confirm_password_error'
  ];
  
  errorContainers.forEach(containerId => {
    const container = document.getElementById(containerId);
    if (container) {
      container.style.display = 'none';
      container.textContent = '';
    }
  });
}

// Real-time validation
document.addEventListener('input', function(e) {
  validateFieldInRealTime(e.target);
});

function validateFieldInRealTime(field) {
  const value = field.value.trim();
  let isValid = true;
  let errorMessage = '';

  if (field.hasAttribute('required') && !value) {
      isValid = false;
      errorMessage = 'This field is required.';
  } else if (value) {
      if (field.name === 'first_name' || field.name === 'middle_name' || field.name === 'last_name') {
          if (!/^[A-Za-z\s]{0,50}$/.test(value)) {
              isValid = false;
              errorMessage = 'Only letters and spaces allowed.';
              field.value = value.replace(/[^A-Za-z\s]/g,'').slice(0,50);
          }
      } else if (field.name === 'username') {
          if (!/^[A-Za-z0-9_]{0,20}$/.test(value)) {
              isValid = false;
              errorMessage = 'Only letters, numbers, and underscores allowed.';
              field.value = value.replace(/[^A-Za-z0-9_]/g,'').slice(0,20);
          }
      }
  }

  const errorContainer = document.getElementById(field.name + '_error');
  if (!isValid) {
      field.classList.add('error-field');
      field.classList.remove('valid-field');
      if (errorContainer) {
          errorContainer.textContent = errorMessage;
          errorContainer.style.display = 'flex';
      }
  } else if (value) {
      field.classList.remove('error-field');
      field.classList.add('valid-field');
      if (errorContainer) errorContainer.style.display = 'none';
  } else {
      field.classList.remove('error-field', 'valid-field');
      if (errorContainer) errorContainer.style.display = 'none';
  }
}

document.getElementById('teacherForm').addEventListener('submit', function(e) {
  if (!validateForm()) {
    e.preventDefault();
  }
});
</script>

</body>
</html>
