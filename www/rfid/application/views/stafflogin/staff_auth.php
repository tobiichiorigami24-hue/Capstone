<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff & Teacher Login – Holy Family Academy</title>
    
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
            padding: 1.5rem;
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

        .main-container {
      position: relative;
      z-index: 1;
            width: 100%;
            max-width: 1400px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .header-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            filter: drop-shadow(0 4px 12px rgba(46, 107, 61, 0.4));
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
            font-size: 2rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 0.35rem;
            text-shadow: 0 3px 8px rgba(0,0,0,0.3);
            letter-spacing: -0.5px;
        }

        .header p {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.95);
            font-weight: 500;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        /* Login Box */
        .login-box {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.98) 100%);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(0,0,0,0.2), 0 6px 15px rgba(46, 107, 61, 0.15);
            border: 1px solid rgba(255,255,255,0.5);
            transition: all 0.3s ease;
        }

        .login-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.25), 0 8px 20px rgba(46, 107, 61, 0.2);
        }

        /* Box Header */
        .box-header {
      text-align: center;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 1.25rem;
        }

        .box-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary-green), transparent);
        }

        .box-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 0.85rem;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.25rem;
            color: var(--white);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .staff-icon {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
        }

        .teacher-icon {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .box-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--gray-800);
            margin-bottom: 0.4rem;
            letter-spacing: -0.5px;
        }

        .box-subtitle {
            font-size: 0.85rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        /* Alert Messages */
        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: 10px;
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
            font-size: 1.2rem;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-label i {
            font-size: 0.9rem;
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
            padding: 0.85rem 1.1rem;
            font-size: 0.95rem;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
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

        /* Button Styling */
        .btn {
      width: 100%;
            padding: 0.9rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 700;
      border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
        }

        .btn-staff {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(46, 107, 61, 0.3);
        }

        .btn-staff:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 107, 61, 0.4);
        }

        .btn-teacher {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-teacher:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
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

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            margin: 1.25rem 0;
            color: var(--gray-600);
            font-size: 0.8rem;
      font-weight: 600;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, transparent, #d1d5db, transparent);
        }

        .divider span {
            padding: 0 0.85rem;
        }

        /* Info Badge */
        .info-badge {
            margin-top: 1.25rem;
            padding: 0.85rem;
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            border: 1px solid #7dd3fc;
            border-radius: 10px;
            display: flex;
            align-items: start;
            gap: 0.65rem;
            font-size: 0.8rem;
            color: #075985;
        }

        .info-badge i {
            font-size: 1rem;
            margin-top: 0.1rem;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .footer p {
            color: rgba(255,255,255,0.9);
            font-size: 0.85rem;
            font-weight: 500;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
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

        /* Role Selection Screen */
        .role-selection {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2.5rem;
            animation: fadeInUp 0.6s ease;
        }

        .role-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.98) 100%);
            backdrop-filter: blur(20px);
            padding: 3rem 2.5rem;
            border-radius: 24px;
            box-shadow: 0 15px 45px rgba(0,0,0,0.2), 0 6px 15px rgba(46, 107, 61, 0.15);
            border: 1px solid rgba(255,255,255,0.5);
      cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            min-width: 280px;
            position: relative;
            overflow: hidden;
        }

        .role-card.disabled {
            pointer-events: none;
            opacity: 0.6;
        }

        .role-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .role-card:hover::before {
            left: 100%;
        }

        .role-card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 25px 60px rgba(0,0,0,0.3), 0 10px 25px rgba(46, 107, 61, 0.25);
        }

        .role-card-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 1.5rem;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: var(--white);
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            transition: all 0.4s ease;
        }

        .role-card:hover .role-card-icon {
            transform: scale(1.1) rotateY(360deg);
        }

        .role-card.staff-card .role-card-icon {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
        }

        .role-card.teacher-card .role-card-icon {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .role-card-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .role-card-subtitle {
            font-size: 0.95rem;
            color: var(--gray-600);
      font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .role-card-arrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary-green);
            transition: all 0.3s ease;
        }

        .role-card.teacher-card .role-card-arrow {
            color: #3b82f6;
        }

        .role-card:hover .role-card-arrow {
            gap: 0.75rem;
        }

        .role-card:hover .role-card-arrow i {
            transform: translateX(3px);
        }

        .role-card-arrow i {
            transition: transform 0.3s ease;
        }

        /* Hide login forms initially */
        .login-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: start;
        }

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            padding: 0.9rem 2rem;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0.25) 100%);
            color: var(--white);
            border: 2px solid rgba(255,255,255,0.4);
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 1.5rem auto 0 auto;
            backdrop-filter: blur(15px);
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 300px;
        }

        .back-button:hover {
            background: linear-gradient(135deg, rgba(255,255,255,0.25) 0%, rgba(255,255,255,0.35) 100%);
            border-color: rgba(255,255,255,0.6);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }

        .back-button:active {
            transform: translateY(-1px);
        }

        .back-button.disabled {
            pointer-events: none;
            opacity: 0.5;
        }

        .back-button i {
            font-size: 1rem;
            transition: transform 0.3s ease;
        }

        .back-button:hover i {
            transform: translateX(-4px);
        }

        /* Login Container Wrapper */
        .login-container-wrapper {
            display: none;
            flex-direction: column;
            align-items: center;
            max-width: 650px;
            margin: 0 auto;
            width: 100%;
        }

        .login-container-wrapper.active {
            display: flex;
            animation: fadeInUp 0.6s ease;
        }

        .login-container-wrapper .login-grid {
            width: 100%;
            display: block;
        }

        .login-container-wrapper .login-box {
            width: 100%;
            max-width: 100%;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 968px) {
            .role-selection {
                flex-direction: column;
                gap: 1.5rem;
            }

            .role-card {
                width: 100%;
                max-width: 400px;
            }

            .login-grid {
                grid-template-columns: 1fr !important;
                gap: 1.5rem;
            }

            .login-container-wrapper {
                max-width: 90%;
            }

            .header h1 {
                font-size: 1.75rem;
            }

            .header-logo {
                width: 70px;
                height: 70px;
            }

            .header {
                margin-bottom: 1.5rem;
            }

            .back-button {
                max-width: 100%;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }

            .role-card {
                padding: 2rem 1.5rem;
                min-width: auto;
            }

            .role-card-icon {
                width: 100px;
                height: 100px;
                font-size: 3rem;
            }

            .role-card-title {
                font-size: 1.5rem;
            }

            .login-box {
                padding: 1.5rem;
            }

            .box-title {
                font-size: 1.35rem;
            }

            .box-icon {
                width: 60px;
                height: 60px;
                font-size: 1.85rem;
            }

            .header-logo {
                width: 60px;
                height: 60px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .back-button {
                font-size: 0.9rem;
                padding: 0.8rem 1.5rem;
            }
        }

        /* Reset Password Modal */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .modal.show { display: flex; }
        .modal-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(2px);
        }
        .modal-container {
            position: relative;
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.25);
            overflow: hidden;
            animation: fadeInUp 0.3s ease;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.1rem 1.25rem;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-bottom: 1px solid #dbeafe;
        }
        .modal-header h3 { margin: 0; color: #1f2937; font-weight: 800; font-size: 1.05rem; }
        .modal-close { background: transparent; border: none; font-size: 1.1rem; color: #6b7280; cursor: pointer; }
        .modal-body { padding: 1.25rem; }
        .modal-actions { display: flex; gap: .75rem; justify-content: flex-end; padding: 1rem 1.25rem; border-top: 1px solid #eef2f7; background: #fafafa; }
        .link-forgot {
            display: inline-flex; align-items: center; gap: .35rem;
            color: #2563eb; font-weight: 700; font-size: .9rem; cursor: pointer; text-decoration: none;
        }
        .link-forgot:hover { text-decoration: underline; }
        
        /* Display Screen Button */
        .display-screen-btn {
            position: fixed;
            top: 1.5rem;
            left: 1.5rem;
            z-index: 1000;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem 1.75rem;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: var(--white);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4), 0 4px 12px rgba(0,0,0,0.2);
            backdrop-filter: blur(15px);
            animation: pulse 2s ease-in-out infinite;
        }
        
        .display-screen-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5), 0 6px 15px rgba(0,0,0,0.3);
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border-color: rgba(255,255,255,0.5);
        }
        
        .display-screen-btn:active {
            transform: translateY(-1px) scale(1.02);
        }
        
        .display-screen-btn i {
            font-size: 1.35rem;
            transition: transform 0.3s ease;
        }
        
        .display-screen-btn:hover i {
            transform: rotateY(360deg);
        }
        
        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4), 0 4px 12px rgba(0,0,0,0.2);
            }
            50% {
                box-shadow: 0 8px 25px rgba(245, 158, 11, 0.6), 0 6px 15px rgba(0,0,0,0.3);
            }
        }
        
        /* Display Screen Button in Login Area */
        .display-screen-section {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid rgba(255,255,255,0.2);
            text-align: center;
        }
        
        .display-screen-section .display-screen-btn {
            position: static;
            display: inline-flex;
            animation: none;
            margin: 0 auto;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.95) 0%, rgba(217, 119, 6, 0.95) 100%);
        }
        
        .display-screen-section-title {
            color: rgba(255,255,255,0.95);
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 968px) {
            .display-screen-btn {
                top: 1rem;
                left: 1rem;
                padding: 0.85rem 1.5rem;
                font-size: 0.9rem;
            }
            
            .display-screen-btn i {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 480px) {
            .display-screen-btn {
                top: 0.75rem;
                left: 0.75rem;
                padding: 0.75rem 1.25rem;
                font-size: 0.85rem;
            }
            
            .display-screen-btn i {
                font-size: 1.1rem;
            }
            
            .display-screen-section-title {
                font-size: 0.85rem;
            }
        }
  </style>
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="Holy Family Academy Logo" class="header-logo">
            <h1>Holy Family Academy</h1>
            <p>RFID Monitoring System Portal</p>
        </div>

        <!-- Role Selection Screen -->
        <?php 
            $hasStaffMessage = ($this->session->flashdata('error') && !$this->session->flashdata('teacher_success') && !$this->session->flashdata('teacher_error')) || 
                               ($this->session->flashdata('success') && !$this->session->flashdata('teacher_logout_success'));
            $hasTeacherMessage = $this->session->flashdata('teacher_error') || 
                                 $this->session->flashdata('teacher_success') || 
                                 $this->session->flashdata('teacher_logout_success');
            $hasAnyMessage = $hasStaffMessage || $hasTeacherMessage;
        ?>
        <div class="role-selection" id="roleSelection" style="<?= $hasAnyMessage ? 'display: none;' : '' ?>">
            <!-- Staff Card -->
            <div class="role-card staff-card" onclick="showLogin('staff')">
                <div class="role-card-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h2 class="role-card-title">Staff Login</h2>
                <p class="role-card-subtitle">Administrative Access</p>
                <div class="role-card-arrow">
                    <span>Proceed to Login</span>
                    <i class="fas fa-arrow-right"></i>
                </div>
            </div>

            <!-- Teacher Card -->
            <div class="role-card teacher-card" onclick="showLogin('teacher')">
                <div class="role-card-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h2 class="role-card-title">Teacher Portal</h2>
                <p class="role-card-subtitle">Educator Access</p>
                <div class="role-card-arrow">
                    <span>Proceed to Login</span>
                    <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </div>
        
        <!-- Display Screen Section for Role Selection -->
        <div class="display-screen-section" id="displayScreenSection" style="<?= $hasAnyMessage ? 'display: none;' : '' ?>">
            <p class="display-screen-section-title">
                <i class="fas fa-info-circle"></i> For Guards & Quick Access
            </p>
            <a href="<?= site_url('TopupLogs') ?>" class="display-screen-btn" style="position: static; animation: none;">
                <i class="fas fa-desktop"></i>
                <span>Open Display Screen</span>
            </a>
        </div>

        <!-- Login Container Wrapper -->
        <div class="login-container-wrapper <?= $hasAnyMessage ? 'active' : '' ?>" id="loginWrapper">
            <!-- Login Grid -->
            <div class="login-grid" id="loginGrid">
            <!-- Staff Login Box -->
            <div class="login-box" data-form="staff" <?= $hasTeacherMessage ? 'style="display: none;"' : '' ?>>
                <div class="box-header">
                    <div class="box-icon staff-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h2 class="box-title">Staff Login</h2>
                    <p class="box-subtitle">Administrative Access</p>
                </div>

                <!-- Flash Messages for Staff -->
                <?php if ($this->session->flashdata('error') && !$this->session->flashdata('teacher_success') && !$this->session->flashdata('teacher_error')): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= $this->session->flashdata('error'); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('logout_success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?= $this->session->flashdata('logout_success'); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success') && !$this->session->flashdata('teacher_logout_success') && !$this->session->flashdata('logout_success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?= $this->session->flashdata('success'); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Staff Login Form -->
                <form method="post" action="<?= site_url('StaffLogin/login'); ?>" id="staffLoginForm" autocomplete="off">
                    <input type="hidden" name="login_type" value="staff">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Username
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                name="username" 
                                class="form-input" 
                                placeholder="Enter your username"
                                required
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i>
                            Password
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                name="password" 
                                class="form-input" 
                                placeholder="Enter your password"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn btn-staff">
                        <i class="fas fa-sign-in-alt"></i>
                        Login as Staff
                    </button>
                </form>

                <div class="info-badge">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Staff Access Only</strong><br>
                        For administrative personnel and management.
                    </div>
                </div>
            </div>

            <!-- Teacher Login Box -->
            <div class="login-box" data-form="teacher" <?= $hasStaffMessage ? 'style="display: none;"' : '' ?>>
                <div class="box-header">
                    <div class="box-icon teacher-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h2 class="box-title">Teacher Portal</h2>
                    <p class="box-subtitle">Educator Access</p>
                </div>

                <!-- Flash Messages for Teacher -->
                <?php if ($this->session->flashdata('teacher_success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?= $this->session->flashdata('teacher_success'); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('teacher_logout_success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?= $this->session->flashdata('teacher_logout_success'); ?></span>
      </div>
    <?php endif; ?>

                <?php if ($this->session->flashdata('teacher_error')): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= $this->session->flashdata('teacher_error'); ?></span>
      </div>
    <?php endif; ?>

                <!-- Teacher Login Form -->
                <form method="post" action="<?= site_url('StaffLogin/login'); ?>" id="teacherLoginForm" autocomplete="off">
                    <input type="hidden" name="login_type" value="teacher">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Username
                            <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                name="username" 
                                class="form-input" 
                                placeholder="Enter your username"
                                required
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i>
                            Password
                            <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                name="password" 
                                class="form-input" 
                                placeholder="Enter your password"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn btn-teacher">
                        <i class="fas fa-sign-in-alt"></i>
                        Login as Teacher
                    </button>
    </form>
    
                <div class="info-badge">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>For Teachers</strong><br>
                        Access teaching tools and student management features.
                    </div>
                </div>
            </div>
        </div>

            <!-- Back Button -->
            <button class="back-button" id="backButton" onclick="showRoleSelection()">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Selection</span>
            </button>
            
            <!-- Display Screen Section -->
            <div class="display-screen-section">
                <p class="display-screen-section-title">
                    <i class="fas fa-info-circle"></i> For Guards & Quick Access
                </p>
                <a href="<?= site_url('TopupLogs') ?>" class="display-screen-btn">
                    <i class="fas fa-desktop"></i>
                    <span>Open Display Screen</span>
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p> 2025 Holy Family Academy. All rights reserved.</p>
        </div>
  </div>


    <script>
        // Add loading state to staff form submission
        document.getElementById('staffLoginForm').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
        });

        // Add loading state to teacher form submission
        document.getElementById('teacherLoginForm').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
        });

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

        // Role Selection & Login Toggle Functions
        let isTransitioning = false; // Prevent rapid clicks

        function showLogin(role) {
            if (isTransitioning) return; // Prevent multiple clicks
            isTransitioning = true;

            const roleSelection = document.getElementById('roleSelection');
            const displayScreenSection = document.getElementById('displayScreenSection');
            const loginWrapper = document.getElementById('loginWrapper');
            const loginGrid = document.getElementById('loginGrid');
            const roleCards = document.querySelectorAll('.role-card');

            // Disable all role cards during transition
            roleCards.forEach(card => card.classList.add('disabled'));

            // Store original HTML for restoration (clean version without inline styles)
            if (!window.originalLoginHTML) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = loginGrid.innerHTML;
                // Remove any inline display styles
                const allBoxes = tempDiv.querySelectorAll('.login-box');
                allBoxes.forEach(box => {
                    box.style.display = '';
                });
                window.originalLoginHTML = tempDiv.innerHTML;
            }

            // Hide role selection and display screen section with fade out
            roleSelection.style.transition = 'all 0.4s ease';
            roleSelection.style.opacity = '0';
            roleSelection.style.transform = 'translateY(-20px)';
            
            if (displayScreenSection) {
                displayScreenSection.style.transition = 'all 0.4s ease';
                displayScreenSection.style.opacity = '0';
                displayScreenSection.style.transform = 'translateY(-20px)';
            }

            setTimeout(() => {
                roleSelection.style.display = 'none';
                if (displayScreenSection) {
                    displayScreenSection.style.display = 'none';
                }
                
                // Clear and set the appropriate form
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = window.originalLoginHTML;
                
                if (role === 'staff') {
                    // Extract staff login box
                    const staffBox = tempDiv.querySelector('[data-form="staff"]');
                    if (staffBox) {
                        staffBox.style.display = '';
                        loginGrid.innerHTML = staffBox.outerHTML;
                    }
                } else if (role === 'teacher') {
                    // Extract teacher portal box
                    const teacherBox = tempDiv.querySelector('[data-form="teacher"]');
                    if (teacherBox) {
                        teacherBox.style.display = '';
                        loginGrid.innerHTML = teacherBox.outerHTML;
                    }
                }

                // Show login wrapper
                loginWrapper.classList.add('active');
                
                // Re-attach form submit listeners
                attachFormListeners();

                // Allow transitions again after animation completes
                setTimeout(() => {
                    isTransitioning = false;
                    roleCards.forEach(card => card.classList.remove('disabled'));
                }, 600);
            }, 400);
        }

        function showRoleSelection() {
            if (isTransitioning) return; // Prevent multiple clicks
            isTransitioning = true;

            const roleSelection = document.getElementById('roleSelection');
            const displayScreenSection = document.getElementById('displayScreenSection');
            const loginWrapper = document.getElementById('loginWrapper');
            const loginGrid = document.getElementById('loginGrid');
            const backButton = document.getElementById('backButton');
            const roleCards = document.querySelectorAll('.role-card');

            // Disable back button during transition
            backButton.classList.add('disabled');

            // Hide login wrapper
            loginWrapper.style.transition = 'all 0.4s ease';
            loginWrapper.style.opacity = '0';
            loginWrapper.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                loginWrapper.classList.remove('active');
                
                // Restore original HTML with both forms
                if (window.originalLoginHTML) {
                    loginGrid.innerHTML = window.originalLoginHTML;
                }

                // Show role selection and display screen section
                roleSelection.style.display = 'flex';
                if (displayScreenSection) {
                    displayScreenSection.style.display = 'block';
                }
                setTimeout(() => {
                    roleSelection.style.opacity = '1';
                    roleSelection.style.transform = 'translateY(0)';
                    if (displayScreenSection) {
                        displayScreenSection.style.opacity = '1';
                        displayScreenSection.style.transform = 'translateY(0)';
                    }
                    loginWrapper.style.opacity = '1';
                    loginWrapper.style.transform = 'translateY(0)';
                    
                    // Re-enable cards and allow transitions again
                    roleCards.forEach(card => card.classList.remove('disabled'));
                    backButton.classList.remove('disabled');
                    isTransitioning = false;
                }, 50);
            }, 400);
        }

        function attachFormListeners() {
          // Reattach submit loading class
          const tForm = document.getElementById('teacherLoginForm');
          if (tForm) {
            tForm.addEventListener('submit', function(){
              const btn = this.querySelector('button[type="submit"]');
              if (btn) btn.classList.add('loading');
            });
          }
        }
    </script>
</body>
</html>
