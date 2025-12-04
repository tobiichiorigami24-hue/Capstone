<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Logs - RFID System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-green: #10b981;
      --primary-green-dark: #059669;
      --secondary-green: #d1fae5;
      --accent-blue: #3b82f6;
      --accent-blue-light: #dbeafe;
      --accent-red: #ef4444;
      --accent-red-light: #fee2e2;
      --accent-orange: #f59e0b;
      --accent-orange-light: #fef3c7;
      --white:rgb(255, 255, 255);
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
      --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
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
      background:rgb(207, 250, 180);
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
      margin-left: auto;
      margin-right: auto;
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

    /* Navigation icons with colors */
    nav a:nth-child(1) i { color: var(--accent-blue); } /* Dashboard */
    nav a:nth-child(2) i { color: var(--primary-green); } /* Student Logs */
    nav a:nth-child(3) i { color: var(--accent-orange); } /* Student Information */
    nav a:nth-child(4) i { color: var(--accent-blue); } /* Update Photos */
    nav a:nth-child(5) i { color: var(--accent-orange); } /* Reports */
    nav a:nth-child(6) i { color: var(--accent-blue); } /* SMS Notifications */
    nav a:nth-child(7) i { color: var(--accent-purple); } /* Data Visualization */
    nav a:nth-child(8) i { color: var(--accent-red); } /* Logout */

    nav a:hover i {
      color: inherit !important;
    }

    .container {
      max-width: 95%;
      margin: 0 auto;
      padding: 1rem;
      min-height: calc(100vh - 200px);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .stat-card {
      background: #ffffff;
      padding: 1rem;
      border-radius: 0.75rem;
      box-shadow: var(--shadow);
      border: 1px solid var(--gray-200);
      transition: all 0.2s ease;
    }

    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .stat-card h3 {
      color: var(--gray-600);
      font-size: 0.8125rem;
      font-weight: 500;
      margin-bottom: 0.375rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .stat-card .value {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--primary-green);
    }

    .stat-card small {
      font-size: 0.75rem;
    }

    .main-card {
      background: #ffffff;
      border-radius: 0.75rem;
      padding: 1.25rem;
      box-shadow: var(--shadow-lg);
      border: 1px solid var(--gray-200);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.25rem;
      padding-bottom: 0.75rem;
      border-bottom: 2px solid var(--gray-100);
    }

    .card-header h2 {
      color: var(--gray-800);
      font-size: 1.35rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .filters-section {
      background: var(--gray-50);
      padding: 1rem;
      border-radius: 0.5rem;
      margin-bottom: 1.25rem;
      border: 1px solid var(--gray-200);
    }

    .filters-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 0.75rem;
      margin-bottom: 0.75rem;
    }

    .filter-group {
      display: flex;
      flex-direction: column;
      gap: 0.375rem;
    }

    .filter-group label {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--gray-700);
    }

    .filter-group input,
    .filter-group select {
      padding: 0.75rem;
      border: 1px solid var(--gray-300);
      border-radius: 0.5rem;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      background: var(--white);
    }

    .filter-group input:focus,
    .filter-group select:focus {
      outline: none;
      border-color: var(--primary-green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    /* Modern Date Input Styling */
    .filter-group input[type="date"] {
      padding: 0.75rem 1rem;
      border: 2px solid var(--gray-300);
      border-radius: 0.75rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--gray-700);
      background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
      cursor: pointer;
      position: relative;
      transition: all 0.3s ease;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .filter-group input[type="date"]:hover {
      border-color: var(--primary-green);
      background: linear-gradient(135deg, #ffffff 0%, #ecfdf5 100%);
      box-shadow: 0 4px 8px rgba(16, 185, 129, 0.15);
      transform: translateY(-1px);
    }

    .filter-group input[type="date"]:focus {
      outline: none;
      border-color: var(--primary-green);
      background: linear-gradient(135deg, #ffffff 0%, #ecfdf5 100%);
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2), 0 4px 12px rgba(16, 185, 129, 0.25);
      transform: translateY(-2px);
    }

    /* Date input calendar icon styling */
    .filter-group input[type="date"]::-webkit-calendar-picker-indicator {
      cursor: pointer;
      border-radius: 0.25rem;
      padding: 0.25rem;
      transition: all 0.2s ease;
      filter: invert(35%) sepia(0%) saturate(0%) hue-rotate(0deg) brightness(95%) contrast(90%);
    }

    .filter-group input[type="date"]::-webkit-calendar-picker-indicator:hover {
      background: rgba(16, 185, 129, 0.1);
      filter: invert(54%) sepia(57%) saturate(440%) hue-rotate(112deg) brightness(93%) contrast(90%);
    }

    /* Date input placeholder effect */
    .filter-group input[type="date"]:invalid {
      color: var(--gray-400);
    }

    .filter-group input[type="date"]:valid {
      color: var(--gray-700);
      font-weight: 600;
    }

    .filter-actions {
      display: flex;
      gap: 1rem;
      justify-content: flex-end;
      margin-top: 1rem;
    }

    .btn {
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 0.75rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      text-decoration: none;
      font-size: 0.875rem;
      border: 2px solid transparent;
      position: relative;
      overflow: hidden;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .btn:hover::before {
      left: 100%;
    }

    .btn-primary {
      background: #266640;
      color: var(--white);
      border-color: #266640;
      box-shadow: var(--shadow-md);
    }

    .btn-primary:hover {
      background: #1e4d2b;
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    .btn-secondary {
      background: linear-gradient(135deg, var(--gray-100) 0%, #f3f4f6 100%);
      color: var(--gray-700);
      border-color: var(--gray-300);
    }

    .btn-secondary:hover {
      background: linear-gradient(135deg, var(--gray-200) 0%, #e5e7eb 100%);
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .logs-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
      background: #ffffff;
      border-radius: 0.75rem;
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .logs-table th {
      background: #f8f9fa;
      color: var(--gray-700);
      font-weight: 600;
      padding: 1rem;
      text-align: left;
      border-bottom: 2px solid var(--gray-200);
      font-size: 0.875rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .logs-table td {
      padding: 1rem;
      border-bottom: 1px solid var(--gray-200);
      vertical-align: middle;
    }

    .logs-table tbody tr {
      transition: background-color 0.2s ease;
    }

    .logs-table tbody tr:hover {
      background: #f8f9fa;
    }

    .log-type-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      padding: 0.25rem 0.75rem;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .log-type-entry {
      background: var(--accent-blue-light);
      color: var(--accent-blue);
    }

    .log-type-exit {
      background: var(--accent-red-light);
      color: var(--accent-red);
    }

    .student-info {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .student-avatar {
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--gray-200);
    }

    .student-details h4 {
      font-weight: 600;
      color: var(--gray-800);
      margin-bottom: 0.125rem;
    }

    .student-details p {
      font-size: 0.875rem;
      color: var(--gray-500);
    }

    .time-info {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }

    .time-main {
      font-weight: 500;
      color: var(--gray-800);
    }

    .time-sub {
      font-size: 0.75rem;
      color: var(--gray-500);
    }

    .no-data {
      text-align: center;
      padding: 3rem;
      color: var(--gray-500);
    }

    .no-data i {
      font-size: 3rem;
      margin-bottom: 1rem;
      opacity: 0.5;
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

    /* Modal Styles */
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.7);
      z-index: 9998;
      backdrop-filter: blur(4px);
    }

    .modal-overlay.show {
      display: flex;
      align-items: center;
      justify-content: center;
      animation: fadeIn 0.3s ease;
    }

    .modal-container {
      background: var(--white);
      border-radius: 20px;
      max-width: 95vw;
      max-height: 90vh;
      width: 1400px;
      box-shadow: 0 30px 70px rgba(0,0,0,0.35), 
                  0 0 100px rgba(46, 107, 61, 0.15),
                  0 0 0 1px rgba(46, 107, 61, 0.1);
      display: flex;
      flex-direction: column;
      animation: modalSlideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      overflow: hidden;
      border: 2px solid rgba(46, 107, 61, 0.1);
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

    .modal-header {
      background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
      color: var(--white);
      padding: 1.75rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 20px rgba(46, 107, 61, 0.25);
      position: relative;
      overflow: hidden;
    }

    .modal-header::before {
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

    .modal-header > * {
      position: relative;
      z-index: 2;
    }

    .modal-header h2 {
      font-size: 1.75rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin: 0;
    }

    .modal-close {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: var(--white);
      font-size: 1.5rem;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .modal-close:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: rotate(90deg);
    }

    .modal-body {
      padding: 2rem;
      overflow-y: auto;
      flex: 1;
      background: var(--gray-50);
    }

    .modal-controls {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      background: var(--gray-50);
      padding: 1.25rem;
      border-radius: 1rem;
      border: 1px solid var(--gray-200);
    }

    .filter-btn {
      font-size: 0.9rem;
      white-space: nowrap;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .filter-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .filter-btn:active {
      transform: translateY(0);
    }

    .filter-btn.active {
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* Cleanup Confirmation Modal Styles */
    #cleanupConfirmModal .modal-container {
      max-width: 550px;
      width: 90%;
      margin: auto;
    }
    
    #cleanupResultModal .modal-container {
      max-width: 450px;
      width: 90%;
      margin: auto;
    }

    #cleanupConfirmModal .modal-header {
      background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
    }

    #cleanupConfirmModal .modal-body {
      text-align: center;
      padding: 2.5rem 2rem;
    }

    .cleanup-icon {
      width: 80px;
      height: 80px;
      margin: 0 auto 1.5rem;
      background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      color: var(--primary-green);
      border: 4px solid #34d399;
    }

    .cleanup-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--gray-800);
      margin-bottom: 1rem;
    }

    .cleanup-message {
      font-size: 1rem;
      color: var(--gray-600);
      line-height: 1.6;
      margin-bottom: 1.5rem;
    }

    .cleanup-details {
      background: #d1fae5;
      border-left: 4px solid var(--primary-green);
      border-radius: 0.5rem;
      padding: 1.25rem;
      margin: 1.5rem 0;
      text-align: left;
    }

    .cleanup-details h4 {
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--gray-800);
      margin: 0 0 0.75rem 0;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .cleanup-details ul {
      margin: 0;
      padding-left: 1.5rem;
      list-style: none;
    }

    .cleanup-details li {
      font-size: 0.9rem;
      color: var(--gray-700);
      margin-bottom: 0.5rem;
      position: relative;
      padding-left: 1.25rem;
    }

    .cleanup-details li:before {
      content: "•";
      position: absolute;
      left: 0;
      color: var(--primary-green);
      font-weight: bold;
      font-size: 1.2rem;
    }

    .cleanup-details li:last-child {
      margin-bottom: 0;
    }

    .cleanup-warning {
      background: #fee2e2;
      border-left: 4px solid #ef4444;
      border-radius: 0.5rem;
      padding: 1rem;
      margin: 1.5rem 0;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .cleanup-warning i {
      color: #ef4444;
      font-size: 1.25rem;
    }

    .cleanup-warning span {
      font-size: 0.9rem;
      color: var(--gray-700);
      font-weight: 500;
    }

    .cleanup-actions {
      display: flex;
      gap: 1rem;
      justify-content: center;
      margin-top: 2rem;
    }

    .btn-cancel {
      background: var(--gray-200);
      color: var(--gray-700);
      border: 2px solid var(--gray-300);
      padding: 0.75rem 2rem;
      border-radius: 0.5rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-cancel:hover {
      background: var(--gray-300);
      border-color: var(--gray-400);
    }

    .btn-confirm-cleanup {
      background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
      color: white;
      border: none;
      padding: 0.75rem 2rem;
      border-radius: 0.5rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-confirm-cleanup:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
    }

    .btn-confirm-cleanup:active {
      transform: translateY(0);
    }

    .btn-confirm-cleanup:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    /* Success/Error Modal Styles */
    #cleanupResultModal .modal-header {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    #cleanupResultModal.error .modal-header {
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .result-icon {
      width: 70px;
      height: 70px;
      margin: 0 auto 1.5rem;
      background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      color: #10b981;
      border: 4px solid #34d399;
    }

    #cleanupResultModal.error .result-icon {
      background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
      color: #ef4444;
      border-color: #f87171;
    }

    .result-message {
      font-size: 1.1rem;
      color: var(--gray-800);
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .result-details {
      font-size: 0.95rem;
      color: var(--gray-600);
      margin-bottom: 1.5rem;
    }

    .result-actions {
      display: flex;
      justify-content: center;
      margin-top: 1.5rem;
    }

    .btn-ok {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
      border: none;
      padding: 0.75rem 2.5rem;
      border-radius: 0.5rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    #cleanupResultModal.error .btn-ok {
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .btn-ok:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
    }

    #cleanupResultModal.error .btn-ok:hover {
      box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
    }

    .modal-search {
      flex: 1;
      min-width: 300px;
      position: relative;
    }

    .modal-search input {
      width: 100%;
      padding: 0.85rem 1rem 0.85rem 3rem;
      border: 2px solid var(--gray-300);
      border-radius: 0.75rem;
      font-size: 0.95rem;
      transition: all 0.3s;
      background: var(--white);
    }

    .modal-search input:focus {
      outline: none;
      border-color: #2E6B3D;
      box-shadow: 0 0 0 3px rgba(46, 107, 61, 0.1);
    }

    .modal-search i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-500);
      font-size: 0.9rem;
    }

    .modal-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.25rem;
      margin-bottom: 2rem;
    }

    .modal-stat-item {
      background: var(--white);
      border: 2px solid var(--gray-200);
      border-radius: 1rem;
      padding: 1.5rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      position: relative;
      overflow: hidden;
    }

    .modal-stat-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: var(--primary-green);
      transition: width 0.3s ease;
    }

    .modal-stat-item:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.15);
      border-color: var(--primary-green);
    }

    .modal-stat-item:hover::before {
      width: 100%;
      opacity: 0.1;
    }

    .modal-stat-icon {
      width: 56px;
      height: 56px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: var(--white);
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .modal-stat-icon.total {
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .modal-stat-icon.entry {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .modal-stat-icon.exit {
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .modal-stat-content {
      flex: 1;
      min-width: 0;
    }

    .modal-stat-value {
      font-size: 2rem;
      font-weight: 800;
      color: var(--gray-800);
      margin-bottom: 0.25rem;
      line-height: 1.2;
    }

    .modal-stat-label {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--gray-600);
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .modal-table-container {
      border-radius: 0.75rem;
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    /* Main Type Sections */
    .log-type-section {
      margin-bottom: 2rem;
      background: var(--white);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      border: 1px solid var(--gray-200);
    }

    .type-main-header {
      padding: 1.25rem 1.5rem;
      color: var(--gray-800);
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--gray-50);
      border-bottom: 2px solid var(--gray-200);
      position: relative;
    }

    .type-main-header.entry {
      border-bottom-color: #2E6B3D;
    }

    .type-main-header.exit {
      border-bottom-color: #dc2626;
    }

    .type-main-header h2 {
      font-size: 1.1rem;
      font-weight: 700;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--gray-800);
    }

    .type-main-header h2 i {
      font-size: 1.2rem;
      color: #2E6B3D;
    }

    .type-main-header.exit h2 i {
      color: #dc2626;
    }

    .type-main-header .count-badge {
      background: var(--gray-200);
      color: var(--gray-700);
      padding: 0.4rem 0.875rem;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      border: none;
    }

    /* Grade Level Groups */
    .logs-group {
      padding: 1.5rem 2rem;
      border-bottom: 1px solid var(--gray-100);
      background: var(--white);
    }

    .logs-group:last-child {
      border-bottom: none;
    }

    .group-header {
      background: var(--gray-50);
      padding: 0.875rem 1.25rem;
      border-left: 3px solid #2E6B3D;
      margin-bottom: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-radius: 8px;
      margin-left: 0;
      margin-right: 0;
      border-top: 1px solid var(--gray-200);
      border-right: 1px solid var(--gray-200);
      border-bottom: 1px solid var(--gray-200);
    }

    .group-header h3 {
      font-size: 1rem;
      font-weight: 700;
      margin: 0;
      color: var(--gray-800);
      display: flex;
      align-items: center;
      gap: 0.625rem;
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }

    .group-header h3 i {
      font-size: 1.1rem;
      color: #2E6B3D;
    }

    .group-badge {
      background: var(--gray-200);
      color: var(--gray-700);
      padding: 0.3rem 0.75rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      border: none;
    }

    /* Section Headers */
    .subgroup-header {
      background: var(--gray-50);
      padding: 0.75rem 1rem;
      margin: 0.75rem 0 0.75rem 0;
      font-weight: 600;
      color: var(--gray-700);
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-left: 2px solid #2E6B3D;
      border-radius: 6px;
      font-size: 0.95rem;
      transition: all 0.2s ease;
    }

    .subgroup-header:hover {
      background: var(--gray-100);
    }

    .subgroup-header i {
      color: #2E6B3D;
      margin-right: 0.5rem;
      font-size: 1rem;
    }

    .subgroup-header strong {
      font-weight: 600;
      letter-spacing: 0.1px;
      color: var(--gray-800);
    }

    .subgroup-header span:last-child {
      background: var(--gray-200);
      color: var(--gray-700);
      padding: 0.25rem 0.75rem;
      border-radius: 16px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .modal-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      background: var(--white);
      margin-bottom: 1.5rem;
      border: 1px solid var(--gray-200);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .modal-table th {
      background: var(--gray-50);
      padding: 0.875rem 1.25rem;
      text-align: left;
      font-weight: 600;
      color: var(--gray-700);
      border-bottom: 1px solid var(--gray-200);
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .modal-table th:first-child {
      border-top-left-radius: 8px;
    }

    .modal-table th:last-child {
      border-top-right-radius: 8px;
    }

    .modal-table td {
      padding: 1rem 1.25rem;
      border-bottom: 1px solid var(--gray-100);
      background: var(--white);
    }

    .modal-table tbody tr {
      transition: background 0.15s ease;
    }

    .modal-table tbody tr:hover {
      background: var(--gray-50) !important;
    }

    .modal-table tbody tr:last-child td {
      border-bottom: none;
    }

    .modal-table tbody tr:nth-child(odd) {
      background: var(--white);
    }

    .modal-table tbody tr:nth-child(even) {
      background: var(--gray-50);
    }

    .modal-footer {
      padding: 1.25rem 2rem;
      background: var(--white);
      border-top: 2px solid var(--gray-200);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
      box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
    }

    .modal-info {
      color: var(--gray-600);
      font-size: 0.9rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .modal-info i {
      color: var(--primary-green);
    }

    .modal-actions {
      display: flex;
      gap: 0.75rem;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 768px) {
      .container {
        max-width: 98%;
        padding: 1rem;
      }
      
      nav .nav-container {
        flex-wrap: nowrap;
        justify-content: center;
        gap: 0.25rem;
        overflow-x: visible;
      }
      
      nav a {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
      }
      
      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
      }
      
      .filters-grid {
        grid-template-columns: 1fr;
      }
      
      .filter-actions {
        justify-content: stretch;
      }
      
      .btn {
        flex: 1;
        justify-content: center;
      }
      
      .logs-table {
        font-size: 0.875rem;
      }
      
      .logs-table th,
      .logs-table td {
        padding: 0.75rem 0.5rem;
      }
      
      .student-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
      }
      
      .student-avatar {
        width: 2rem;
        height: 2rem;
      }
    }

    @media (max-width: 480px) {
      nav a {
        padding: 0.4rem 0.6rem;
        font-size: 0.75rem;
      }
      
      nav a i {
        display: none;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
      
      .main-card {
        padding: 1rem;
      }

      /* Modal responsive */
      .modal-container {
        max-width: 98vw;
        max-height: 95vh;
      }

      .modal-header h2 {
        font-size: 1.25rem;
      }

      .modal-body {
        padding: 1rem;
      }

      .modal-controls {
        flex-direction: column;
      }

      .modal-search {
        min-width: 100%;
      }

      .log-type-filters {
        width: 100%;
        justify-content: center;
      }

      .filter-btn {
        flex: 1;
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem !important;
      }

      .modal-stats {
        flex-direction: column;
        gap: 0.75rem;
      }

      .modal-table {
        font-size: 0.875rem;
      }

      .modal-table th,
      .modal-table td {
        padding: 0.75rem 0.5rem;
      }

      .modal-footer {
        flex-direction: column;
        align-items: stretch;
      }

      .modal-actions {
        width: 100%;
      }

      .modal-actions button {
        width: 100%;
      }
    }
  </style>
</head>

<body>
<header>
  <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo" class="logo">
  <div class="header-content">
    <h1><i class="fas fa-clipboard-list"></i> Student Logs</h1>
    
  </div>
</header>

<nav>
  <div class="nav-container">
    <a href="<?= site_url('Dashboard')?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="<?= site_url('StudentLogs')?>" class="active"><i class="fas fa-clipboard-list"></i> Student Logs</a>
    <a href="<?= site_url('StudentInfo')?>"><i class="fas fa-users"></i> Student Information</a>
    <a href="<?= site_url('ManageTeachers')?>"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a>
    <a href="<?= site_url('SMS')?>"><i class="fas fa-sms"></i> SMS Notifications</a>
    <a href="<?= site_url('DataVisualization')?>"><i class="fas fa-chart-pie"></i> Data Visualization</a>
    <a href="<?= site_url('Dashboard/logout')?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>

<div class="container">
  <!-- Statistics Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <h3><i class="fas fa-chart-line"></i> Total Logs</h3>
      <div class="value"><?= $total_logs ?? 0 ?></div>
      <small style="color: var(--gray-500);">Showing <?= count($logs ?? []) ?> of <?= $total_logs ?? 0 ?></small>
    </div>
    <div class="stat-card">
      <h3><i class="fas fa-sign-in-alt"></i> Entry Logs</h3>
      <div class="value" style="color: var(--accent-blue);"><?= $total_entry_logs ?? 0 ?></div>
    </div>
    <div class="stat-card">
      <h3><i class="fas fa-sign-out-alt"></i> Exit Logs</h3>
      <div class="value" style="color: var(--accent-red);"><?= $total_exit_logs ?? 0 ?></div>
    </div>
    <div class="stat-card">
      <h3><i class="fas fa-calendar-day"></i> Today's Date</h3>
      <div class="value" style="color: var(--accent-orange);"><?= date('M d, Y') ?></div>
    </div>
  </div>

  <!-- Main Logs Card -->
  <div class="main-card">
    <div class="card-header">
      <h2><i class="fas fa-list-alt"></i> Student Activity Logs</h2>
    </div>

    <!-- Filters Section -->
    <div class="filters-section">
      <form id="logsFilterForm" method="get" action="<?= site_url('StudentLogs') ?>">
        <div class="filters-grid">
          <div class="filter-group">
            <label for="filterName"><i class="fas fa-search"></i> Search by Name</label>
            <input type="text" name="name" id="filterName" placeholder="Enter student name..." value="<?= htmlentities($filters['name'] ?? '') ?>" />
          </div>
          
          <div class="filter-group">
            <label for="filterLogType"><i class="fas fa-filter"></i> Log Type</label>
            <select name="log_type" id="filterLogType">
              <option value="all" <?= isset($filters['log_type']) && $filters['log_type'] === 'all' ? 'selected' : '' ?>>All Logs</option>
              <option value="entry" <?= isset($filters['log_type']) && $filters['log_type'] === 'entry' ? 'selected' : '' ?>>Entry Only</option>
              <option value="exit" <?= isset($filters['log_type']) && $filters['log_type'] === 'exit' ? 'selected' : '' ?>>Exit Only</option>
            </select>
          </div>
          
          <div class="filter-group">
            <label for="filterGradeLevel"><i class="fas fa-graduation-cap"></i> Grade Level</label>
      <select name="grade_level" id="filterGradeLevel" onchange="updateGradeFilter()">
        <?php $gradeLevels = ['', 'Elementary', 'Junior High School', 'Senior High School']; ?>
        <?php foreach ($gradeLevels as $g): ?>
          <option value="<?= $g ?>" <?= isset($filters['grade_level']) && $filters['grade_level'] === $g ? 'selected' : '' ?>><?= $g ? $g : 'All Grade Levels' ?></option>
        <?php endforeach; ?>
      </select>
          </div>
          
          <div class="filter-group">
            <label for="filterGrade"><i class="fas fa-layer-group"></i> Grade</label>
      <select name="grade" id="filterGrade">
        <option value="">All Grades</option>
      </select>
          </div>
          
          <div class="filter-group">
            <label for="filterSection"><i class="fas fa-users"></i> Section</label>
      <select name="section" id="filterSection">
        <option value="">All Sections</option>
      </select>
          </div>
          
          <div class="filter-group">
            <label for="filterDate"><i class="fas fa-calendar"></i> Date</label>
      <input type="date" name="date" id="filterDate" value="<?= htmlentities($filters['date'] ?? '') ?>" />
          </div>
        </div>
        
        <div class="filter-actions">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Apply Filters
          </button>
          <button type="button" class="btn btn-warning" onclick="cleanupUnregisteredLogs()" title="Remove unregistered student logs from database">
            <i class="fas fa-broom"></i> Cleanup Logs
          </button>
          <button type="button" class="btn btn-secondary" onclick="printCurrentLogs()">
            <i class="fas fa-print"></i> Print
          </button>
        </div>
    </form>
    </div>

    <!-- Logs Table -->
    <div style="margin-bottom: 0.75rem; padding: 0.625rem 0.875rem; background: var(--secondary-green); border-radius: 0.5rem; border-left: 3px solid var(--primary-green);">
      <p style="margin: 0; color: var(--primary-green); font-weight: 500; font-size: 0.8125rem;">
        <i class="fas fa-info-circle"></i> Showing <?= count($logs ?? []) ?> logs (Page <?= $current_page ?? 1 ?> of <?= $total_pages ?? 1 ?>). Click "Load More" to see additional logs.
      </p>
    </div>
    
    <table class="logs-table">
      <thead>
        <tr>
          <th><i class="fas fa-tag"></i> Log Type</th>
          <th><i class="fas fa-user"></i> Student</th>
          <th><i class="fas fa-id-card"></i> Student ID</th>
          <th><i class="fas fa-graduation-cap"></i> Grade & Section</th>
          <th><i class="fas fa-clock"></i> Date & Time</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($logs)): ?>
          <?php foreach ($logs as $log): ?>
            <?php 
              $fullName = trim(($log->first_name ?? '') . ' ' . ($log->middle_name ?? '') . ' ' . ($log->last_name ?? ''));
              $gradeSection = trim(($log->grade ?? '-') . ' - ' . ($log->section ?? '-'));
              $formattedDt = $log->log_time ? date('M d, Y h:i A', strtotime($log->log_time)) : '-';
              $timeAgo = '-';
              if ($log->log_time) {
                $time = time() - strtotime($log->log_time);
                if ($time < 60) $timeAgo = 'Just now';
                elseif ($time < 3600) $timeAgo = floor($time/60) . ' min ago';
                elseif ($time < 86400) $timeAgo = floor($time/3600) . ' hrs ago';
                elseif ($time < 2592000) $timeAgo = floor($time/86400) . ' days ago';
                else $timeAgo = floor($time/2592000) . ' months ago';
              }
              $studentImage = isset($log->student_image) && $log->student_image ? 
                base_url('uploads/students/' . $log->student_image) : 
                'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPHN2ZyB4PSI4IiB5PSI4IiB3aWR0aD0iMjQiIGhla跁odD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSI+CjxwYXRoIGQ9Ik0yMCAyMVYxOUMyMCAxNy44OTU0IDE5LjEwNDYgMTcgMTggMTdIMThDMTYuODk1NCAxNyAxNiAxNy44OTU0IDE2IDE5VjIxIiBzdHJva2U9IiM5Y2EzYWYiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CjxjaXJjbGUgY3g9IjEyIiBjeT0iNyIgcj0iNCIgc3Ryb2tlPSIjOWNhM2FmIiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8L3N2Zz4KPC9zdmc+';
            ?>
            <tr>
              <td>
                <span class="log-type-badge log-type-<?= $log->log_type ?>">
                  <?php if ($log->log_type === 'entry'): ?>
                    <i class="fas fa-sign-in-alt"></i> Entry
                  <?php else: ?>
                    <i class="fas fa-sign-out-alt"></i> Exit
                  <?php endif; ?>
                </span>
              </td>
              <td>
                <div class="student-info">
                  <img src="<?= $studentImage ?>" alt="Student Photo" class="student-avatar" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
                  <div class="student-details">
                    <h4><?= htmlentities($fullName ?: 'Unknown Student') ?></h4>
                    <p><?= htmlentities($log->grade_level ?? 'Unknown Grade') ?></p>
                  </div>
                </div>
              </td>
              <td><?= htmlentities($log->student_ids ?? '-') ?></td>
              <td><?= htmlentities($gradeSection) ?></td>
              <td>
                <div class="time-info">
                  <div class="time-main"><?= htmlentities($formattedDt) ?></div>
                  <div class="time-sub"><?= htmlentities($timeAgo) ?></div>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="no-data">
              <i class="fas fa-search"></i>
              <h3>No logs found</h3>
              <p>No student logs found for the selected filters. Try adjusting your search criteria.</p>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
    
    <!-- Load More and Export Options -->
    <?php if (!empty($logs)): ?>
    <div style="margin-top: 1.5rem; text-align: center; padding: 1rem; background: var(--gray-50); border-radius: 0.5rem;">
      <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 1rem;">
        <?php if (isset($has_more) && $has_more): ?>
        <button onclick="loadMoreLogs()" id="loadMoreBtn" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
          <i class="fas fa-plus"></i> Load More Logs
        </button>
        <button onclick="viewAllLogs()" id="viewAllBtn" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; background: #059669;">
          <i class="fas fa-list"></i> View All Logs
        </button>
        <?php else: ?>
        <button onclick="location.reload()" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
          <i class="fas fa-redo"></i> Reset View
        </button>
        <?php endif; ?>
        <a href="<?= site_url('StudentLogs/export?' . http_build_query($filters ?? [])) ?>" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
          <i class="fas fa-download"></i> Export All Logs
        </a>
      </div>
      <p style="margin: 0; color: var(--gray-600); font-size: 0.875rem;">
        <i class="fas fa-info-circle"></i> <span id="logsCountText">Showing <?= count($logs) ?> of <?= $total_logs ?? 0 ?> total logs.</span> Use filters to narrow down results.
      </p>
    </div>
    <?php endif; ?>
  </div>
</div>
    <script>
      (function() {
        var form = document.getElementById('logsFilterForm');
        if (!form) return;
  
        var nameInput = document.getElementById('filterName');
        var gradeLevelSelect = document.getElementById('filterGradeLevel');
        var gradeSelect = document.getElementById('filterGrade');
        var dateInput = document.getElementById('filterDate');
        var sectionSelect = document.getElementById('filterSection');
        var logTypeSelect = document.getElementById('filterLogType');

        function submitForm() {
          form.requestSubmit ? form.requestSubmit() : form.submit();
        }

        // Debounce for name input
        var debounceTimer;
        if (nameInput) {
          nameInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(submitForm, 400);
          });
        }
  
        var gradesByLevel = {
          'Elementary': ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'],
          'Junior High School': ['Grade 7', 'Grade 8', 'Grade 9', 'Grade 10'],
          'Senior High School': ['Grade 11', 'Grade 12']
        };

        var sectionsByLevel = {
          'Elementary': ['Section A', 'Section B', 'Section C'],
          'Junior High School': ['Section D', 'Section E', 'Section F'],
          'Senior High School': ['Section G', 'Section H', 'Section I']
        };

        function populateSections(level, selected) {
          if (!sectionSelect) return;
          var prev = selected || '<?= isset($filters['section']) ? addslashes($filters['section']) : '' ?>';
          while (sectionSelect.firstChild) sectionSelect.removeChild(sectionSelect.firstChild);
          var all = document.createElement('option');
          all.value = '';
          all.textContent = 'All Sections';
          sectionSelect.appendChild(all);
          var list = sectionsByLevel[level] || [];
          list.forEach(function(s){
            var opt = document.createElement('option');
            opt.value = s;
            opt.textContent = s;
            if (prev && prev === s) opt.selected = true;
            sectionSelect.appendChild(opt);
          });
        }

        if (gradeLevelSelect) {
          gradeLevelSelect.addEventListener('change', function(){
            populateSections(gradeLevelSelect.value, '');
            submitForm();
          });
          // Initial population on page load
          populateSections(gradeLevelSelect.value || '', '');
        }
  
        if (gradeSelect) {
          gradeSelect.addEventListener('change', submitForm);
        }

        if (sectionSelect) {
          sectionSelect.addEventListener('change', submitForm);
        }
  
        if (dateInput) {
          dateInput.addEventListener('change', submitForm);
        }
  
        if (logTypeSelect) {
          logTypeSelect.addEventListener('change', submitForm);
        }
      })();

// Update Grade filter based on Grade Level selection
function updateGradeFilter() {
  const gradeLevelSelect = document.getElementById('filterGradeLevel');
  const gradeSelect = document.getElementById('filterGrade');
  
  if (!gradeLevelSelect || !gradeSelect) return;
  
  const level = gradeLevelSelect.value;
  const savedGrade = '<?= isset($filters['grade']) ? addslashes($filters['grade']) : '' ?>';
  
  // Clear current options
  gradeSelect.innerHTML = '<option value="">All Grades</option>';
  
  if (!level) return;
  
  const gradesByLevel = {
    'Elementary': ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'],
    'Junior High School': ['Grade 7', 'Grade 8', 'Grade 9', 'Grade 10'],
    'Senior High School': ['Grade 11', 'Grade 12']
  };
  
  const grades = gradesByLevel[level] || [];
  
  grades.forEach(function(grade) {
    const option = document.createElement('option');
    option.value = grade;
    option.textContent = grade;
    if (savedGrade && savedGrade === grade) {
      option.selected = true;
    }
    gradeSelect.appendChild(option);
  });
}

// Initialize grade filter on page load
document.addEventListener('DOMContentLoaded', function() {
  updateGradeFilter();
});

// Time ago helper function
function timeAgo(dateString) {
  const now = new Date();
  const date = new Date(dateString);
  const diffInSeconds = Math.floor((now - date) / 1000);
  
  if (diffInSeconds < 60) return 'Just now';
  if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' minutes ago';
  if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hours ago';
  if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + ' days ago';
  if (diffInSeconds < 31536000) return Math.floor(diffInSeconds / 2592000) + ' months ago';
  return Math.floor(diffInSeconds / 31536000) + ' years ago';
}

// Add time ago to all time elements
document.addEventListener('DOMContentLoaded', function() {
  const timeElements = document.querySelectorAll('.time-sub');
  timeElements.forEach(function(element) {
    const timeText = element.textContent;
    if (timeText && timeText !== '-') {
      // Convert the time text to time ago format
      const dateMatch = timeText.match(/(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})/);
      if (dateMatch) {
        element.textContent = timeAgo(dateMatch[1]);
      }
    }
  });
});

// Function to show more logs (redirect to export)
function showMoreLogs() {
  // Get current filter parameters
  const urlParams = new URLSearchParams(window.location.search);
  const exportUrl = '<?= site_url("StudentLogs/export") ?>?' + urlParams.toString();
  
  // Open export in new tab
  window.open(exportUrl, '_blank');
}

// Global variable to track current page
let currentPage = <?= $current_page ?? 1 ?>;

// Function to load more logs via AJAX
function loadMoreLogs() {
  const loadMoreBtn = document.querySelector('button[onclick="loadMoreLogs()"]');
  const originalText = loadMoreBtn.innerHTML;
  
  // Show loading state
  loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
  loadMoreBtn.disabled = true;
  
  // Get current filter parameters
  const urlParams = new URLSearchParams(window.location.search);
  urlParams.set('page', currentPage + 1);
  
  // Make AJAX request
  fetch('<?= base_url("index.php/StudentLogs/load_more") ?>?' + urlParams.toString())
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Append new logs to table
        const tbody = document.querySelector('.logs-table tbody');
        
        data.logs.forEach(log => {
          const row = document.createElement('tr');
          row.innerHTML = `
            <td>
              <span class="log-type-badge log-type-${log.log_type}">
                <i class="fas fa-sign-${log.log_type === 'entry' ? 'in' : 'out'}-alt"></i> ${log.log_type === 'entry' ? 'Entry' : 'Exit'}
              </span>
            </td>
            <td>
              <div class="student-info">
                <img src="${log.student_image}" alt="Student Photo" class="student-avatar" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
                <div class="student-details">
                  <h4>${log.full_name}</h4>
                  <p>${log.grade_level}</p>
  </div>
</div>
            </td>
            <td>${log.student_ids}</td>
            <td>${log.grade_section}</td>
            <td>
              <div class="time-info">
                <div class="time-main">${log.formatted_time}</div>
                <div class="time-sub">${log.time_ago}</div>
              </div>
            </td>
          `;
          tbody.appendChild(row);
        });
        
        // Update current page
        currentPage = data.current_page;
        
        // Update info banner
        const infoBanner = document.querySelector('.logs-table').previousElementSibling;
        infoBanner.querySelector('p').innerHTML = `<i class="fas fa-info-circle"></i> Showing ${document.querySelectorAll('.logs-table tbody tr').length} logs (Page ${currentPage} of ${data.total_pages}). Click "Load More" to see additional logs.`;
        
        // Update statistics
        const totalLogsCard = document.querySelector('.stat-card .value');
        const showingText = totalLogsCard.nextElementSibling;
        showingText.textContent = `Showing ${document.querySelectorAll('.logs-table tbody tr').length} of ${data.total_logs}`;
        
        // Hide Load More button if no more logs
        if (!data.has_more) {
          loadMoreBtn.style.display = 'none';
        }
        
        // Update bottom info
        const bottomInfo = document.querySelector('.main-card > div:last-child p');
        bottomInfo.innerHTML = `<i class="fas fa-info-circle"></i> Showing ${document.querySelectorAll('.logs-table tbody tr').length} of ${data.total_logs} total logs. Use filters to narrow down results.`;
      }
    })
    .catch(error => {
      console.error('Error loading more logs:', error);
      alert('Error loading more logs. Please try again.');
    })
    .finally(() => {
      // Reset button state
      loadMoreBtn.innerHTML = originalText;
      loadMoreBtn.disabled = false;
    });
}

