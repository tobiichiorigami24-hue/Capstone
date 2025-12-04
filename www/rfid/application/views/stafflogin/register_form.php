<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration – Holy Family Academy</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-green: #2E6B3D;
            --primary-green-dark: #1f5a3a;
            --accent-teal: #20B2AA;
            --accent-blue: #3b82f6;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-600: #4b5563;
            --gray-800: #1f2937;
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #48bb78 0%, #2E6B3D 50%, #1f5a3a 100%);
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: drift 20s linear infinite;
            z-index: 0;
        }

        @keyframes drift {
            0% {
                transform: translate(0, 0);
            }
            100% {
                transform: translate(50px, 50px);
            }
        }

        .registration-container {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.98) 100%);
            backdrop-filter: blur(20px);
            padding: 2rem 2.5rem;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2), 0 8px 20px rgba(46, 107, 61, 0.15);
            width: 100%;
            max-width: 1100px;
            border: 1px solid rgba(255,255,255,0.5);
        }

        /* Header Section */
        .header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 0.6rem;
            filter: drop-shadow(0 4px 12px rgba(46, 107, 61, 0.3));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .header h1 {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary-green);
            margin-bottom: 0.3rem;
            letter-spacing: -0.5px;
        }

        .header p {
            font-size: 0.85rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.75rem;
            margin-bottom: 1.25rem;
        }

        /* Alert Messages */
        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.85rem;
            font-weight: 500;
            animation: slideIn 0.4s ease;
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

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 1px solid #6ee7b7;
            color: #065f46;
        }

        .alert i {
            font-size: 1.1rem;
        }

        /* Section Headers */
        .section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .section-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(46, 107, 61, 0.3);
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--gray-800);
        }

        /* Form Styling */
        .form-section {
            margin-bottom: 0;
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 1.4rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .form-row-name {
            display: grid;
            grid-template-columns: 2fr 0.8fr 2fr;
            gap: 0.75rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-label i {
            font-size: 0.92rem;
        }

        .required {
            color: #e74c3c;
            margin-left: 0.25rem;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 0.95rem 1.2rem;
            font-size: 0.98rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: var(--gray-50);
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-green);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(46, 107, 61, 0.1);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .form-input.error {
            border-color: #e74c3c;
            background: #fff5f5;
        }

        .form-input.success {
            border-color: #10b981;
            background: #f0fdf4;
        }

        /* Button Styling */
        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .btn {
            padding: 0.95rem 1.5rem;
            font-size: 0.98rem;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(46, 107, 61, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 107, 61, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            color: var(--primary-green);
            border: 2px solid var(--primary-green);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .btn-secondary:hover {
            background: var(--gray-100);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Loading State */
        .btn.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn.loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid currentColor;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
            margin-left: 0.5rem;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Helper Text */
        .helper-text {
            font-size: 0.78rem;
            color: var(--gray-600);
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .helper-text i {
            font-size: 0.85rem;
        }

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            border: 1px solid #7dd3fc;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-top: 1.25rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: start;
            gap: 0.75rem;
        }

        .info-box i {
            font-size: 1.2rem;
            color: #0369a1;
            margin-top: 0.1rem;
        }

        .info-box p {
            font-size: 0.85rem;
            color: #075985;
            line-height: 1.5;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .registration-container {
                max-width: 900px;
            }

            .form-grid {
                gap: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .registration-container {
                padding: 2rem 1.5rem;
                max-width: 650px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .form-row, .form-row-name {
                grid-template-columns: 1fr;
            }

            .button-group {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }

            .logo {
                width: 70px;
                height: 70px;
            }

            .header h1 {
                font-size: 1.35rem;
            }
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <!-- Header -->
        <div class="header">
            <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="Holy Family Academy Logo" class="logo">
            <h1>Teacher Registration</h1>
            
        </div>

        <!-- Flash Messages -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $this->session->flashdata('error'); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?= $this->session->flashdata('success'); ?></span>
            </div>
        <?php endif; ?>

        <!-- Registration Form -->
        <form method="post" action="<?= site_url('StaffLogin/register'); ?>" id="registrationForm">
            
            <!-- Form Grid Container -->
            <div class="form-grid">
                <!-- Teacher's Name Section -->
                <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="section-title">Teacher's Name</div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-id-card"></i>
                        First Name
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="first_name" 
                        class="form-input" 
                        placeholder="Enter your first name"
                        required
                        maxlength="50"
                        autocomplete="given-name"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-signature"></i>
                        Middle Name
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="middle_name" 
                        class="form-input" 
                        placeholder="Enter your middle name"
                        required
                        maxlength="50"
                        autocomplete="additional-name"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-id-card"></i>
                        Last Name
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="last_name" 
                        class="form-input" 
                        placeholder="Enter your last name"
                        required
                        maxlength="50"
                        autocomplete="family-name"
                    >
                </div>
                </div>

                <!-- Login Credentials Section -->
                <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="section-title">Login Credentials</div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-circle"></i>
                        Username
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="username" 
                        class="form-input" 
                        placeholder="Choose a username"
                        required
                        maxlength="30"
                        autocomplete="username"
                        id="usernameInput"
                    >
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Letters, numbers, and underscores only
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Password
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Create a password"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        id="passwordInput"
                    >
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Minimum 6 characters
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock-open"></i>
                        Confirm Password
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        class="form-input" 
                        placeholder="Confirm your password"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        id="confirmPasswordInput"
                    >
                </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-lightbulb"></i>
                <p>
                    <strong>Teacher Access:</strong> Complete the form to create your teacher account. You'll be able to access the system once registered.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="button-group">
                <a href="<?= site_url('StaffLogin'); ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Login
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registrationForm');
            const submitBtn = document.getElementById('submitBtn');
            const usernameInput = document.getElementById('usernameInput');
            const passwordInput = document.getElementById('passwordInput');
            const confirmPasswordInput = document.getElementById('confirmPasswordInput');

            // Real-time validation
            const inputs = form.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('error')) {
                        validateField(this);
                    }
                });
            });

            // First name - letters only
            const firstNameInput = document.querySelector('input[name="first_name"]');
            firstNameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });

            // Middle name - letters only
            const middleNameInput = document.querySelector('input[name="middle_name"]');
            middleNameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });

            // Last name - letters only
            const lastNameInput = document.querySelector('input[name="last_name"]');
            lastNameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });

            // Username validation
            usernameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '');
            });

            // Password match validation
            confirmPasswordInput.addEventListener('input', function() {
                if (this.value && this.value !== passwordInput.value) {
                    this.classList.add('error');
                    this.classList.remove('success');
                } else if (this.value === passwordInput.value && this.value.length >= 6) {
                    this.classList.add('success');
                    this.classList.remove('error');
                } else {
                    this.classList.remove('error', 'success');
                }
            });

            // Form submission
            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validate all fields
                inputs.forEach(input => {
                    if (!validateField(input)) {
                        isValid = false;
                    }
                });

                // Check password match
                if (passwordInput.value !== confirmPasswordInput.value) {
                    confirmPasswordInput.classList.add('error');
                    isValid = false;
                    alert('Passwords do not match!');
                }

                if (!isValid) {
                    e.preventDefault();
                    return;
                }

                // Add loading state
                submitBtn.classList.add('loading');
            });

            function validateField(field) {
                const value = field.value.trim();
                let isValid = true;

                // Remove existing classes
                field.classList.remove('error', 'success');

                // Required field validation
                if (field.hasAttribute('required') && !value) {
                    field.classList.add('error');
                    isValid = false;
                    return false;
                }

                // First name, middle name, last name validation (letters only)
                if ((field.name === 'first_name' || field.name === 'middle_name' || field.name === 'last_name') && value) {
                    if (!/^[a-zA-Z\s]+$/.test(value)) {
                        field.classList.add('error');
                        isValid = false;
                        return false;
                    }
                }

                // Username validation (alphanumeric and underscore only)
                if (field.name === 'username' && value) {
                    if (!/^[a-zA-Z0-9_]+$/.test(value)) {
                        field.classList.add('error');
                        isValid = false;
                        return false;
                    }
                }

                // Password length validation
                if ((field.name === 'password' || field.name === 'confirm_password') && value) {
                    if (value.length < 6) {
                        field.classList.add('error');
                        isValid = false;
                        return false;
                    }
                }

                // Add success class if valid and has value
                if (isValid && value) {
                    field.classList.add('success');
                }

                return isValid;
            }

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'all 0.3s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>
