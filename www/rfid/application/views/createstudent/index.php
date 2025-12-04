<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register Student - RFID Timekeeping</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --primary-green: #2E6B3D;
  --accent-blue: #3b82f6;
  --accent-orange: #f59e0b;
  --accent-red: #ef4444;
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-300: #d1d5db;
  --gray-400: #9ca3af;
  --gray-500: #6b7280;
  --gray-600: #4b5563;
  --gray-700: #374151;
  --gray-800: #1f2937;
  --gray-900: #111827;
  --white: #ffffff;
  --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
  --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
  --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
  --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Inter', sans-serif;
  background: rgb(205, 253, 176);
  color: var(--gray-700);
  line-height: 1.6;
  min-height: 100vh;
}

/* Header */
header {
  background: #2E6B3D;
  color: var(--white);
  padding: 2rem 0;
  text-align: center;
  position: relative;
  box-shadow: var(--shadow-lg);
}

header .logo {
  position: absolute;
  top: 50%;
  left: 1rem;
  transform: translateY(-50%);
  height: 7rem;
  width: auto;
  z-index: 2;
}

header .header-content {
  position: relative;
  z-index: 5;
}

header h1 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
}

header h1 i {
  color: var(--accent-orange);
}

header p {
  font-size: 1.1rem;
  opacity: 0.9;
}

