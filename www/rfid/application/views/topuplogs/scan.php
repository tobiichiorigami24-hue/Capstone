<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFID Entry Scanner - Holy Family Academy</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
  <style>
    :root {
            --primary-green: #10b981;
            --primary-green-dark: #059669;
            --header-green: #2E6B3D;
            --accent-teal: #20B2AA;
            --accent-blue: #3b82f6;
            --accent-orange: #f59e0b;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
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
            min-height: 100vh;
      display: flex;
      flex-direction: column;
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
            position: relative;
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
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .logo:hover {
            transform: translateY(-50%) scale(1.1);
            filter: drop-shadow(0 4px 12px rgba(255, 255, 255, 0.5));
        }
        
        .logo:active {
            transform: translateY(-50%) scale(0.95);
        }
        
        .logo-link {
            display: inline-block;
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            z-index: 10;
        }

        .header-content {
      position: relative;
      z-index: 2;
    }

        .header-content h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header-content p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        /* Main Container */
    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

        .scanner-container {
            background: linear-gradient(135deg, #ffffff 0%, #f8fffe 50%, #f3f8f6 100%);
            width: 100%;
            max-width: 1650px;
            border-radius: 28px;
            box-shadow: 0 16px 48px rgba(46, 107, 61, 0.12), 0 8px 24px rgba(0,0,0,0.08);
            padding: 2.5rem 2.5rem;
            margin: 0 auto;
            border: 1px solid rgba(46, 107, 61, 0.08);
        }

        /* DateTime Display */
        .datetime-display {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid rgba(46, 107, 61, 0.1);
        }

        .datetime-display h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--header-green);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .datetime-display h2 i {
            font-size: 1.6rem;
        }

        .datetime-display p {
            font-size: 1.1rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        .datetime-display p i {
            margin-right: 0.5rem;
        }

        /* Student Info Area */
        .student-info {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 3rem;
            margin: 0 auto 1.5rem auto;
            max-width: 1400px;
            align-items: stretch;
            width: 100%;
        }

        .photo-section {
            background: linear-gradient(135deg, #ffffff 0%, #f8fffe 100%);
            border-radius: 20px;
      padding: 2rem;
            transition: all 0.4s ease;
            border: 3px solid rgba(46, 107, 61, 0.2);
      display: flex;
      flex-direction: column;
            box-shadow: 0 8px 24px rgba(46, 107, 61, 0.1), 0 2px 8px rgba(0,0,0,0.06);
            position: relative;
            overflow: hidden;
        }

        .photo-section::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, var(--header-green), #20B2AA);
            border-radius: 20px;
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: -1;
        }

        .photo-section.active {
            border-color: var(--header-green);
            box-shadow: 0 12px 32px rgba(46, 107, 61, 0.25), 0 4px 16px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }

        .photo-section.active::before {
            opacity: 0.1;
    }

    .photo-box {
            width: 100%;
            height: 440px;
            background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f6 100%);
            border-radius: 16px;
      background-size: cover;
      background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b9b7a;
            font-size: 1.1rem;
            box-shadow: inset 0 2px 8px rgba(46, 107, 61, 0.08), 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            border: 2px solid rgba(46, 107, 61, 0.15);
            position: relative;
            overflow: hidden;
        }

        .photo-box::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent, rgba(46, 107, 61, 0.05));
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .photo-box:hover::before {
            opacity: 1;
        }

        .photo-box.loaded {
            box-shadow: 0 8px 24px rgba(46, 107, 61, 0.2), 0 4px 12px rgba(0,0,0,0.1);
            border-color: var(--header-green);
        }

        .photo-placeholder {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .photo-placeholder i {
            font-size: 6rem;
            margin-bottom: 1rem;
            display: block;
            color: #2E6B3D;
            filter: drop-shadow(0 6px 12px rgba(46, 107, 61, 0.25));
            transition: all 0.4s ease;
            animation: pulse-icon 2.5s ease-in-out infinite;
        }

        @keyframes pulse-icon {
            0%, 100% {
                transform: scale(1);
                opacity: 0.85;
            }
            50% {
                transform: scale(1.05);
                opacity: 1;
            }
        }

        .photo-placeholder:hover i {
            transform: scale(1.15);
            color: var(--header-green);
            animation: none;
        }

        .photo-placeholder div {
            font-weight: 700;
            font-size: 1.15rem;
            color: #2E6B3D;
            letter-spacing: 0.8px;
            opacity: 0.9;
        }

        /* Details Section */
        .details-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.75rem 2.5rem;
            height: 100%;
            align-content: center;
            padding: 1.5rem 0;
        }

        .detail-row {
            background: linear-gradient(135deg, #ffffff 0%, #fafffe 100%);
            padding: 1.75rem 2rem;
            border-radius: 16px;
      display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(46, 107, 61, 0.08), 0 2px 6px rgba(0,0,0,0.05);
            border: 2px solid rgba(46, 107, 61, 0.15);
            position: relative;
            overflow: hidden;
        }

        .detail-row::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--header-green), #20B2AA);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .detail-row:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(46, 107, 61, 0.18), 0 4px 12px rgba(0,0,0,0.08);
            border-color: rgba(46, 107, 61, 0.35);
        }

        .detail-row:hover::before {
            opacity: 1;
        }

        .detail-row:hover .detail-icon {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 6px 16px rgba(46, 107, 61, 0.35);
        }

        .detail-icon {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2E6B3D 0%, #1f5a3a 100%);
            color: var(--white);
      display: flex;
            align-items: center;
      justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 16px rgba(46, 107, 61, 0.25), 0 2px 8px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .detail-icon::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.3), transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .detail-icon:hover::before {
            opacity: 1;
        }

        .detail-content {
            flex: 1;
        }

        .detail-label {
            font-size: 0.7rem;
            color: #2E6B3D;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
            opacity: 0.85;
        }

        .detail-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.3;
            text-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .detail-value.empty {
            color: #2E6B3D;
            font-weight: 600;
            font-style: normal;
            font-size: 1.3rem;
            opacity: 0.9;
            animation: pulse-text 2s ease-in-out infinite;
        }

        @keyframes pulse-text {
            0%, 100% {
                opacity: 0.8;
            }
            50% {
                opacity: 1;
            }
        }

        /* Time In Section */
        .time-in-section {
            background: linear-gradient(135deg, #2E6B3D 0%, #1f5a3a 100%);
            padding: 2.5rem 4rem;
            border-radius: 20px;
            color: var(--white);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            box-shadow: 0 12px 32px rgba(46, 107, 61, 0.3), 0 4px 16px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,0.1);
        }

        .time-in-section::before {
            content: '';
      position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1), transparent 70%);
            animation: shimmer 8s infinite linear;
        }

        @keyframes shimmer {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .time-box {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .time-box-label {
            font-size: 1rem;
      font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            opacity: 0.95;
            margin-bottom: 0.75rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .time-box-label i {
            margin-right: 0.5rem;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .time-box-value {
            font-size: 2.5rem;
            font-weight: 900;
            text-shadow: 0 3px 6px rgba(0,0,0,0.3);
            letter-spacing: 1px;
        }

        /* Hidden RFID Input */
    #rfid-input {
      position: absolute;
            top: -1000px;
            left: -1000px;
        }

        /* Animations */
        @keyframes fadeInUp {
      from {
        opacity: 0;
                transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

        .animate-in {
            animation: fadeInUp 0.5s ease forwards;
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(46, 107, 61, 0.3);
            }
            50% {
                box-shadow: 0 0 40px rgba(46, 107, 61, 0.6);
            }
        }

        .glow-effect {
            animation: glow 1s ease-in-out;
        }

        /* Responsive */
    @media (max-width: 768px) {
            header {
                padding: 1.5rem 0;
            }

            .logo {
                height: 5rem;
            }

            header h1 {
                font-size: 1.4rem;
            }

            .scanner-container {
                padding: 1.5rem;
                max-width: 100%;
            }

            .student-info {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

      .photo-box {
                height: 300px;
            }

            .details-section {
                grid-template-columns: 1fr;
                gap: 1.25rem;
                padding: 1rem;
            }

            .detail-row {
                padding: 1.25rem 1.5rem;
            }

            .detail-value {
                font-size: 1.2rem;
            }

            .time-box-value {
                font-size: 2rem;
            }

            .datetime-display h2 {
                font-size: 1.5rem;
            }

            .datetime-display p {
                font-size: 1.1rem;
            }

            .detail-icon {
                width: 48px;
                height: 48px;
        font-size: 1.2rem;
      }

            .time-in-section {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 2rem;
            }

            .time-box-value {
                font-size: 1.8rem;
      }
    }

        /* Custom Notification Window */
        .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .notification-overlay.show {
            opacity: 1;
            pointer-events: all;
        }

        .notification-window {
            background: linear-gradient(135deg, #ffffff 0%, #fff5f5 100%);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(220, 38, 38, 0.3), 0 8px 24px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 90%;
            z-index: 10000;
            opacity: 0;
            transform: scale(0.9) translateY(-20px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 3px solid #ef4444;
            overflow: hidden;
        }

        .notification-window.show {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .notification-header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #ffffff;
            padding: 1.25rem 1.75rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }

        .notification-header i {
            font-size: 1.75rem;
            color: #ffffff;
            flex-shrink: 0;
        }

        .notification-header .title {
            font-size: 1.1rem;
            font-weight: 700;
            flex: 1;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .notification-body {
            padding: 2.5rem 2rem;
            color: #7f1d1d;
            font-size: 1.15rem;
            font-weight: 500;
            line-height: 1.6;
            text-align: center;
        }
  </style>
</head>
<body>
    <!-- Hidden RFID Input -->
    <input type="text" id="rfid-input" autocomplete="off" autofocus>

    <!-- Header -->
  <header>
    <a href="<?= site_url('Dashboard') ?>" class="logo-link" title="Go to Dashboard">
        <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
    </a>
        <div class="header-content">
            <h1><i class="fas fa-sign-in-alt"></i> Student Scanner</h1>
            <p>RFID Entrance Monitoring System with SMS Notification and Data Visualization Using a Time Log Validation Algorithm</p>
        </div>
  </header>

    <!-- Main Content -->
  <main>
        <div class="scanner-container">
            <!-- Date & Time Display -->
            <div class="datetime-display">
                <h2>
                    <i class="fas fa-calendar-alt"></i>
                    <span id="live-date">Loading...</span>
                </h2>
                <p>
                    <i class="fas fa-clock"></i>
                    <span id="live-clock">--:-- --</span>
                </p>
            </div>

            <!-- Student Information -->
            <div class="student-info">
                <!-- Photo Section -->
                <div class="photo-section" id="photo-section">
                    <div class="photo-box" id="photo-box">
                        <div class="photo-placeholder">
                            <i class="fas fa-user-circle"></i>
                            <div>Student Photo</div>
                        </div>
                    </div>
                </div>

                <!-- Details Section -->
                <div class="details-section">
                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Student ID Number</div>
                            <div class="detail-value empty" id="stu-id">--</div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Student Name</div>
                            <div class="detail-value empty" id="stu-name">--</div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Grade Level</div>
                            <div class="detail-value empty" id="stu-grade-level">--</div>
                        </div>
      </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-chalkboard"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Grade & Section</div>
                            <div class="detail-value empty" id="stu-grade-section">--</div>
                        </div>
                    </div>
        </div>
      </div>

            <!-- Time In Section -->
            <div class="time-in-section">
                <div class="time-box">
                    <div class="time-box-label">
                        <i class="fas fa-clock"></i> Time In
                    </div>
                    <div class="time-box-value" id="stu-time">Ready</div>
                </div>
                <div class="time-box">
                    <div class="time-box-label">
                        <i class="fas fa-calendar"></i> Date
                    </div>
                    <div class="time-box-value" id="stu-date">Today</div>
                </div>
            </div>
    </div>
  </main>

  <script>
        // Update date and time
    function updateDateTime() {
      const now = new Date();

      const timeStr = now.toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
            });

      const dateStr = now.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
                day: 'numeric'
      });

      document.getElementById('live-clock').textContent = timeStr;
      document.getElementById('live-date').textContent = dateStr;
    }

    setInterval(updateDateTime, 1000);
    updateDateTime();

        // Elements
    const input = document.getElementById('rfid-input');
    const photoBox = document.getElementById('photo-box');
        const photoSection = document.getElementById('photo-section');
    const nameEl = document.getElementById('stu-name');
    const idEl = document.getElementById('stu-id');
        const gradeLevelEl = document.getElementById('stu-grade-level');
        const gradeSectionEl = document.getElementById('stu-grade-section');
    const timeEl = document.getElementById('stu-time');
        const dateEl = document.getElementById('stu-date');

        // Variable to store photo timeout
        let photoTimeout = null;

        // Clear only the photo
        function clearPhoto() {
            // Reset photo
            photoBox.style.backgroundImage = '';
            photoBox.innerHTML = `
                <div class="photo-placeholder">
                    <i class="fas fa-user-circle"></i>
                    <div>Student Photo</div>
                </div>
            `;
            photoBox.classList.remove('loaded', 'animate-in', 'glow-effect');
            photoSection.classList.remove('active');
        }

        // Clear all student info (for initial state)
        function clearStudentInfo() {
            // Reset photo
            photoBox.style.backgroundImage = '';
            photoBox.innerHTML = `
                <div class="photo-placeholder">
                    <i class="fas fa-user-circle"></i>
                    <div>Student Photo</div>
                </div>
            `;
            photoBox.classList.remove('loaded', 'animate-in', 'glow-effect');
            photoSection.classList.remove('active');
            
            // Reset student details
            idEl.textContent = '--';
            idEl.classList.add('empty');
            
            nameEl.textContent = '--';
            nameEl.classList.add('empty');
            nameEl.classList.remove('animate-in');
            
            gradeLevelEl.textContent = '--';
            gradeLevelEl.classList.add('empty');
            
            gradeSectionEl.textContent = '--';
            gradeSectionEl.classList.add('empty');
            
            // Reset time and date
            timeEl.textContent = 'Ready';
            dateEl.textContent = 'Today';
        }
        
        // RFID Scanner - Queue System to handle rapid taps
        const rfidQueue = [];
        let isProcessingQueue = false;
        let currentProcessingCode = null; // Track currently processing RFID
        let currentRequestAbortController = null; // To cancel ongoing requests
        
        // Function to clear current display immediately
        function clearCurrentDisplay() {
            // Clear photo immediately
            photoBox.style.backgroundImage = '';
            photoBox.innerHTML = `
                <div class="photo-placeholder">
                    <i class="fas fa-user-circle"></i>
                    <div>Student Photo</div>
                </div>
            `;
            photoBox.classList.remove('loaded', 'animate-in', 'glow-effect');
            photoSection.classList.remove('active');
            
            // Clear all student info
            clearStudentInfo();
        }
        
        // Function to process the queue
        function processQueue() {
            if (rfidQueue.length === 0) {
                isProcessingQueue = false;
                currentProcessingCode = null;
                return;
            }
            
            // Cancel any ongoing request
            if (currentRequestAbortController) {
                currentRequestAbortController.abort();
                currentRequestAbortController = null;
            }
            
            // Clear current display immediately when starting new scan
            clearCurrentDisplay();
            
            isProcessingQueue = true;
            const { code, timestamp } = rfidQueue.shift();
            currentProcessingCode = code;
            
            // Clear any existing photo timeout
            if (photoTimeout) {
                clearTimeout(photoTimeout);
                photoTimeout = null;
            }

            // Disable transitions for instant clearing
            const detailRows = document.querySelectorAll('.detail-row');
            detailRows.forEach(row => {
                row.style.transition = 'none';
            });
            photoBox.style.transition = 'none';
            photoSection.style.transition = 'none';
            [nameEl, idEl, gradeLevelEl, gradeSectionEl].forEach(el => {
                el.style.transition = 'none';
            });

            // Force reflow for immediate rendering
            void photoBox.offsetHeight;
            void nameEl.offsetHeight;

            // Create abort controller for this request
            currentRequestAbortController = new AbortController();

            // Fetch student data
            fetch("<?= site_url('TopupLogs/scan') ?>", {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'rfid_code=' + encodeURIComponent(code),
                signal: currentRequestAbortController.signal
            })
            .then(res => res.json())
            .then(json => {
                // Check if a newer RFID was already processed
                if (currentProcessingCode !== code) {
                    // This response is outdated, ignore it
                    isProcessingQueue = false;
                    processQueue();
                    return;
                }
                
                if (json.error) {
                    showNotification(json.error);
                    // Continue processing queue immediately
                    isProcessingQueue = false;
                    processQueue();
                    return;
                }

                // Check if this is a visitor
                if (json.type === 'visitor') {
                    // Show welcome notification instead of error
                    showWelcomeNotification(json.message || 'Welcome, Visitor');
                    
                    // Clear student info display
                    clearStudentInfo();
                    
                    // Continue processing queue immediately - no delay
                    isProcessingQueue = false;
                    processQueue();
                    return;
                }

                // Disable all transitions for instant update - NO DELAY
                const detailRows = document.querySelectorAll('.detail-row');
                detailRows.forEach(row => {
                    row.style.transition = 'none';
                });
                photoBox.style.transition = 'none';
                photoSection.style.transition = 'none';
                [nameEl, idEl, gradeLevelEl, gradeSectionEl, timeEl, dateEl].forEach(el => {
                    if (el) el.style.transition = 'none';
                });

                // Reset styles for student display
                nameEl.style.fontSize = '';
                nameEl.style.fontWeight = '';
                nameEl.style.color = '';
                idEl.style.fontSize = '';
                idEl.style.color = '';

                // Update ALL details immediately - synchronous DOM updates
                nameEl.textContent = json.first_name + ' ' + json.last_name;
                nameEl.classList.remove('empty');

                idEl.textContent = json.student_ids;
                idEl.classList.remove('empty');

                gradeLevelEl.textContent = json.grade_level;
                gradeLevelEl.classList.remove('empty');

                gradeSectionEl.textContent = json.grade + ' - ' + json.section;
                gradeSectionEl.classList.remove('empty');

                // Update photo immediately
                photoBox.style.backgroundImage = `url('${json.image}')`;
                photoBox.innerHTML = '';
                photoBox.classList.add('loaded');
                photoSection.classList.add('active');

                // Update time immediately
                const now = new Date();
                timeEl.textContent = now.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });

                dateEl.textContent = now.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                // Force immediate browser reflow/repaint - no waiting
                void photoBox.offsetHeight;

                // Process next item in queue immediately - no delay
                // The display will show until a new RFID is scanned
                isProcessingQueue = false;
                processQueue();

                // Re-enable transitions after update (for hover effects only)
                setTimeout(() => {
                    detailRows.forEach(row => {
                        row.style.transition = '';
                    });
                    photoBox.style.transition = '';
                    photoSection.style.transition = '';
                    [nameEl, idEl, gradeLevelEl, gradeSectionEl, timeEl, dateEl].forEach(el => {
                        if (el) el.style.transition = '';
                    });
                }, 10);
            })
            .catch(err => {
                // Ignore aborted requests (when new scan interrupts)
                if (err.name === 'AbortError') {
                    return;
                }
                
                // Check if this request is still relevant
                if (currentProcessingCode !== code) {
                    return;
                }
                
                console.error('Error:', err);
                showNotification('Scanner error. Please try again.');
                // Continue processing queue immediately on error
                isProcessingQueue = false;
                processQueue();
            });
        }
        
        // RFID input handler - adds to queue and processes immediately
        input.addEventListener('keypress', e => {
            if (e.key === 'Enter') {
                const code = input.value.trim();
                input.value = '';
                if (!code) return;

                // Cancel any ongoing request to interrupt current processing
                if (currentRequestAbortController) {
                    currentRequestAbortController.abort();
                    currentRequestAbortController = null;
                }

                // Clear current display immediately
                clearCurrentDisplay();

                // Clear queue and add new scan (only process the latest scan)
                rfidQueue.length = 0;
                rfidQueue.push({
                    code: code,
                    timestamp: Date.now()
                });

                // Reset processing flag and process immediately
                isProcessingQueue = false;
                processQueue();
            }
        });

        // Custom Notification Function
        function showNotification(message) {
            // Remove existing notification if any
            const existing = document.querySelector('.notification-overlay');
            if (existing) {
                existing.remove();
            }

            // Create overlay
            const overlay = document.createElement('div');
            overlay.className = 'notification-overlay';
            
            // Create window container
            const notificationWindow = document.createElement('div');
            notificationWindow.className = 'notification-window';
            notificationWindow.innerHTML = `
                <div class="notification-header">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div class="title">Unauthorized Access</div>
                </div>
                <div class="notification-body">
                    ${message}
                </div>
            `;
            
            overlay.appendChild(notificationWindow);
            document.body.appendChild(overlay);
            
            // Trigger animation
            setTimeout(() => {
                overlay.classList.add('show');
                notificationWindow.classList.add('show');
            }, 10);
            
            // Close on overlay click
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    closeNotification(overlay);
                }
            });
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                closeNotification(overlay);
            }, 5000);
        }

        function showWelcomeNotification(message) {
            // Remove existing notification if any
            const existing = document.querySelector('.notification-overlay');
            if (existing) {
                existing.remove();
            }

            // Create overlay
            const overlay = document.createElement('div');
            overlay.className = 'notification-overlay';
            
            // Create window container with success styling
            const notificationWindow = document.createElement('div');
            notificationWindow.className = 'notification-window';
            notificationWindow.style.background = 'linear-gradient(135deg, #ffffff 0%, #f0fdf4 40%, #2E6B3D 100%)';
            notificationWindow.style.border = 'none';
            notificationWindow.style.boxShadow = '0 20px 60px rgba(46, 107, 61, 0.3), 0 8px 24px rgba(0,0,0,0.2)';
            notificationWindow.style.maxWidth = '750px';
            notificationWindow.style.width = '95%';
            notificationWindow.innerHTML = `
                <div class="notification-header" style="background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 60%, #2E6B3D 100%); padding: 2.5rem 3rem; border-bottom: 2px solid rgba(46, 107, 61, 0.2);">
                    <i class="fas fa-check-circle" style="color: #2E6B3D; font-size: 4rem; filter: drop-shadow(0 2px 4px rgba(46, 107, 61, 0.3));"></i>
                    <div class="title" style="color: #2E6B3D; font-size: 2.5rem; font-weight: 800; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Welcome!</div>
                </div>
                <div class="notification-body" style="background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 70%, #d1fae5 100%); color: #1f5a3a; font-size: 2rem; font-weight: 700; padding: 3rem; text-align: center;">
                    ${message}
                </div>
            `;
            
            overlay.appendChild(notificationWindow);
            document.body.appendChild(overlay);
            
            // Trigger animation
            setTimeout(() => {
                overlay.classList.add('show');
                notificationWindow.classList.add('show');
            }, 10);
            
            // Close on overlay click
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    closeNotification(overlay);
                }
            });
            
            // Auto-hide after 3 seconds
            setTimeout(() => {
                closeNotification(overlay);
            }, 3000);
        }

        function closeNotification(overlay) {
            const notificationWindow = overlay.querySelector('.notification-window');
            overlay.classList.remove('show');
            notificationWindow.classList.remove('show');
            setTimeout(() => {
                overlay.remove();
            }, 300);
        }

        // Keep input focused
    window.addEventListener('click', () => input.focus());
        window.addEventListener('focus', () => input.focus());
        
        // Auto-focus on page load
        input.focus();
  </script>
</body>
</html>