// Function to view ALL logs at once
function viewAllLogs() {
  const viewAllBtn = document.getElementById('viewAllBtn');
  const loadMoreBtn = document.getElementById('loadMoreBtn');
  
  if (!viewAllBtn) return;
  
  // Show loading state
  viewAllBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading All...';
  viewAllBtn.disabled = true;
  if (loadMoreBtn) loadMoreBtn.disabled = true;
  
  // Function to recursively load all pages
  function loadNextPage() {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('page', currentPage + 1);
    
    fetch('<?= base_url("index.php/StudentLogs/load_more") ?>?' + urlParams.toString())
      .then(response => response.json())
      .then(data => {
        if (data.success && data.logs.length > 0) {
          // Append new logs to table
          const tbody = document.querySelector('.logs-table tbody');
          
          data.logs.forEach(log => {
            const row = document.createElement('tr');
            row.innerHTML = `
              <td>
                <span class="log-type-badge log-type-${log.log_type}">
                  <i class="fas fa-sign-${log.log_type === 'entry' ? 'in' : 'out'}-alt"></i> ${log.log_type === 'entry' ? 'Entry' : 'Exit'}
                </span>
              </td>
              <td>
                <div class="student-info">
                  <img src="${log.student_image}" alt="Student Photo" class="student-avatar" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
                  <div class="student-details">
                    <h4>${log.full_name}</h4>
                    <p>${log.grade_level}</p>
                  </div>
                </div>
              </td>
              <td>${log.student_ids}</td>
              <td>${log.grade_section}</td>
              <td>
                <div class="time-info">
                  <div class="time-main">${log.formatted_time}</div>
                  <div class="time-sub">${log.time_ago}</div>
                </div>
              </td>
            `;
            tbody.appendChild(row);
          });
          
          currentPage = data.current_page;
          
          // Update count
          const logsCountText = document.getElementById('logsCountText');
          if (logsCountText) {
            const currentCount = document.querySelectorAll('.logs-table tbody tr').length;
            logsCountText.innerHTML = `Showing ${currentCount} of ${data.total_logs} total logs.`;
            viewAllBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Loading... (${currentCount}/${data.total_logs})`;
          }
          
          // If there are more logs, continue loading
          if (data.has_more) {
            loadNextPage();
          } else {
            // All logs loaded!
            viewAllBtn.style.display = 'none';
            if (loadMoreBtn) loadMoreBtn.style.display = 'none';
            
            // Show success message
            const successMsg = document.createElement('div');
            successMsg.style.cssText = 'background: #d4edda; color: #155724; padding: 1rem; border-radius: 0.5rem; margin: 1rem 0; text-align: center; font-weight: 600;';
            successMsg.innerHTML = '<i class="fas fa-check-circle"></i> All logs loaded successfully! Showing ' + data.total_logs + ' total logs.';
            document.querySelector('.logs-table').parentElement.insertBefore(successMsg, document.querySelector('.logs-table'));
            
            // Auto-remove success message after 5 seconds
            setTimeout(() => successMsg.remove(), 5000);
          }
        }
      })
      .catch(error => {
        console.error('Error loading all logs:', error);
        alert('Error loading logs. Please try again.');
        viewAllBtn.innerHTML = '<i class="fas fa-list"></i> View All Logs';
        viewAllBtn.disabled = false;
        if (loadMoreBtn) loadMoreBtn.disabled = false;
      });
  }
  
  // Start loading
  loadNextPage();
}
</script>

<!-- Modal for View All Logs -->
<div class="modal-overlay" id="viewAllLogsModal" onclick="closeModalIfClickOutside(event)">
  <div class="modal-container" onclick="event.stopPropagation()">
    <div class="modal-header">
      <h2>
        <i class="fas fa-clipboard-list"></i>
        All Student Logs
      </h2>
      <button class="modal-close" onclick="closeViewAllModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>
    
    <div class="modal-body">
      <!-- Stats -->
      <div class="modal-stats">
        <div class="modal-stat-item">
          <div class="modal-stat-icon total">
            <i class="fas fa-clipboard-list"></i>
          </div>
          <div class="modal-stat-content">
            <div class="modal-stat-value" id="modalTotalLogs">0</div>
            <div class="modal-stat-label">Total Logs</div>
          </div>
        </div>
        <div class="modal-stat-item">
          <div class="modal-stat-icon entry">
            <i class="fas fa-sign-in-alt"></i>
          </div>
          <div class="modal-stat-content">
            <div class="modal-stat-value" id="modalEntryLogs">0</div>
            <div class="modal-stat-label">Entry Logs</div>
          </div>
        </div>
        <div class="modal-stat-item">
          <div class="modal-stat-icon exit">
            <i class="fas fa-sign-out-alt"></i>
          </div>
          <div class="modal-stat-content">
            <div class="modal-stat-value" id="modalExitLogs">0</div>
            <div class="modal-stat-label">Exit Logs</div>
          </div>
        </div>
      </div>

      <!-- Controls -->
      <div class="modal-controls">
        <div class="modal-search">
          <i class="fas fa-search"></i>
          <input type="text" id="modalSearchInput" placeholder="Search by name, ID, grade, section..." onkeyup="filterModalLogs()" oninput="filterModalLogs()" onpaste="setTimeout(filterModalLogs, 0)">
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center;">
          <div class="log-type-filters" style="display: flex; gap: 0.5rem;">
            <button class="filter-btn active" data-filter="all" onclick="filterByLogType('all')" style="padding: 0.5rem 1rem; border: 2px solid #1a9b7f; background: #1a9b7f; color: white; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.375rem;">
              <i class="fas fa-list"></i> All
            </button>
            <button class="filter-btn" data-filter="entry" onclick="filterByLogType('entry')" style="padding: 0.5rem 1rem; border: 2px solid #10b981; background: white; color: #10b981; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.375rem;">
              <i class="fas fa-sign-in-alt"></i> Entry
            </button>
            <button class="filter-btn" data-filter="exit" onclick="filterByLogType('exit')" style="padding: 0.5rem 1rem; border: 2px solid #ef4444; background: white; color: #ef4444; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.375rem;">
              <i class="fas fa-sign-out-alt"></i> Exit
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div id="modalLoading" style="text-align: center; padding: 3rem;">
        <i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: var(--primary-green);"></i>
        <p style="margin-top: 1rem; font-weight: 600; color: var(--gray-600);">Loading all logs...</p>
        <p id="modalLoadingProgress" style="margin-top: 0.5rem; color: var(--gray-500); font-size: 0.875rem;">Please wait...</p>
      </div>

      <!-- Table Container -->
      <div id="modalTableContainer" style="display: none;">
        <div id="groupedLogsContainer">
          <!-- Grouped logs will be inserted here -->
        </div>
      </div>
    </div>

    <div class="modal-footer">
      <div class="modal-info" id="modalFooterInfo">
        <i class="fas fa-info-circle"></i> Loading logs...
      </div>
      <div class="modal-actions">
        <button class="btn btn-secondary" onclick="closeViewAllModal()">
          <i class="fas fa-times"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// Global variable to store all modal logs
let allModalLogs = [];

// Function to open the View All Logs modal
function viewAllLogs() {
  const modal = document.getElementById('viewAllLogsModal');
  modal.classList.add('show');
  document.body.style.overflow = 'hidden'; // Prevent background scrolling
  
  // Reset and load data
  loadAllLogsForModal();
}

// Function to close the modal
function closeViewAllModal() {
  const modal = document.getElementById('viewAllLogsModal');
  modal.classList.remove('show');
  document.body.style.overflow = ''; // Re-enable scrolling
}

// Close modal when clicking outside
function closeModalIfClickOutside(event) {
  if (event.target.id === 'viewAllLogsModal') {
    closeViewAllModal();
  }
}

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeViewAllModal();
  }
});

// Function to load all logs for modal - OPTIMIZED for speed
function loadAllLogsForModal() {
  const modalLoading = document.getElementById('modalLoading');
  const modalTableContainer = document.getElementById('modalTableContainer');
  const modalLoadingProgress = document.getElementById('modalLoadingProgress');
  
  // Show loading, hide table
  modalLoading.style.display = 'block';
  modalTableContainer.style.display = 'none';
  
  allModalLogs = [];
  let currentPage = 1;
  let totalPages = 1;
  
  // Load multiple pages in parallel for faster loading
  function loadPagesInParallel(startPage, endPage) {
    const promises = [];
    
    for (let page = startPage; page <= endPage; page++) {
      const urlParams = new URLSearchParams(window.location.search);
      urlParams.set('page', page);
      
      promises.push(
        fetch('<?= base_url("index.php/StudentLogs/load_more") ?>?' + urlParams.toString())
          .then(response => response.json())
      );
    }
    
    return Promise.all(promises);
  }
  
  // First, get the first page to know total pages
  const urlParams = new URLSearchParams(window.location.search);
  urlParams.set('page', 1);
  
  fetch('<?= base_url("index.php/StudentLogs/load_more") ?>?' + urlParams.toString())
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        allModalLogs = data.logs;
        totalPages = data.total_pages;
        
        modalLoadingProgress.textContent = `Loaded ${allModalLogs.length} of ${data.total_logs} logs...`;
        
        if (totalPages > 1) {
          // Load remaining pages in batches of 5 for speed
          const batchSize = 5;
          let currentBatch = 2;
          
          function loadNextBatch() {
            const endPage = Math.min(currentBatch + batchSize - 1, totalPages);
            
            modalLoadingProgress.textContent = `Loading pages ${currentBatch} to ${endPage}... (${allModalLogs.length} of ${data.total_logs} logs)`;
            
            loadPagesInParallel(currentBatch, endPage)
              .then(results => {
                results.forEach(result => {
                  if (result.success && result.logs) {
                    allModalLogs = allModalLogs.concat(result.logs);
                  }
                });
                
                modalLoadingProgress.textContent = `Loaded ${allModalLogs.length} of ${data.total_logs} logs...`;
                
                if (endPage < totalPages) {
                  currentBatch = endPage + 1;
                  loadNextBatch();
                } else {
                  // All loaded!
                  displayModalLogs();
                  updateModalStats(data);
                }
              })
              .catch(error => {
                console.error('Error loading batch:', error);
                displayModalLogs();
                updateModalStats(data);
              });
          }
          
          loadNextBatch();
        } else {
          // Only 1 page, display immediately
          displayModalLogs();
          updateModalStats(data);
        }
      }
    })
    .catch(error => {
      console.error('Error loading logs:', error);
      modalLoadingProgress.textContent = 'Error loading logs. Please try again.';
      setTimeout(() => {
        displayModalLogs();
      }, 2000);
    });
}

// Function to display logs in modal table - GROUPED BY ENTRY/EXIT
function displayModalLogs() {
  const modalLoading = document.getElementById('modalLoading');
  const modalTableContainer = document.getElementById('modalTableContainer');
  const container = document.getElementById('groupedLogsContainer');
  
  // Hide loading, show table
  modalLoading.style.display = 'none';
  modalTableContainer.style.display = 'block';
  
  // Clear existing content
  container.innerHTML = '';
  
  if (allModalLogs.length === 0) {
    container.innerHTML = `
      <div style="text-align: center; padding: 3rem; color: var(--gray-600);">
        <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem;"></i>
        <h3>No logs found</h3>
      </div>
    `;
    return;
  }
  
  // Separate Entry and Exit logs first
  const entryLogs = allModalLogs.filter(log => log.log_type === 'entry');
  const exitLogs = allModalLogs.filter(log => log.log_type === 'exit');
  
  // Function to group logs by grade level, grade, and section
  function groupLogs(logs) {
    const grouped = {};
    
    logs.forEach(log => {
      const gradeLevel = log.grade_level || 'Unknown';
      const grade = log.grade_section ? log.grade_section.split(' - ')[0] : 'Unknown';
      const section = log.grade_section ? log.grade_section.split(' - ')[1] : 'Unknown';
      
      if (!grouped[gradeLevel]) grouped[gradeLevel] = {};
      if (!grouped[gradeLevel][grade]) grouped[gradeLevel][grade] = {};
      if (!grouped[gradeLevel][grade][section]) grouped[gradeLevel][grade][section] = [];
      
      grouped[gradeLevel][grade][section].push(log);
    });
    
    return grouped;
  }
  
  // Group both entry and exit logs
  const groupedEntry = groupLogs(entryLogs);
  const groupedExit = groupLogs(exitLogs);
  
  // Function to render a log type section (Entry or Exit)
  function renderLogTypeSection(logs, grouped, logType) {
    if (logs.length === 0) return '';
    
    const typeClass = logType === 'entry' ? 'entry' : 'exit';
    const typeIcon = logType === 'entry' ? 'sign-in-alt' : 'sign-out-alt';
    const typeLabel = logType === 'entry' ? '📥 ENTRY LOGS' : '📤 EXIT LOGS';
    
    const mainSection = document.createElement('div');
    mainSection.className = 'log-type-section';
    
    // Main type header
    mainSection.innerHTML = `
      <div class="type-main-header ${typeClass}">
        <h2>
          <i class="fas fa-${typeIcon}"></i>
          ${typeLabel}
        </h2>
        <span class="count-badge">
          ${logs.length} logs
        </span>
      </div>
    `;
    
    const gradeLevelOrder = ['Elementary', 'High School', 'Junior High School', 'Senior High School', 'Unknown'];
    const sortedGradeLevels = Object.keys(grouped).sort((a, b) => {
      const indexA = gradeLevelOrder.indexOf(a);
      const indexB = gradeLevelOrder.indexOf(b);
      // If not found in order array, put at end
      const orderA = indexA === -1 ? 999 : indexA;
      const orderB = indexB === -1 ? 999 : indexB;
      return orderA - orderB;
    });
    
    sortedGradeLevels.forEach(gradeLevel => {
      const gradeLevelDiv = document.createElement('div');
      gradeLevelDiv.className = 'logs-group';
      
      let totalLogsInLevel = 0;
      Object.values(grouped[gradeLevel]).forEach(grades => {
        Object.values(grades).forEach(sections => {
          totalLogsInLevel += sections.length;
        });
      });
      
      // Determine data-level attribute for color coding
      let levelAttr = '';
      if (gradeLevel.toLowerCase().includes('elementary')) {
        levelAttr = 'elementary';
      } else if (gradeLevel.toLowerCase().includes('senior')) {
        levelAttr = 'shs';
      } else if (gradeLevel.toLowerCase().includes('junior') || gradeLevel.toLowerCase().includes('high school')) {
        levelAttr = 'jhs';
      }
      
      gradeLevelDiv.innerHTML = `
        <div class="group-header" data-level="${levelAttr}">
          <h3>
            <i class="fas fa-graduation-cap"></i>
            ${gradeLevel}
          </h3>
          <span class="group-badge">${totalLogsInLevel} logs</span>
        </div>
      `;
      
      const sortedGrades = Object.keys(grouped[gradeLevel]).sort();
      
      sortedGrades.forEach(grade => {
        const sortedSections = Object.keys(grouped[gradeLevel][grade]).sort();
        
        sortedSections.forEach(section => {
          const sectionLogs = grouped[gradeLevel][grade][section];
          
          const sectionDiv = document.createElement('div');
          sectionDiv.innerHTML = `
            <div class="subgroup-header" data-grade="${grade}" data-section="${section}">
              <span>
                <i class="fas fa-users"></i>
                <strong>${grade} - ${section}</strong>
              </span>
              <span>
                ${sectionLogs.length} students
              </span>
            </div>
            <table class="modal-table">
              <thead>
                <tr>
                  <th style="width: 50%;">Student Name</th>
                  <th style="width: 20%;">Student ID</th>
                  <th style="width: 30%;">Date & Time</th>
                </tr>
              </thead>
              <tbody>
                ${sectionLogs.map(log => {
                  // Get grade and section values - handle both from loop variables and log data
                  const gradeValue = grade || (log.grade_section ? log.grade_section.split(' - ')[0] : '');
                  const sectionValue = section || (log.grade_section ? log.grade_section.split(' - ')[1] : '');
                  const gradeSection = log.grade_section || `${gradeValue} - ${sectionValue}`;
                  
                  // Extract just numbers and letters for flexible matching
                  const gradeNum = gradeValue.replace(/[^0-9]/g, '');
                  const sectionClean = sectionValue.replace(/[^a-zA-Z0-9]/g, '').toLowerCase();
                  
                  // Create comprehensive searchable string with ALL variations
                  const searchParts = [
                    log.full_name || '',
                    log.student_ids || '',
                    log.grade_level || '',
                    // Grade variations
                    gradeValue,
                    gradeValue.toLowerCase(),
                    `grade ${gradeValue}`.toLowerCase(),
                    `grade${gradeValue}`.toLowerCase().replace(/\s+/g, ''),
                    gradeNum,
                    `grade ${gradeNum}`,
                    `g${gradeNum}`,
                    // Section variations
                    sectionValue,
                    sectionValue.toLowerCase(),
                    `section ${sectionValue}`.toLowerCase(),
                    `section${sectionValue}`.toLowerCase().replace(/\s+/g, ''),
                    sectionClean,
                    `section ${sectionClean}`,
                    // Combined variations
                    gradeSection,
                    gradeSection.toLowerCase(),
                    gradeSection.toLowerCase().replace(/\s*-\s*/g, ' '),
                    gradeSection.toLowerCase().replace(/\s*-\s*/g, ''),
                    `${gradeValue} ${sectionValue}`.toLowerCase(),
                    `${gradeNum} ${sectionClean}`,
                    `${gradeNum}${sectionClean}`,
                  ].filter(Boolean);
                  
                  const searchData = searchParts.join(' ').toLowerCase();
                  
                  return `
                  <tr data-search="${searchData.replace(/"/g, '&quot;')}" data-log-type="${log.log_type}">
                    <td>
                      <div class="student-info">
                        <img src="${log.student_image}" alt="Photo" class="student-avatar" 
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
                        <div class="student-details">
                          <h4>${log.full_name}</h4>
                          <p style="font-size: 0.8rem; color: #666;">${log.grade_level}</p>
                        </div>
                      </div>
                    </td>
                    <td style="font-weight: 600; color: #374151;">${log.student_ids}</td>
                    <td>
                      <div style="line-height: 1.4;">
                        <div style="font-weight: 500; color: #1f2937;">${log.formatted_time}</div>
                        <div style="font-size: 0.8rem; color: #9ca3af;">${log.time_ago}</div>
                      </div>
                    </td>
                  </tr>
                `;
                }).join('')}
              </tbody>
            </table>
          `;
          
          gradeLevelDiv.appendChild(sectionDiv);
        });
      });
      
      mainSection.appendChild(gradeLevelDiv);
    });
    
    return mainSection;
  }
  
  // Render Entry Logs Section
  if (entryLogs.length > 0) {
    const entrySection = renderLogTypeSection(entryLogs, groupedEntry, 'entry');
    container.appendChild(entrySection);
  }
  
  // Render Exit Logs Section
  if (exitLogs.length > 0) {
    const exitSection = renderLogTypeSection(exitLogs, groupedExit, 'exit');
    container.appendChild(exitSection);
  }
  
  // Update footer info
  document.getElementById('modalFooterInfo').innerHTML = `
    <i class="fas fa-check-circle"></i> 
    Showing all ${allModalLogs.length} logs (${entryLogs.length} entries, ${exitLogs.length} exits)
  `;
}

// Function to update modal stats
function updateModalStats(data) {
  document.getElementById('modalTotalLogs').textContent = data.total_logs || allModalLogs.length;
  
  // Count entry and exit logs
  const entryCount = allModalLogs.filter(log => log.log_type === 'entry').length;
  const exitCount = allModalLogs.filter(log => log.log_type === 'exit').length;
  
  document.getElementById('modalEntryLogs').textContent = entryCount;
  document.getElementById('modalExitLogs').textContent = exitCount;
}

// Function to filter logs in modal - SIMPLIFIED and GUARANTEED to work
function filterModalLogs() {
  const searchInput = document.getElementById('modalSearchInput');
  if (!searchInput) return;
  
  const searchTerm = searchInput.value.toLowerCase().trim();
  const container = document.getElementById('groupedLogsContainer');
  if (!container) return;
  
  // Get all rows with search data attributes
  const allRows = container.querySelectorAll('tbody tr[data-search]');
  let visibleCount = 0;
  let entryCount = 0;
  let exitCount = 0;
  
  // Filter rows based on search term and log type filter
  allRows.forEach(row => {
    const searchData = row.getAttribute('data-search') || '';
    const logType = row.getAttribute('data-log-type') || '';
    
    // Also get text content from the row for additional search
    const rowText = row.textContent.toLowerCase();
    
    // Check search match - SIMPLE and DIRECT approach
    let matchesSearch = !searchTerm;
    if (searchTerm) {
      // Remove all special characters and normalize
      const cleanSearch = searchTerm.replace(/[^\w\s]/g, '').replace(/\s+/g, ' ').trim();
      const cleanData = searchData.replace(/[^\w\s]/g, '').replace(/\s+/g, ' ');
      const cleanRowText = rowText.replace(/[^\w\s]/g, '').replace(/\s+/g, ' ');
      
      // Try multiple simple matches
      matchesSearch = 
        searchData.includes(searchTerm) ||           // Direct match in data attribute
        cleanData.includes(cleanSearch) ||           // Clean match in data
        rowText.includes(searchTerm) ||              // Match in visible text
        cleanRowText.includes(cleanSearch) ||        // Clean match in text
        searchData.replace(/\s+/g, '').includes(searchTerm.replace(/\s+/g, '')) || // No-space match
        cleanData.replace(/\s+/g, '').includes(cleanSearch.replace(/\s+/g, ''));     // Clean no-space match
      
      // If still no match, try word-by-word
      if (!matchesSearch && cleanSearch.includes(' ')) {
        const words = cleanSearch.split(/\s+/).filter(w => w.length > 0);
        matchesSearch = words.every(word => {
          return cleanData.includes(word) || cleanRowText.includes(word);
        });
      }
      
      // Special handling for just numbers or letters (e.g., "1", "A")
      if (!matchesSearch) {
        const pureSearch = searchTerm.replace(/[^a-z0-9]/gi, '');
        if (pureSearch.length > 0) {
          matchesSearch = cleanData.includes(pureSearch) || cleanRowText.includes(pureSearch);
        }
      }
    }
    
    // Check if matches current log type filter
    let matchesType = true;
    if (currentLogTypeFilter === 'entry' && logType !== 'entry') {
      matchesType = false;
    } else if (currentLogTypeFilter === 'exit' && logType !== 'exit') {
      matchesType = false;
    }
    
    if (matchesSearch && matchesType) {
      row.style.display = '';
      visibleCount++;
      if (logType === 'entry') entryCount++;
      if (logType === 'exit') exitCount++;
    } else {
      row.style.display = 'none';
    }
  });
  
  // Also check subgroup headers for grade/section matching
  if (searchTerm) {
    const subgroupHeaders = container.querySelectorAll('.subgroup-header');
    subgroupHeaders.forEach(header => {
      const headerText = header.textContent.toLowerCase();
      const headerGrade = (header.getAttribute('data-grade') || '').toLowerCase();
      const headerSection = (header.getAttribute('data-section') || '').toLowerCase();
      const cleanSearch = searchTerm.replace(/[^\w\s]/g, '').replace(/\s+/g, ' ').trim();
      
      const headerMatches = 
        headerText.includes(searchTerm) ||
        headerGrade.includes(cleanSearch) ||
        headerSection.includes(cleanSearch) ||
        headerText.replace(/\s+/g, '').includes(searchTerm.replace(/\s+/g, ''));
      
      // If header matches, show all rows in that section
      if (headerMatches) {
        const table = header.nextElementSibling;
        if (table && table.classList.contains('modal-table')) {
          const rows = table.querySelectorAll('tbody tr[data-search]');
          rows.forEach(row => {
            const logType = row.getAttribute('data-log-type') || '';
            let matchesType = true;
            if (currentLogTypeFilter === 'entry' && logType !== 'entry') {
              matchesType = false;
            } else if (currentLogTypeFilter === 'exit' && logType !== 'exit') {
              matchesType = false;
            }
            if (matchesType) {
              row.style.display = '';
              visibleCount++;
              if (logType === 'entry') entryCount++;
              if (logType === 'exit') exitCount++;
            }
          });
        }
      }
    });
  }
  
  // Hide/show sections, groups, and tables based on visible rows
  const logTypeSections = container.querySelectorAll('.log-type-section');
  logTypeSections.forEach(section => {
    const sectionRows = section.querySelectorAll('tbody tr[data-search]');
    const hasVisibleRows = Array.from(sectionRows).some(row => row.style.display !== 'none');
    section.style.display = hasVisibleRows ? '' : 'none';
    
    if (hasVisibleRows) {
      // Check groups within this section
      const groups = section.querySelectorAll('.logs-group');
      groups.forEach(group => {
        const groupRows = group.querySelectorAll('tbody tr[data-search]');
        const groupHasVisibleRows = Array.from(groupRows).some(row => row.style.display !== 'none');
        group.style.display = groupHasVisibleRows ? '' : 'none';
        
        if (groupHasVisibleRows) {
          // Check sections within this group - find all tables and their headers
          const tables = group.querySelectorAll('table.modal-table');
          
          tables.forEach(table => {
            const header = table.previousElementSibling;
            if (header && header.classList.contains('subgroup-header')) {
              const tableRows = table.querySelectorAll('tbody tr[data-search]');
              const tableHasVisibleRows = Array.from(tableRows).some(row => row.style.display !== 'none');
              
              // Hide/show header and table
              header.style.display = tableHasVisibleRows ? '' : 'none';
              table.style.display = tableHasVisibleRows ? '' : 'none';
            }
          });
        }
      });
    }
  });
  
  // Update footer with accurate counts
  const totalLogs = allModalLogs.length;
  const totalEntryLogs = allModalLogs.filter(log => log.log_type === 'entry').length;
  const totalExitLogs = allModalLogs.filter(log => log.log_type === 'exit').length;
  
  if (searchTerm) {
    if (currentLogTypeFilter === 'all') {
      document.getElementById('modalFooterInfo').innerHTML = `
        <i class="fas fa-filter"></i> 
        Showing ${visibleCount} of ${totalLogs} logs (${entryCount} entries, ${exitCount} exits)
      `;
    } else if (currentLogTypeFilter === 'entry') {
      document.getElementById('modalFooterInfo').innerHTML = `
        <i class="fas fa-filter"></i> 
        Showing ${entryCount} of ${totalEntryLogs} entry logs
      `;
    } else if (currentLogTypeFilter === 'exit') {
      document.getElementById('modalFooterInfo').innerHTML = `
        <i class="fas fa-filter"></i> 
        Showing ${exitCount} of ${totalExitLogs} exit logs
      `;
    }
  } else {
    // No search term, respect log type filter only
    if (currentLogTypeFilter === 'all') {
      document.getElementById('modalFooterInfo').innerHTML = `
        <i class="fas fa-check-circle"></i> 
        Showing all ${totalLogs} logs (${totalEntryLogs} entries, ${totalExitLogs} exits)
      `;
    } else if (currentLogTypeFilter === 'entry') {
      document.getElementById('modalFooterInfo').innerHTML = `
        <i class="fas fa-sign-in-alt"></i> 
        Showing ${totalEntryLogs} entry logs
      `;
    } else if (currentLogTypeFilter === 'exit') {
      document.getElementById('modalFooterInfo').innerHTML = `
        <i class="fas fa-sign-out-alt"></i> 
        Showing ${totalExitLogs} exit logs
      `;
    }
  }
}

// Filter logs by type (Entry/Exit/All) - improved to work with search
let currentLogTypeFilter = 'all';

function filterByLogType(type) {
  currentLogTypeFilter = type;
  
  // Update button styles
  const buttons = document.querySelectorAll('.filter-btn');
  buttons.forEach(btn => {
    const filter = btn.getAttribute('data-filter');
    if (filter === type) {
      btn.classList.add('active');
      if (filter === 'all') {
        btn.style.background = '#2E6B3D';
        btn.style.color = 'white';
        btn.style.borderColor = '#2E6B3D';
      } else if (filter === 'entry') {
        btn.style.background = '#2E6B3D';
        btn.style.color = 'white';
        btn.style.borderColor = '#2E6B3D';
      } else if (filter === 'exit') {
        btn.style.background = '#dc2626';
        btn.style.color = 'white';
        btn.style.borderColor = '#dc2626';
      }
    } else {
      btn.classList.remove('active');
      const btnFilter = btn.getAttribute('data-filter');
      btn.style.background = 'white';
      if (btnFilter === 'all') {
        btn.style.color = '#2E6B3D';
        btn.style.borderColor = '#2E6B3D';
      } else if (btnFilter === 'entry') {
        btn.style.color = '#2E6B3D';
        btn.style.borderColor = '#2E6B3D';
      } else if (btnFilter === 'exit') {
        btn.style.color = '#dc2626';
        btn.style.borderColor = '#dc2626';
      }
    }
  });
  
  // Re-apply search filter to respect log type filter
  filterModalLogs();
}

// Enhanced print functionality with proper formatting
function printModal() {
  // Create a new window for printing
  const printWindow = window.open('', '_blank');
  
  // Get the modal content
  const modalContent = document.getElementById('groupedLogsContainer').innerHTML;
  const modalStats = document.getElementById('modalTotalLogs').textContent;
  const entryLogs = document.getElementById('modalEntryLogs').textContent;
  const exitLogs = document.getElementById('modalExitLogs').textContent;
  
  // Get current date and time
  const now = new Date();
  const printDate = now.toLocaleString('en-US', { 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
  
  // Build the print HTML with all styles
  const printHTML = `
    <!DOCTYPE html>
    <html>
    <head>
      <title>Student Logs Report - Holy Family Academy</title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
      <style>
        @page {
          margin: 1.5cm 1cm;
          size: A4 portrait;
        }
        
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
        }
        
        body {
          font-family: 'Arial', sans-serif;
          font-size: 9pt;
          line-height: 1.3;
          color: #333;
          print-color-adjust: exact;
          -webkit-print-color-adjust: exact;
        }
        
      .print-header {
        text-align: center;
        padding: 15px;
        background: linear-gradient(135deg, #2E6B3D 0%, #1a4d2e 100%);
        color: white;
        margin-bottom: 20px;
        border-radius: 6px;
      }
      
      .print-logo {
        width: 90px;
        height: 90px;
        margin: 0 auto 10px;
        background: white;
        padding: 6px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(255,255,255,0.3);
        display: block;
      }
      
      .print-header h1 {
        font-size: 18pt;
        color: white;
        margin-bottom: 4px;
        font-weight: bold;
      }
      
      .print-header h2 {
        font-size: 12pt;
        color: rgba(255,255,255,0.95);
        margin-bottom: 4px;
        font-weight: 600;
      }
      
      .print-header p {
        font-size: 9pt;
        color: rgba(255,255,255,0.85);
      }
        
      .print-stats {
        display: flex;
        justify-content: space-around;
        margin: 0 0 18px 0;
        padding: 12px 15px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        page-break-inside: avoid;
      }
      
      .print-stat-item {
        text-align: center;
        flex: 1;
      }
      
      .print-stat-item:not(:last-child) {
        border-right: 1px solid #e5e7eb;
      }
      
      .print-stat-value {
        font-size: 16pt;
        font-weight: bold;
        color: #2E6B3D;
        display: block;
        margin-bottom: 3px;
      }
      
      .print-stat-label {
        font-size: 7.5pt;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-weight: 600;
      }
        
      .log-type-section {
        margin-bottom: 18px;
        page-break-inside: avoid;
      }
      
      .type-main-header {
        padding: 10px 14px;
        color: white;
        margin-bottom: 12px;
        border-radius: 5px;
        page-break-after: avoid;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      
      .type-main-header.entry {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      }
      
      .type-main-header.exit {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
      }
      
      .type-main-header h2 {
        font-size: 11pt;
        margin: 0;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      
      .type-main-header .count-badge {
        background: rgba(255,255,255,0.25);
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 9pt;
        font-weight: 700;
        border: 1px solid rgba(255,255,255,0.3);
      }
        
      .logs-group {
        page-break-inside: avoid;
        margin-bottom: 15px;
        padding-left: 8px;
      }
      
      .group-header {
        background: linear-gradient(135deg, #1a9b7f 0%, #16856b 100%);
        color: white;
        padding: 8px 12px;
        margin: 10px 0 8px 0;
        border-left: 3px solid #20b894;
        border-radius: 4px;
        page-break-after: avoid;
      }
        
        /* Elementary - Lighter teal */
        .group-header[data-level="elementary"] {
          background: linear-gradient(135deg, #20b894 0%, #1a9b7f 100%);
          border-left-color: #2dd4bf;
        }
        
        /* JHS - Medium teal */
        .group-header[data-level="jhs"] {
          background: linear-gradient(135deg, #16856b 0%, #137a5f 100%);
          border-left-color: #1a9b7f;
        }
        
        /* SHS - Darker teal */
        .group-header[data-level="shs"] {
          background: linear-gradient(135deg, #137a5f 0%, #106952 100%);
          border-left-color: #16856b;
        }
        
      .group-header h3 {
        font-size: 9.5pt;
        margin: 0;
        color: white;
        font-weight: 700;
        text-transform: uppercase;
      }
      
      .group-badge {
        background: rgba(255,255,255,0.25);
        color: white;
        padding: 2px 9px;
        border-radius: 10px;
        font-size: 7.5pt;
        font-weight: 700;
        border: 1px solid rgba(255,255,255,0.3);
      }
      
      .subgroup-header {
        background: linear-gradient(to right, #d4f4ea 0%, #e8faf4 100%);
        padding: 6px 10px;
        margin: 8px 0 5px 0;
        border: 1px solid #20b894;
        border-left: 3px solid #1a9b7f;
        border-radius: 3px;
        font-weight: 700;
        font-size: 8.5pt;
        color: #0d5e4a;
        page-break-after: avoid;
      }
        
        /* Elementary sections */
        .logs-group:has([data-level="elementary"]) .subgroup-header {
          background: linear-gradient(to right, #ccfbf1 0%, #e0f7f4 100%);
          border-color: #2dd4bf;
          border-left-color: #20b894;
          color: #0f766e;
        }
        
        /* JHS sections */
        .logs-group:has([data-level="jhs"]) .subgroup-header {
          background: linear-gradient(to right, #c2e9e0 0%, #d8f0ea 100%);
          border-color: #1a9b7f;
          border-left-color: #16856b;
          color: #0a5545;
        }
        
        /* SHS sections */
        .logs-group:has([data-level="shs"]) .subgroup-header {
          background: linear-gradient(to right, #b8ddd4 0%, #cee8e0 100%);
          border-color: #16856b;
          border-left-color: #137a5f;
          color: #084638;
        }
        
        .subgroup-header i {
          margin-right: 6px;
        }
        
        .subgroup-header strong {
          font-weight: 800;
        }
        
      table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
        page-break-inside: auto;
        border: 1px solid #20b894;
        border-radius: 4px;
        overflow: hidden;
      }
        
      /* Elementary tables */
      .logs-group:has([data-level="elementary"]) table {
        border-color: #2dd4bf;
      }
      
      /* JHS tables */
      .logs-group:has([data-level="jhs"]) table {
        border-color: #1a9b7f;
      }
      
      /* SHS tables */
      .logs-group:has([data-level="shs"]) table {
        border-color: #16856b;
      }
      
      thead {
        display: table-header-group;
      }
      
      tbody {
        display: table-row-group;
      }
      
      tr {
        page-break-inside: avoid;
        page-break-after: auto;
      }
        
      th {
        background: linear-gradient(to bottom, #1a9b7f 0%, #16856b 100%);
        padding: 8px 10px;
        text-align: left;
        font-size: 8pt;
        font-weight: 700;
        color: white;
        border-bottom: 2px solid #20b894;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      
      /* Elementary table headers */
      .logs-group:has([data-level="elementary"]) th {
        background: linear-gradient(to bottom, #20b894 0%, #1a9b7f 100%);
        border-bottom-color: #2dd4bf;
      }
      
      /* JHS table headers */
      .logs-group:has([data-level="jhs"]) th {
        background: linear-gradient(to bottom, #16856b 0%, #137a5f 100%);
        border-bottom-color: #1a9b7f;
      }
      
      /* SHS table headers */
      .logs-group:has([data-level="shs"]) th {
        background: linear-gradient(to bottom, #137a5f 0%, #106952 100%);
        border-bottom-color: #16856b;
      }
        
      td {
        padding: 8px 10px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 8.5pt;
        color: #374151;
      }
      
      tbody tr:nth-child(odd) {
        background: white;
      }
      
      tbody tr:nth-child(even) {
        background: #fafafa;
      }
      
      .student-info {
        display: flex;
        align-items: center;
        gap: 8px;
      }
      
      .student-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #ddd;
      }
      
      .student-details h4 {
        font-size: 9pt;
        margin: 0;
        color: #333;
        font-weight: 600;
      }
      
      .student-details p {
        font-size: 7.5pt;
        margin: 0;
        color: #666;
      }
        
        /* Badges */
        .log-type-badge {
          display: inline-block;
          padding: 3px 10px;
          border-radius: 12px;
          font-size: 8pt;
          font-weight: bold;
          text-transform: uppercase;
        }
        
        .log-type-entry {
          background: #d4edda;
          color: #155724;
        }
        
        .log-type-exit {
          background: #f8d7da;
          color: #721c24;
        }
        
      .time-info .time-main {
        font-size: 8.5pt;
        color: #333;
        font-weight: 500;
      }
      
      .time-info .time-sub {
        font-size: 7pt;
        color: #999;
        margin-top: 2px;
      }
        
      .print-footer {
        margin-top: 20px;
        padding: 12px 15px;
        background: #f9fafb;
        border-top: 2px solid #e5e7eb;
        text-align: center;
        font-size: 7.5pt;
        color: #6b7280;
        border-radius: 6px;
      }
      
      .print-footer strong {
        color: #374151;
      }
      
      .print-footer p {
        margin: 3px 0;
      }
      
      .logs-group {
        page-break-inside: avoid;
      }
      
      @media print {
        body {
          print-color-adjust: exact;
          -webkit-print-color-adjust: exact;
        }
      }
      </style>
    </head>
    <body>
      <!-- Print Header -->
      <div class="print-header">
        <img src="<?= base_url('assets/images/MOLY.png') ?>" alt="School Logo" class="print-logo">
        <h1>Holy Family Academy</h1>
        <h2>Student Logs Report</h2>
        <p>Comprehensive Entry and Exit Tracking System</p>
      </div>
      
      <!-- Statistics Summary -->
      <div class="print-stats">
        <div class="print-stat-item">
          <span class="print-stat-value">${modalStats}</span>
          <span class="print-stat-label">Total Logs</span>
        </div>
        <div class="print-stat-item">
          <span class="print-stat-value">${entryLogs}</span>
          <span class="print-stat-label">Entry Logs</span>
        </div>
        <div class="print-stat-item">
          <span class="print-stat-value">${exitLogs}</span>
          <span class="print-stat-label">Exit Logs</span>
        </div>
      </div>
      
      <!-- Content -->
      <div class="print-content">
        ${modalContent}
      </div>
      
      <!-- Footer -->
      <div class="print-footer">
        <p><strong>Generated on:</strong> ${printDate}</p>
        <p><strong>Holy Family Academy</strong> | RFID Entrance Monitoring System with SMS Notification and Data Visualization Using a Time Log Validation Algorithm</p>
        <p style="font-size: 7pt; color: #999; margin-top: 5px;">
          This is a computer-generated report. All information is based on RFID scan data.
        </p>
      </div>
    </body>
    </html>
  `;
  
  // Write to print window
  printWindow.document.write(printHTML);
  printWindow.document.close();
  
  // Wait for content to load, then auto-print and close
  printWindow.onload = function() {
    setTimeout(() => {
      printWindow.focus();
      printWindow.print();
      printWindow.close();
    }, 500);
  };
}

// Keep the old print styles for backup
const printStyles = `
  @media print {
    body * {
      visibility: hidden;
    }
    .modal-overlay, .modal-overlay * {
      visibility: visible;
    }
    .modal-overlay {
      position: fixed;
      left: 0;
      top: 0;
      background: white !important;
      backdrop-filter: none !important;
    }
    .modal-container {
      box-shadow: none !important;
      max-height: none !important;
      height: auto !important;
    }
    .modal-close, .modal-controls, .modal-footer {
      display: none !important;
    }
    .modal-body {
      overflow: visible !important;
    }
    .modal-table th {
      position: static !important;
    }
  }
`;
const styleSheet = document.createElement("style");
styleSheet.textContent = printStyles;
document.head.appendChild(styleSheet);

// Show modern "no logs found" alert
function showNoLogsAlert() {
  // Create overlay
  const overlay = document.createElement('div');
  overlay.style.cssText = `
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
  `;
  
  // Create alert box
  const alertBox = document.createElement('div');
  alertBox.style.cssText = `
    background: white;
    border-radius: 1rem;
    padding: 2rem;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease;
    text-align: center;
  `;
  
  alertBox.innerHTML = `
    <div style="
      width: 80px;
      height: 80px;
      margin: 0 auto 1.5rem;
      background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    ">
      <i class="fas fa-exclamation-circle" style="
        font-size: 2.5rem;
        color: #ef4444;
      "></i>
    </div>
    <h3 style="
      font-size: 1.5rem;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 0.75rem;
    ">No Logs Found</h3>
    <p style="
      font-size: 1rem;
      color: #6b7280;
      margin-bottom: 1.5rem;
      line-height: 1.6;
    ">No student logs found with the current filters. Please try adjusting your search criteria.</p>
    <button id="closeNoLogsAlert" style="
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
      border: none;
      padding: 0.75rem 2rem;
      border-radius: 0.75rem;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(16, 185, 129, 0.4)'" 
       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.3)'">
      <i class="fas fa-check"></i> Got It
    </button>
  `;
  
  overlay.appendChild(alertBox);
  document.body.appendChild(overlay);
  
  // Close on button click
  document.getElementById('closeNoLogsAlert').addEventListener('click', () => {
    overlay.style.animation = 'fadeOut 0.3s ease';
    setTimeout(() => overlay.remove(), 300);
  });
  
  // Close on overlay click
  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) {
      overlay.style.animation = 'fadeOut 0.3s ease';
      setTimeout(() => overlay.remove(), 300);
    }
  });
  
  // Add animations
  const style = document.createElement('style');
  style.textContent = `
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes fadeOut {
      from { opacity: 1; }
      to { opacity: 0; }
    }
    @keyframes slideUp {
      from { 
        opacity: 0;
        transform: translateY(30px) scale(0.95);
      }
      to { 
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
  `;
  document.head.appendChild(style);
}

// Print current filtered logs - FETCH ALL LOGS
async function printCurrentLogs() {
  // Show loading indicator
  const printBtn = event.target.closest('button');
  const originalHTML = printBtn.innerHTML;
  printBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
  printBtn.disabled = true;
  
  // Get current filters
  const filterName = document.getElementById('filterName')?.value || '';
  const filterLogTypeVal = document.getElementById('filterLogType')?.value || 'all';
  const filterLogType = document.getElementById('filterLogType')?.selectedOptions[0]?.text || 'All Logs';
  const filterGradeLevel = document.getElementById('filterGradeLevel')?.value || '';
  const filterGradeLevelText = document.getElementById('filterGradeLevel')?.selectedOptions[0]?.text || 'All Grade Levels';
  const filterGrade = document.getElementById('filterGrade')?.value || '';
  const filterGradeText = document.getElementById('filterGrade')?.selectedOptions[0]?.text || 'All Grades';
  const filterSection = document.getElementById('filterSection')?.value || '';
  const filterSectionText = document.getElementById('filterSection')?.selectedOptions[0]?.text || 'All Sections';
  const filterDate = document.getElementById('filterDate')?.value || '';
  
  try {
    // Fetch ALL logs with current filters using parallel batch fetching
    const allLogs = [];
    let currentPage = 1;
    const batchSize = 5; // Fetch 5 pages at a time for speed
    let hasMoreLogs = true;
    
    while (hasMoreLogs) {
      // Create batch of promises for parallel fetching
      const batchPromises = [];
      for (let i = 0; i < batchSize; i++) {
        const pageToFetch = currentPage + i;
        const params = new URLSearchParams({
          name: filterName,
          grade_level: filterGradeLevel,
          grade: filterGrade,
          section: filterSection,
          date: filterDate,
          log_type: filterLogTypeVal,
          page: pageToFetch
        });
        
        batchPromises.push(
          fetch(`<?= site_url('StudentLogs/load_more') ?>?${params.toString()}`)
            .then(res => res.json())
            .catch(err => {
              console.error('Fetch error:', err);
              return { logs: [] };
            })
        );
      }
      
      // Wait for all batch requests to complete
      const batchResults = await Promise.all(batchPromises);
      
      // Process results
      let foundEmptyPage = false;
      for (const data of batchResults) {
        if (data.logs && data.logs.length > 0) {
          allLogs.push(...data.logs);
        } else {
          foundEmptyPage = true;
          break;
        }
        
        // If we got fewer logs than expected, it's the last page
        if (data.logs.length < 10) {
          foundEmptyPage = true;
          break;
        }
      }
      
      // Update progress
      printBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Loading ${allLogs.length} logs...`;
      
      if (foundEmptyPage) {
        hasMoreLogs = false;
      } else {
        currentPage += batchSize;
      }
      
      // Safety limit
      if (currentPage > 200) {
        hasMoreLogs = false;
      }
    }
    
    // Count entry and exit logs
    let entryCount = 0;
    let exitCount = 0;
    allLogs.forEach(log => {
      if (log.log_type === 'entry') entryCount++;
      else exitCount++;
    });
    
    const totalLogs = allLogs.length;
    
    // Check if there are any logs
    if (totalLogs === 0) {
      // Show modern alert instead of basic alert
      showNoLogsAlert();
      printBtn.innerHTML = originalHTML;
      printBtn.disabled = false;
      return;
    }
    
    // Get current date and time
    const now = new Date();
    const printDate = now.toLocaleString('en-US', { 
      year: 'numeric', 
      month: 'long', 
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
    
    // Update button to show we're preparing print
    printBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Preparing ${totalLogs} logs for print...`;
    
    // Build table rows from ALL logs
    let tableRows = '';
    allLogs.forEach((log, index) => {
      const logTypeClass = log.log_type === 'entry' ? 'entry' : 'exit';
      const logTypeText = log.log_type === 'entry' ? 'Entry' : 'Exit';
      
      tableRows += `
        <tr>
          <td style="text-align: center; padding: 6px 8px;">${index + 1}</td>
          <td style="padding: 6px 8px;">
            <div style="display: flex; align-items: center; gap: 8px;">
              <img src="${log.student_image || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'}" alt="" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1.5px solid #10b981;" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
              <div>
                <div style="font-weight: 600; color: #1f2937; font-size: 8.5pt;">${log.full_name || 'Unknown'}</div>
                <div style="font-size: 7pt; color: #6b7280;">${log.grade_level || '-'}</div>
              </div>
            </div>
          </td>
          <td style="padding: 6px 8px; text-align: center; font-size: 8pt;">${log.student_ids || '-'}</td>
          <td style="padding: 6px 8px; text-align: center; font-size: 8pt;">${log.grade_section || '-'}</td>
          <td style="padding: 6px 8px; text-align: center;">
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 7.5pt; font-weight: 600; color: white; background: ${logTypeClass === 'entry' ? '#10b981' : '#ef4444'};">
              ${logTypeText}
            </span>
          </td>
          <td style="padding: 6px 8px; font-size: 8pt; text-align: center;">${log.formatted_time || '-'}</td>
        </tr>
      `;
    });
  
  // Build print HTML
  const printHTML = `
    <!DOCTYPE html>
    <html>
    <head>
      <title>Student Activity Logs</title>
      <style>
        @page {
          margin: 0.5cm;
          size: A4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
          padding: 15px; 
          background: white;
          print-color-adjust: exact;
          -webkit-print-color-adjust: exact;
        }
        .print-header {
          text-align: center;
          margin-bottom: 15px;
          border-bottom: 3px solid #10b981;
          padding-bottom: 12px;
        }
        .school-logo {
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 15px;
          margin-bottom: 8px;
        }
        .school-logo img {
          width: 80px;
          height: 80px;
          object-fit: cover;
          border-radius: 50%;
          background: white;
          padding: 4px;
          border: 2px solid #e5e7eb;
        }
        .school-info h1 {
          font-size: 16pt;
          color: #1f2937;
          margin-bottom: 3px;
          font-weight: 700;
        }
        .school-info p {
          font-size: 8.5pt;
          color: #6b7280;
          margin: 2px 0;
        }
        .report-title {
          background: linear-gradient(135deg, #10b981 0%, #059669 100%);
          color: white;
          padding: 8px 12px;
          border-radius: 6px;
          margin: 12px 0 15px 0;
          text-align: center;
        }
        .report-title h2 {
          font-size: 12pt;
          font-weight: 700;
          margin-bottom: 3px;
        }
        .report-title p {
          font-size: 8pt;
          opacity: 0.95;
        }
        .filters-info {
          background: #f3f4f6;
          padding: 10px 12px;
          border-radius: 6px;
          margin-bottom: 12px;
          border-left: 4px solid #10b981;
        }
        .filters-info h3 {
          font-size: 9pt;
          color: #374151;
          margin-bottom: 6px;
          font-weight: 700;
        }
        .filters-grid {
          display: grid;
          grid-template-columns: repeat(3, 1fr);
          gap: 6px;
          font-size: 7.5pt;
          color: #4b5563;
        }
        .filter-item {
          display: flex;
          gap: 4px;
        }
        .filter-item strong {
          color: #1f2937;
          font-weight: 600;
        }
        .stats-summary {
          display: grid;
          grid-template-columns: repeat(3, 1fr);
          gap: 10px;
          margin-bottom: 15px;
        }
        .stat-box {
          background: linear-gradient(135deg, #10b981 0%, #059669 100%);
          color: white;
          padding: 8px 10px;
          border-radius: 6px;
          text-align: center;
        }
        .stat-box.entry {
          background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .stat-box.exit {
          background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
        .stat-box h4 {
          font-size: 7.5pt;
          font-weight: 600;
          margin-bottom: 3px;
          opacity: 0.95;
        }
        .stat-box .value {
          font-size: 16pt;
          font-weight: 700;
        }
        table {
          width: 100%;
          border-collapse: collapse;
          margin-bottom: 15px;
          font-size: 8pt;
        }
        thead {
          background: linear-gradient(135deg, #10b981 0%, #059669 100%);
          color: white;
        }
        th {
          padding: 8px 8px;
          text-align: left;
          font-weight: 700;
          font-size: 8.5pt;
          border: 1px solid #059669;
        }
        td {
          padding: 6px 8px;
          border: 1px solid #e5e7eb;
          background: white;
        }
        tbody tr:nth-child(even) {
          background: #f9fafb;
        }
        .print-footer {
          margin-top: 15px;
          padding-top: 10px;
          border-top: 2px solid #e5e7eb;
          text-align: center;
          font-size: 7.5pt;
          color: #6b7280;
        }
        .print-footer p {
          margin: 3px 0;
        }
        @media print {
          @page {
            margin: 0.5cm;
            size: A4;
          }
          body { padding: 10px; }
          .print-header { page-break-after: avoid; }
          table { page-break-inside: auto; }
          tr { page-break-inside: avoid; page-break-after: auto; }
          thead { display: table-header-group; }
          /* Hide browser's default header and footer */
          body::before,
          body::after {
            display: none !important;
          }
        }
      </style>
    </head>
    <body>
      <!-- Header -->
      <div class="print-header">
        <div class="school-logo">
          <img src="<?= base_url('assets/images/MOLY.png') ?>" alt="School Logo">
          <div class="school-info">
            <h1>HOLY FAMILY ACADEMY</h1>
            <p>RFID Entrance Monitoring System with SMS Notification and Data Visualization Using a Time Log Validation Algorithm</p>
            <p>Student Activity Logs Report</p>
          </div>
        </div>
      </div>
      
      <!-- Report Title -->
      <div class="report-title">
        <h2>📋 STUDENT ACTIVITY LOGS</h2>
        <p>Filtered Report - Generated ${printDate}</p>
      </div>
      
      <!-- Filters Applied -->
      <div class="filters-info">
        <h3>🔍 Applied Filters:</h3>
        <div class="filters-grid">
          <div class="filter-item"><strong>Name:</strong> ${filterName || 'All'}</div>
          <div class="filter-item"><strong>Log Type:</strong> ${filterLogType}</div>
          <div class="filter-item"><strong>Grade Level:</strong> ${filterGradeLevelText}</div>
          <div class="filter-item"><strong>Grade:</strong> ${filterGradeText}</div>
          <div class="filter-item"><strong>Section:</strong> ${filterSectionText}</div>
          <div class="filter-item"><strong>Date:</strong> ${filterDate || 'All Dates'}</div>
        </div>
      </div>
      
      <!-- Statistics -->
      <div class="stats-summary">
        <div class="stat-box">
          <h4>📊 TOTAL LOGS</h4>
          <div class="value">${totalLogs}</div>
        </div>
        <div class="stat-box entry">
          <h4>📥 ENTRY LOGS</h4>
          <div class="value">${entryCount}</div>
        </div>
        <div class="stat-box exit">
          <h4>📤 EXIT LOGS</h4>
          <div class="value">${exitCount}</div>
        </div>
      </div>
      
      <!-- Table -->
      <table>
        <thead>
          <tr>
            <th style="width: 40px; text-align: center;">#</th>
            <th style="width: 200px;">Student Name</th>
            <th style="width: 80px; text-align: center;">Student ID</th>
            <th style="width: 100px; text-align: center;">Grade & Section</th>
            <th style="width: 80px; text-align: center;">Log Type</th>
            <th style="width: 140px; text-align: center;">Date & Time</th>
          </tr>
        </thead>
        <tbody>
          ${tableRows || '<tr><td colspan="6" style="text-align: center; padding: 20px;">No logs found</td></tr>'}
        </tbody>
      </table>
      
      <!-- Footer -->
      <div class="print-footer">
        <p><strong>Generated on:</strong> ${printDate}</p>
        <p><strong>Holy Family Academy</strong> | RFID Entrance Monitoring System with SMS Notification and Data Visualization Using a Time Log Validation Algorithm</p>
        <p style="font-size: 6.5pt; color: #999; margin-top: 4px;">
          This is a computer-generated report. All information is based on RFID scan data.
        </p>
      </div>
    </body>
    </html>
  `;
  
    // Create a hidden iframe for printing (no popup needed!)
    const iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';
    document.body.appendChild(iframe);
    
    // Write content to iframe
    const iframeDoc = iframe.contentWindow.document;
    iframeDoc.open();
    iframeDoc.write(printHTML);
    iframeDoc.close();
    
    // Wait for content to load, then print
    iframe.onload = function() {
      setTimeout(() => {
        try {
          iframe.contentWindow.focus();
          iframe.contentWindow.print();
        } catch (e) {
          console.error('Print error:', e);
          alert('Error printing. Please try again.');
        }
        
        // Remove iframe after printing
        setTimeout(() => {
          document.body.removeChild(iframe);
        }, 1000);
      }, 500);
    };
    
    // Restore button state
    printBtn.innerHTML = originalHTML;
    printBtn.disabled = false;
    
  } catch (error) {
    console.error('Error loading logs for print:', error);
    alert('Error loading logs: ' + error.message + '\n\nPlease try again or contact support.');
    
    // Restore button state on error
    printBtn.innerHTML = originalHTML;
    printBtn.disabled = false;
  }
}

// Cleanup unregistered student logs - Show confirmation modal
function cleanupUnregisteredLogs() {
  showCleanupModal();
}

// Show cleanup confirmation modal
function showCleanupModal() {
  const modal = document.getElementById('cleanupConfirmModal');
  if (modal) {
    modal.classList.add('show');
  }
}

// Close cleanup confirmation modal
function closeCleanupModal() {
  const modal = document.getElementById('cleanupConfirmModal');
  if (modal) {
    modal.classList.remove('show');
  }
}

// Confirm cleanup action
function confirmCleanup() {
  closeCleanupModal();
  
  // Show loading state
  const btn = document.querySelector('.btn-warning[onclick="cleanupUnregisteredLogs()"]');
  if (btn) {
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cleaning up...';

    fetch('<?= site_url("Cleanup/unregistered_logs") ?>', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      btn.disabled = false;
      btn.innerHTML = originalText;
      
      if (data.success) {
        showResultModal('success', 'Cleanup Completed Successfully!', `Deleted ${data.deleted_count} log entries from the database.`, true);
      } else {
        showResultModal('error', 'Cleanup Failed', data.message || 'An error occurred while cleaning up logs.', false);
      }
    })
    .catch(error => {
      btn.disabled = false;
      btn.innerHTML = originalText;
      console.error('Error:', error);
      showResultModal('error', 'Error Occurred', 'An error occurred while cleaning up logs. Please try again.', false);
    });
  }
}

// Show result modal (success or error)
function showResultModal(type, title, message, shouldReload) {
  const modal = document.getElementById('cleanupResultModal');
  const modalHeader = modal.querySelector('.modal-header');
  const modalTitle = modalHeader.querySelector('h2');
  const resultIcon = modal.querySelector('.result-icon');
  const resultMessage = modal.querySelector('.result-message');
  const resultDetails = modal.querySelector('.result-details');
  const btnOk = modal.querySelector('.btn-ok');

  // Update modal based on type
  if (type === 'success') {
    modal.classList.remove('error');
    modalTitle.innerHTML = '<i class="fas fa-check-circle"></i> ' + title;
    resultIcon.innerHTML = '<i class="fas fa-check"></i>';
    resultMessage.textContent = title;
    resultDetails.textContent = message;
  } else {
    modal.classList.add('error');
    modalTitle.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + title;
    resultIcon.innerHTML = '<i class="fas fa-times"></i>';
    resultMessage.textContent = title;
    resultDetails.textContent = message;
  }

  // Update OK button action
  btnOk.onclick = function() {
    closeResultModal();
    if (shouldReload) {
      location.reload();
    }
  };

  modal.classList.add('show');
}

// Close result modal
function closeResultModal() {
  const modal = document.getElementById('cleanupResultModal');
  if (modal) {
    modal.classList.remove('show');
  }
}

// Close modals when clicking outside
document.addEventListener('DOMContentLoaded', function() {
  const cleanupModal = document.getElementById('cleanupConfirmModal');
  const resultModal = document.getElementById('cleanupResultModal');
  
  if (cleanupModal) {
    cleanupModal.addEventListener('click', function(e) {
      if (e.target === cleanupModal) {
        closeCleanupModal();
      }
    });
  }
  
  if (resultModal) {
    resultModal.addEventListener('click', function(e) {
      if (e.target === resultModal) {
        closeResultModal();
      }
    });
  }
});
</script>

<!-- Cleanup Confirmation Modal -->
<div class="modal-overlay" id="cleanupConfirmModal">
  <div class="modal-container" onclick="event.stopPropagation()">
    <div class="modal-header">
      <h2>
        <i class="fas fa-exclamation-triangle"></i>
        Confirm Cleanup
      </h2>
      <button class="modal-close" onclick="closeCleanupModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>
    
    <div class="modal-body">
      <div class="cleanup-icon">
        <i class="fas fa-broom"></i>
      </div>
      
      <div class="cleanup-title">
        Delete Unregistered Student Logs?
      </div>
      
      <div class="cleanup-message">
        This action will permanently remove all logs from unregistered or old RFID codes from the database.
      </div>
      
      <div class="cleanup-details">
        <h4>
          <i class="fas fa-list"></i>
          What will be removed:
        </h4>
        <ul>
          <li>Logs from old/unregistered RFID codes</li>
          <li>SMS logs with UNKNOWN student_id</li>
          <li>Entry/Exit logs without matching students</li>
          <li>Related tracking records</li>
        </ul>
      </div>
      
      <div class="cleanup-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <span><strong>Warning:</strong> This action cannot be undone!</span>
      </div>
      
      <div class="cleanup-actions">
        <button class="btn-cancel" onclick="closeCleanupModal()">
          <i class="fas fa-times"></i> Cancel
        </button>
        <button class="btn-confirm-cleanup" onclick="confirmCleanup()">
          <i class="fas fa-check"></i> Yes, Delete Logs
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Cleanup Result Modal -->
<div class="modal-overlay" id="cleanupResultModal">
  <div class="modal-container" onclick="event.stopPropagation()">
    <div class="modal-header">
      <h2 id="resultModalTitle">
        <i class="fas fa-check-circle"></i>
        Result
      </h2>
      <button class="modal-close" onclick="closeResultModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>
    
    <div class="modal-body">
      <div class="result-icon">
        <i class="fas fa-check"></i>
      </div>
      
      <div class="result-message" id="resultMessage">
        Cleanup Completed Successfully!
      </div>
      
      <div class="result-details" id="resultDetails">
        Logs have been deleted from the database.
      </div>
      
      <div class="result-actions">
        <button class="btn-ok" onclick="closeResultModal()">
          OK
        </button>
      </div>
    </div>
  </div>
</div>

</body>
</html>