/* Navigation */
nav {
  background: #E0F7FA;
  padding: 1rem 0;
  border-bottom: 2px solid #2E6B3D;
  position: sticky;
  top: 0;
  z-index: 100;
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
  padding: 0.75rem 1.5rem;
  border-radius: 0.75rem;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.95rem;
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

/* Navigation icons with colors */
nav a:nth-child(1) i { color: var(--accent-blue); } /* Dashboard */
nav a:nth-child(2) i { color: var(--primary-green); } /* Student Logs */
nav a:nth-child(3) i { color: var(--accent-orange); } /* Register Student */
nav a:nth-child(4) i { color: var(--accent-blue); } /* Student Information */
nav a:nth-child(5) i { color: var(--accent-orange); } /* Reports */

nav a:hover i {
  color: inherit !important;
}

/* Container */
.container {
  max-width: 95%;
  margin: 2rem auto;
  padding: 1.5rem;
}

/* Main Card */
.card {
  background: var(--white);
  border-radius: 1rem;
  padding: 2rem;
  box-shadow: var(--shadow-xl);
  border: 1px solid var(--gray-200);
}

/* Card Header */
.card-header {
  text-align: center;
  margin-bottom: 2rem;
  padding-bottom: 1.5rem;
  border-bottom: 2px solid var(--gray-200);
}

.card-title {
  font-size: 2rem;
  font-weight: 700;
  color: #2E6B3D;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 0.5rem;
}

.card-subtitle {
  color: var(--gray-600);
  font-size: 1.1rem;
}

/* Form Layout */
.form-container {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: 3rem;
  align-items: start;
}

/* Camera Section */
.camera-section {
  background: var(--gray-50);
  border-radius: 1rem;
  padding: 2rem;
  border: 2px solid var(--gray-200);
}

.section-title {
  font-size: 0.9375rem;
  font-weight: 600;
  color: #1e5631;
  display: flex;
  align-items: center;
  gap: 0.625rem;
  padding: 0.75rem 1rem;
  margin-bottom: 1.5rem;
  background: linear-gradient(135deg, #d1f4e0 0%, #b8eacc 100%);
  border-radius: 10px;
  border-left: 4px solid #2E6B3D;
}

.section-title i {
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

.camera-preview {
  width: 100%;
  aspect-ratio: 1 / 1;
  max-width: 350px;
  border-radius: 12px;
  overflow: hidden;
  margin: 0 auto 1.5rem;
  background: linear-gradient(135deg, #d1f4e0 0%, #b8eacc 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  box-shadow: 0 4px 12px rgba(46, 107, 61, 0.15);
  border: 3px solid #2E6B3D;
}

.camera-preview video, .camera-preview canvas {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.camera-placeholder {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: var(--gray-400);
  text-align: center;
}

.camera-placeholder i {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.camera-controls {
  display: flex;
  gap: 0.75rem;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 1rem;
}

.camera-btn {
  padding: 0.75rem 1.5rem;
  border-radius: 10px;
  font-weight: 600;
  font-size: 0.9rem;
  cursor: pointer;
  border: none;
  background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
  color: var(--white);
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  box-shadow: 0 2px 8px rgba(46, 107, 61, 0.2);
}

.camera-btn:hover {
  background: linear-gradient(135deg, #245230 0%, #1a3d23 100%);
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(46, 107, 61, 0.35);
}

.camera-btn:disabled {
  background: var(--gray-400);
  cursor: not-allowed;
  transform: none;
}

.camera-btn.danger {
  background: var(--accent-red);
}

.camera-btn.danger:hover {
  background: #dc2626;
}

.camera-status {
  font-size: 0.9rem;
  color: var(--gray-600);
  text-align: center;
  margin-bottom: 1rem;
}

/* Form Section */
.form-section {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
  align-items: start;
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

input[type="text"], select {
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

input[type="text"]:focus, select:focus {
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

/* Buttons */
.button-container {
  grid-column: 1 / -1;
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

/* Flash Messages */
.alert {
  padding: 1rem 1.5rem;
  border-radius: 0.75rem;
  margin-bottom: 2rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 1rem;
  border: 1px solid;
}

.alert-success {
  background-color: #f0fdf4;
  color: #166534;
  border-color: #bbf7d0;
}

.alert-error {
  background-color: #fef2f2;
  color: #991b1b;
  border-color: #fecaca;
}

.alert-info {
  background-color: #eff6ff;
  color: #1e40af;
  border-color: #bfdbfe;
}

/* Utility Classes */
.hidden {
  display: none !important;
}

.captured {
  animation: photoCapture 0.5s ease;
}

@keyframes photoCapture {
  0% { opacity: 0; transform: scale(0.9); }
  100% { opacity: 1; transform: scale(1); }
}

/* Responsive Design */
@media (max-width: 1200px) {
  .form-container {
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  
  .form-section {
    grid-template-columns: 1fr 1fr;
  }
}

@media (max-width: 768px) {
  .container {
    padding: 1rem;
  }
  
  .card {
    padding: 1.5rem;
  }
  
  .form-section {
    grid-template-columns: 1fr;
  }
  
  .button-container {
    flex-direction: column;
  }
  
  .btn {
    width: 100%;
    min-width: auto;
  }
  
  .camera-preview {
    max-width: 280px;
  }
  
  nav .nav-container {
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  
  nav a {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  header h1 {
    font-size: 2rem;
  }
  
  .camera-controls {
    flex-direction: column;
  }
  
  .camera-btn {
    width: 100%;
    justify-content: center;
  }
}
</style>
</head>
<body>

<header>
  <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
  <div class="header-content">
    <h1><i class="fas fa-user-plus"></i> Student Registration</h1>
    
  </div>
</header>

<nav>
  <div class="nav-container">
    <a href="<?= site_url('Dashboard')?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="<?= site_url('StudentLogs')?>"><i class="fas fa-clipboard-list"></i> Student Logs</a>
    <a href="<?= site_url('CreateStudent')?>" class="active"><i class="fas fa-user-plus"></i> Register Student</a>
    <a href="<?= site_url('StudentInfo')?>"><i class="fas fa-users"></i> Student Information</a>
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

    <?php if ($this->session->flashdata('info')): ?>
      <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        <?= $this->session->flashdata('info'); ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('validation_errors')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
          <strong>Please fix the following errors:</strong>
          <?= $this->session->flashdata('validation_errors'); ?>
        </div>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('CreateStudent/add'); ?>" method="post" onsubmit="return validateForm()" id="studentForm">
      
      <div class="form-container">
        
        <!-- Left Panel - Camera -->
        <div class="camera-section">
          <h2 class="section-title">
            <i class="fas fa-camera"></i>
            Student Photo
          </h2>
          
          <div class="camera-preview">
            <video id="video" autoplay playsinline class="hidden"></video>
            <canvas id="canvas" class="hidden"></canvas>
            <div id="cameraPlaceholder" class="camera-placeholder">
              <i class="fas fa-camera"></i>
              <p>Camera feed will appear here</p>
            </div>
          </div>
          
          <div class="camera-controls">
            <button type="button" id="startCamera" class="camera-btn">
              <i class="fas fa-play"></i>
              Start Camera
            </button>
            <button type="button" id="capturePhoto" class="camera-btn" disabled>
              <i class="fas fa-camera"></i>
              Capture Photo
            </button>
            <button type="button" id="retakePhoto" class="camera-btn danger hidden">
              <i class="fas fa-redo"></i>
              Retake Photo
            </button>
          </div>
          
          <div class="camera-status" id="cameraStatus">Click "Start Camera" to begin</div>
          <div class="error-message" id="photoError" style="display: none;">
            <i class="fas fa-exclamation-circle"></i>
            <span id="photoErrorText"></span>
          </div>
          
          <!-- Hidden input to store the captured image -->
          <input type="hidden" name="captured_image" id="captured_image">
        </div>

        <!-- Right Panel - Form Fields -->
        <div class="form-section">
          
          <!-- Student Information -->
          <div class="form-group full-width">
            <h3><i class="fas fa-user-graduate"></i> Student Information</h3>
          </div>

          <div class="form-group">
            <label for="student_ids" class="required">Student ID</label>
            <input type="text" name="student_ids" id="student_ids" 
                   value="<?= $this->session->flashdata('old_input')['student_ids'] ?? '' ?>"
                   pattern="\d{4}" maxlength="4" required 
                   placeholder="Enter 4 digits"
                   class="<?= form_error('student_ids') ? 'error-field' : '' ?>">
            <div class="field-help">4 digits only</div>
            <div class="error-message" id="student_ids_error" style="display: none;"></div>
            <?php if (form_error('student_ids')): ?>
              <div class="error-message"><?= form_error('student_ids'); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="rfid_code" class="required">RFID Code</label>
            <input type="text" name="rfid_code" id="rfid_code" 
                   value="<?= $this->session->flashdata('old_input')['rfid_code'] ?? '' ?>"
                   pattern="[A-Za-z0-9]+" required 
                   placeholder="Enter RFID code"
                   class="<?= form_error('rfid_code') ? 'error-field' : '' ?>">
            <div class="field-help">Letters & numbers only</div>
            <div class="error-message" id="rfid_code_error" style="display: none;"></div>
            <?php if (form_error('rfid_code')): ?>
              <div class="error-message"><?= form_error('rfid_code'); ?></div>
            <?php endif; ?>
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
            <label for="middle_name">Middle Name</label>
            <input type="text" name="middle_name" id="middle_name" 
                   value="<?= $this->session->flashdata('old_input')['middle_name'] ?? '' ?>"
                   pattern="[A-Za-z\s]*" 
                   placeholder="Enter middle name"
                   class="<?= form_error('middle_name') ? 'error-field' : '' ?>">
            <div class="field-help">Optional</div>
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

          <div class="form-group">
            <label for="suffix">Suffix</label>
            <input type="text" name="suffix" id="suffix" 
                   value="<?= $this->session->flashdata('old_input')['suffix'] ?? '' ?>"
                   pattern="[A-Za-z\s]*" 
                   placeholder="Enter suffix (Jr., Sr., III, etc.)"
                   class="<?= form_error('suffix') ? 'error-field' : '' ?>">
            <div class="field-help">Optional (Jr., Sr., III, etc.)</div>
            <div class="error-message" id="suffix_error" style="display: none;"></div>
            <?php if (form_error('suffix')): ?>
              <div class="error-message"><?= form_error('suffix'); ?></div>
            <?php endif; ?>
          </div>

          <!-- Academic Information -->
          <div class="form-group full-width">
            <h3><i class="fas fa-school"></i> Academic Information</h3>
          </div>

          <div class="form-group">
            <label for="grade_level" class="required">Grade Level</label>
            <select name="grade_level" id="grade_level" required 
                    class="<?= form_error('grade_level') ? 'error-field' : '' ?>">
              <option value="">Select Grade Level</option>
              <option value="Elementary" <?= ($this->session->flashdata('old_input')['grade_level'] ?? '') === 'Elementary' ? 'selected' : '' ?>>Elementary</option>
              <option value="High School" <?= ($this->session->flashdata('old_input')['grade_level'] ?? '') === 'High School' ? 'selected' : '' ?>>High School</option>
              <option value="Senior High School" <?= ($this->session->flashdata('old_input')['grade_level'] ?? '') === 'Senior High School' ? 'selected' : '' ?>>Senior High School</option>
            </select>
            <?php if (form_error('grade_level')): ?>
              <div class="error-message"><?= form_error('grade_level'); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="grade" class="required">Grade</label>
            <select name="grade" id="grade" required 
                    class="<?= form_error('grade') ? 'error-field' : '' ?>">
              <option value="">Select Grade</option>
            </select>
            <?php if (form_error('grade')): ?>
              <div class="error-message"><?= form_error('grade'); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="section" class="required">Section</label>
            <select name="section" id="section" required 
                    class="<?= form_error('section') ? 'error-field' : '' ?>">
              <option value="">Select Section</option>
            </select>
            <?php if (form_error('section')): ?>
              <div class="error-message"><?= form_error('section'); ?></div>
            <?php endif; ?>
          </div>

          <!-- Guardian Information -->
          <div class="form-group full-width">
            <h3><i class="fas fa-user-friends"></i> Guardian Information</h3>
          </div>

          <div class="form-group">
            <label for="guardian_first_name" class="required">Guardian First Name</label>
            <input type="text" name="guardian_first_name" id="guardian_first_name" 
                   value="<?= $this->session->flashdata('old_input')['guardian_first_name'] ?? '' ?>"
                   pattern="[A-Za-z\s]+" required 
                   placeholder="Enter guardian's first name"
                   class="<?= form_error('guardian_first_name') ? 'error-field' : '' ?>">
            <div class="field-help">Letters only</div>
            <div class="error-message" id="guardian_first_name_error" style="display: none;"></div>
            <?php if (form_error('guardian_first_name')): ?>
              <div class="error-message"><?= form_error('guardian_first_name'); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="guardian_middle_name">Guardian Middle Name</label>
            <input type="text" name="guardian_middle_name" id="guardian_middle_name" 
                   value="<?= $this->session->flashdata('old_input')['guardian_middle_name'] ?? '' ?>"
                   pattern="[A-Za-z\s]*" 
                   placeholder="Enter guardian's middle name"
                   class="<?= form_error('guardian_middle_name') ? 'error-field' : '' ?>">
            <div class="field-help">Optional</div>
            <div class="error-message" id="guardian_middle_name_error" style="display: none;"></div>
            <?php if (form_error('guardian_middle_name')): ?>
              <div class="error-message"><?= form_error('guardian_middle_name'); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="guardian_last_name" class="required">Guardian Last Name</label>
            <input type="text" name="guardian_last_name" id="guardian_last_name" 
                   value="<?= $this->session->flashdata('old_input')['guardian_last_name'] ?? '' ?>"
                   pattern="[A-Za-z\s]+" required 
                   placeholder="Enter guardian's last name"
                   class="<?= form_error('guardian_last_name') ? 'error-field' : '' ?>">
            <div class="field-help">Letters only</div>
            <div class="error-message" id="guardian_last_name_error" style="display: none;"></div>
            <?php if (form_error('guardian_last_name')): ?>
              <div class="error-message"><?= form_error('guardian_last_name'); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="guardian_suffix">Guardian Suffix</label>
            <input type="text" name="guardian_suffix" id="guardian_suffix" 
                   value="<?= $this->session->flashdata('old_input')['guardian_suffix'] ?? '' ?>"
                   pattern="[A-Za-z\s]*" 
                   placeholder="Enter suffix (Jr., Sr., III, etc.)"
                   class="<?= form_error('guardian_suffix') ? 'error-field' : '' ?>">
            <div class="field-help">Optional (Jr., Sr., III, etc.)</div>
            <div class="error-message" id="guardian_suffix_error" style="display: none;"></div>
            <?php if (form_error('guardian_suffix')): ?>
              <div class="error-message"><?= form_error('guardian_suffix'); ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="guardian_contact" class="required">Guardian Contact</label>
            <input type="text" name="guardian_contact" id="guardian_contact" 
                   value="<?= $this->session->flashdata('old_input')['guardian_contact'] ?? '' ?>"
                   pattern="09\d{9}" maxlength="11" required 
                   placeholder="09XXXXXXXXX"
                   class="<?= form_error('guardian_contact') ? 'error-field' : '' ?>">
            <div class="field-help">11 digits, starts with 09</div>
            <div class="error-message" id="guardian_contact_error" style="display: none;"></div>
            <?php if (form_error('guardian_contact')): ?>
              <div class="error-message"><?= form_error('guardian_contact'); ?></div>
            <?php endif; ?>
          </div>

        </div>
      </div>

      <!-- Buttons -->
      <div class="button-container">
        <a href="<?= site_url('StudentInfo') ?>" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i>
          Back to Student List
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-user-plus"></i>
          Register Student
        </button>
      </div>

    </form>

  </div>
</div>

<!-- Grade and Section Dropdown Logic -->
<script>
const gradeOptions = {
  "Elementary": ["Grade 1", "Grade 2", "Grade 3", "Grade 4", "Grade 5", "Grade 6"],
  "High School": ["Grade 7", "Grade 8", "Grade 9", "Grade 10"],
  "Senior High School": ["Grade 11", "Grade 12"]
};

const sectionOptions = {
  "Elementary": ["Section A", "Section B", "Section C"],
  "High School": ["Section D", "Section E", "Section F"],
  "Senior High School": ["Section G", "Section H", "Section I"]
};

// Restore old input values for grade and section if validation failed
<?php if ($this->session->flashdata('old_input')): ?>
const oldInput = <?= json_encode($this->session->flashdata('old_input')) ?>;
if (oldInput.grade_level) {
  setTimeout(() => {
    const gradeLevelSelect = document.getElementById('grade_level');
    gradeLevelSelect.value = oldInput.grade_level;
    gradeLevelSelect.dispatchEvent(new Event('change'));
    
    setTimeout(() => {
      if (oldInput.grade) {
        document.getElementById('grade').value = oldInput.grade;
      }
      if (oldInput.section) {
        document.getElementById('section').value = oldInput.section;
      }
    }, 100);
  }, 100);
}
<?php endif; ?>

document.getElementById('grade_level').addEventListener('change', function () {
  const level = this.value;
  const gradeSelect = document.getElementById('grade');
  const sectionSelect = document.getElementById('section');

  gradeSelect.innerHTML = '<option value="">Select Grade</option>';
  sectionSelect.innerHTML = '<option value="">Select Section</option>';

  if (gradeOptions[level]) {
    gradeOptions[level].forEach(grade => {
      const option = document.createElement('option');
      option.value = grade;
      option.textContent = grade;
      gradeSelect.appendChild(option);
    });
  }

  if (sectionOptions[level]) {
    sectionOptions[level].forEach(section => {
      const option = document.createElement('option');
      option.value = section;
      option.textContent = section;
      sectionSelect.appendChild(option);
    });
  }
});
</script>

<!-- Camera functionality -->
<script>
let stream = null;
let capturedImage = null;

const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const cameraPlaceholder = document.getElementById('cameraPlaceholder');
const startCameraBtn = document.getElementById('startCamera');
const capturePhotoBtn = document.getElementById('capturePhoto');
const retakePhotoBtn = document.getElementById('retakePhoto');
const cameraStatus = document.getElementById('cameraStatus');
const capturedImageInput = document.getElementById('captured_image');
const photoError = document.getElementById('photoError');
const photoErrorText = document.getElementById('photoErrorText');

// Start camera
startCameraBtn.addEventListener('click', async () => {
  try {
    stream = await navigator.mediaDevices.getUserMedia({ 
      video: { 
        facingMode: 'user',
        width: { ideal: 500 },
        height: { ideal: 500 }
      } 
    });
    
    video.srcObject = stream;
    video.classList.remove('hidden');
    canvas.classList.add('hidden');
    cameraPlaceholder.classList.add('hidden');
    
    startCameraBtn.disabled = true;
    capturePhotoBtn.disabled = false;
    retakePhotoBtn.classList.add('hidden');
    
    cameraStatus.textContent = 'Camera is active. Position the student and click "Capture Photo".';
    photoError.style.display = 'none';
  } catch (error) {
    console.error('Error accessing camera:', error);
    cameraStatus.textContent = 'Error: Could not access camera. Please check permissions.';
    photoErrorText.textContent = 'Error: Could not access camera. Please check permissions and try again.';
    photoError.style.display = 'flex';
    startCameraBtn.disabled = false;
  }
});

// Capture photo
capturePhotoBtn.addEventListener('click', () => {
  if (stream) {
    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    const base64Image = canvas.toDataURL('image/png');
    capturedImageInput.value = base64Image;
    capturedImage = base64Image;
    
    video.classList.add('hidden');
    canvas.classList.remove('hidden');
    canvas.classList.add('captured');
    
    capturePhotoBtn.classList.add('hidden');
    retakePhotoBtn.classList.remove('hidden');
    
    cameraStatus.textContent = 'Photo captured successfully! Click "Retake Photo" if needed.';
    photoError.style.display = 'none';
  } else {
    photoErrorText.textContent = 'Camera is not active. Please click "Start Camera" first.';
    photoError.style.display = 'flex';
  }
});

// Retake photo
retakePhotoBtn.addEventListener('click', () => {
  if (stream) {
    video.classList.remove('hidden');
    canvas.classList.add('hidden');
    canvas.classList.remove('captured');
    capturedImageInput.value = '';
    capturedImage = null;
    
    capturePhotoBtn.classList.remove('hidden');
    retakePhotoBtn.classList.add('hidden');
    
    cameraStatus.textContent = 'Camera is active. Position the student and click "Capture Photo".';
    photoError.style.display = 'none';
  }
});

// Stop camera when leaving page
window.addEventListener('beforeunload', () => {
  if (stream) {
    stream.getTracks().forEach(track => track.stop());
  }
});

function validateForm() {
  let isValid = true;
  
  clearErrorStyling();
  
  if (!capturedImageInput.value) {
    photoErrorText.textContent = 'Please capture a photo of the student before submitting.';
    photoError.style.display = 'flex';
    isValid = false;
  }

  const requiredFields = document.querySelectorAll('input[required], select[required]');
  requiredFields.forEach(field => {
    if (!field.value.trim()) {
      showFieldError(field, 'This field is required.');
      isValid = false;
    } else if (field.type === 'text') {
      if (field.name === 'student_ids' && !/^\d{4}$/.test(field.value)) {
        showFieldError(field, 'Student ID must be exactly 4 digits.');
        isValid = false;
      } else if (field.name === 'rfid_code' && !/^[A-Za-z0-9]{3,20}$/.test(field.value)) {
        showFieldError(field, 'RFID Code must be 3-20 characters, letters and numbers only.');
        isValid = false;
      } else if (field.name === 'guardian_contact' && !/^09\d{9}$/.test(field.value)) {
        showFieldError(field, 'Guardian Contact must start with 09 and be exactly 11 digits.');
        isValid = false;
      }
    }
  });

  const gradeLevel = document.getElementById('grade_level').value;
  const grade = document.getElementById('grade').value;
  const section = document.getElementById('section').value;
  
  if (gradeLevel && !grade) {
    showFieldError(document.getElementById('grade'), 'Please select a Grade.');
    isValid = false;
  }
  
  if (gradeLevel && !section) {
    showFieldError(document.getElementById('section'), 'Please select a Section.');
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
    errorContainer.style.display = 'block';
  } else {
    const existingError = field.parentNode.querySelector('.error-message');
    if (existingError) {
      existingError.remove();
    }
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
    field.parentNode.appendChild(errorDiv);
  }
}

function clearErrorStyling() {
  document.querySelectorAll('.error-field').forEach(field => {
    field.classList.remove('error-field');
  });
  
  const errorContainers = [
    'student_ids_error', 'rfid_code_error', 'first_name_error', 
    'middle_name_error', 'last_name_error', 'suffix_error',
    'guardian_first_name_error', 'guardian_middle_name_error', 
    'guardian_last_name_error', 'guardian_suffix_error', 'guardian_contact_error'
  ];
  
  errorContainers.forEach(containerId => {
    const container = document.getElementById(containerId);
    if (container) {
      container.style.display = 'none';
      container.textContent = '';
    }
  });
  
  document.querySelectorAll('.error-message').forEach(error => {
    if (!error.id) {
      error.remove();
    }
  });
}

// Real-time validation
document.addEventListener('input', function(e) {
  validateFieldInRealTime(e.target);
});

document.addEventListener('change', function(e) {
  validateFieldInRealTime(e.target);
});

document.addEventListener('blur', function(e) {
  if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT') {
    validateFieldInRealTime(e.target);
  }
}, true);

function validateFieldInRealTime(field) {
  const value = field.value.trim();
  let isValid = true;
  let errorMessage = '';

  if (field.hasAttribute('required') && !value) {
      isValid = false;
      errorMessage = 'This field is required.';
  } else if (value) {
      if (field.name === 'student_ids' && !/^\d{0,4}$/.test(value)) {
          isValid = false;
          errorMessage = 'Only digits allowed, max 4.';
          field.value = value.replace(/\D/g, '').slice(0,4);
      } else if (field.name === 'rfid_code' && !/^[A-Za-z0-9]{0,20}$/.test(value)) {
          isValid = false;
          errorMessage = 'Only letters and numbers allowed (3-20 chars).';
          field.value = value.replace(/[^A-Za-z0-9]/g,'').slice(0,20);
      } else if ((field.name === 'first_name' || field.name === 'last_name' || field.name === 'guardian_first_name' || field.name === 'guardian_last_name') && !/^[A-Za-z\s]{0,50}$/.test(value)) {
          isValid = false;
          errorMessage = 'Only letters and spaces allowed.';
          field.value = value.replace(/[^A-Za-z\s]/g,'').slice(0,50);
      } else if ((field.name === 'middle_name' || field.name === 'guardian_middle_name') && !/^[A-Za-z\s]{0,50}$/.test(value)) {
          isValid = false;
          errorMessage = 'Only letters and spaces allowed.';
          field.value = value.replace(/[^A-Za-z\s]/g,'').slice(0,50);
      } else if ((field.name === 'suffix' || field.name === 'guardian_suffix') && !/^[A-Za-z\s]{0,20}$/.test(value)) {
          isValid = false;
          errorMessage = 'Only letters and spaces allowed.';
          field.value = value.replace(/[^A-Za-z\s]/g,'').slice(0,20);
      } else if (field.name === 'guardian_contact' && !/^09\d{0,9}$/.test(value)) {
          isValid = false;
          errorMessage = 'Must start with 09 and max 11 digits.';
          field.value = value.replace(/[^0-9]/g,'').slice(0,11);
      }
  }

  const errorContainer = document.getElementById(field.name + '_error');
  if (!isValid) {
      field.classList.add('error-field');
      field.classList.remove('valid-field');
      if (errorContainer) {
          errorContainer.textContent = errorMessage;
          errorContainer.style.display = 'block';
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

document.querySelectorAll('input[type="text"]').forEach(input => {
    input.addEventListener('input', () => validateFieldInRealTime(input));
});
</script>

</body>
</html>