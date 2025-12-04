<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Information - RFID System</title>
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

    .container {
      max-width: 95%;
      margin: 0 auto;
      padding: 1rem;
      min-height: calc(100vh - 200px);
    }

    /* Flash Messages */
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
      position: relative;
    }

    .alert i {
      font-size: 1.25rem;
      flex-shrink: 0;
    }

    .alert span {
      flex: 1;
    }

    .alert-close {
      background: none;
      border: none;
      color: inherit;
      cursor: pointer;
      padding: 0.5rem;
      border-radius: 6px;
      transition: all 0.2s ease;
      opacity: 0.7;
    }

    .alert-close:hover {
      opacity: 1;
      background: rgba(0,0,0,0.1);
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
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .quick-actions-bar {
      background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(255,255,255,0.95) 100%);
      padding: 1.25rem 1.5rem;
      border-radius: 1rem;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      border: 2px solid rgba(16, 185, 129, 0.1);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .actions-left {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .actions-right {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .action-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.25rem;
      border-radius: 0.625rem;
      font-weight: 600;
      font-size: 0.9375rem;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      position: relative;
      overflow: hidden;
    }

    .action-btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255,255,255,0.3);
      transform: translate(-50%, -50%);
      transition: width 0.5s, height 0.5s;
    }

    .action-btn:hover::before {
      width: 300px;
      height: 300px;
    }

    .action-btn i {
      font-size: 1.125rem;
    }

    .action-primary {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
    }

    .action-primary:hover {
      background: linear-gradient(135deg, #059669 0%, #047857 100%);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .action-secondary {
      background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
      color: var(--gray-700);
      border: 2px solid var(--gray-200);
    }

    .action-secondary:hover {
      background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
      border-color: var(--primary-green);
      color: var(--primary-green);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .action-warning {
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      color: var(--white);
      border: 2px solid #f59e0b;
    }

    .action-warning:hover {
      background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
      border-color: #d97706;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .search-container-inline {
      width: 100%;
    }

    .search-box-inline {
      position: relative;
      width: 100%;
      display: flex;
      align-items: center;
      background: white;
      border-radius: 0.625rem;
      border: 2px solid var(--gray-200);
      transition: all 0.3s ease;
    }

    .search-box-inline:focus-within {
      border-color: var(--primary-green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .search-box-inline i {
      position: absolute;
      left: 1rem;
      color: var(--gray-400);
      font-size: 1rem;
      z-index: 1;
    }

    .search-box-inline input {
      flex: 1;
      padding: 0.75rem 1rem 0.75rem 2.75rem;
      border: none;
      background: transparent;
      font-size: 0.9375rem;
      outline: none;
      color: var(--gray-700);
    }

    .search-box-inline input::placeholder {
      color: var(--gray-400);
    }

    .search-btn-inline {
      padding: 0.75rem 1.25rem;
      background: linear-gradient(135deg, var(--primary-green) 0%, #16a085 100%);
      color: white;
      border: none;
      border-radius: 0 0.375rem 0.375rem 0;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .search-btn-inline:hover {
      background: linear-gradient(135deg, #16a085 0%, var(--primary-green) 100%);
    }

    .search-btn-inline i {
      position: static;
      color: white;
      font-size: 1rem;
    }

    .stats-overview {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-bottom: 1.25rem;
    }

    .stat-card-mini {
      background: var(--white);
      border-radius: 0.875rem;
      padding: 1.25rem;
      box-shadow: var(--shadow-md);
      border: 2px solid var(--gray-100);
      display: flex;
      align-items: center;
      gap: 1rem;
      transition: all 0.3s ease;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .stat-card-mini::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(16, 185, 129, 0.1) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .stat-card-mini:hover::before {
      opacity: 1;
    }

    .stat-card-mini:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-lg);
      border-color: var(--primary-green);
    }

    .stat-card-mini.active {
      border-color: var(--primary-green);
      border-width: 3px;
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
    }

    .stat-card-mini.active::before {
      opacity: 1;
    }

    .stat-icon {
      width: 3.5rem;
      height: 3.5rem;
      border-radius: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .stat-icon i {
      font-size: 1.75rem;
      color: white;
    }

    .stat-content {
      flex: 1;
    }

    .stat-value {
      font-size: 1.875rem;
      font-weight: 700;
      color: var(--gray-800);
      line-height: 1;
      margin-bottom: 0.25rem;
    }

    .stat-label {
      font-size: 0.8125rem;
      color: var(--gray-600);
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .search-box {
      position: relative;
      width: 100%;
      display: flex;
      gap: 0.75rem;
    }

    .search-box i {
      position: absolute;
      left: 1.25rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-400);
      font-size: 1.125rem;
      z-index: 1;
    }

    .search-box input {
      flex: 1;
      padding: 0.875rem 1rem 0.875rem 3.5rem;
      border: 2px solid var(--gray-200);
      border-radius: 0.75rem;
      font-size: 0.9375rem;
      font-family: 'Inter', sans-serif;
      outline: none;
      transition: all 0.3s ease;
      background: var(--white);
      box-shadow: var(--shadow-sm);
    }

    .search-box input:focus {
      border-color: var(--primary-green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .search-btn {
      padding: 0.875rem 1.75rem;
      background: linear-gradient(135deg, var(--primary-green) 0%, #16a085 100%);
      color: white;
      border: none;
      border-radius: 0.75rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: var(--shadow-sm);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9375rem;
      white-space: nowrap;
    }

    .search-btn:hover {
      background: linear-gradient(135deg, #16a085 0%, var(--primary-green) 100%);
      box-shadow: var(--shadow-md);
      transform: translateY(-2px);
    }

    .search-btn i {
      position: static;
      transform: none;
      color: white;
      font-size: 1rem;
    }

    .category-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.25rem;
      margin-bottom: 1.5rem;
    }

    .category-card {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      border-radius: 1rem;
      padding: 2rem 1.75rem;
      box-shadow: var(--shadow-lg);
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      border: 2px solid transparent;
    }

    .category-card::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .category-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px -10px rgba(16, 185, 129, 0.4);
      border-color: rgba(255,255,255,0.3);
    }

    .category-card:hover::before {
      opacity: 1;
    }

    .category-card-content {
      position: relative;
      z-index: 1;
      text-align: center;
      color: var(--white);
    }

    .category-card-icon {
      font-size: 2.5rem;
      margin-bottom: 0.875rem;
      opacity: 0.9;
    }

    .category-card-title {
      font-size: 1.375rem;
      font-weight: 700;
      margin-bottom: 0.375rem;
    }

    .category-card-subtitle {
      font-size: 0.8125rem;
      opacity: 0.9;
    }

    .grade-grid, .section-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 1.25rem;
      margin-bottom: 1.5rem;
    }

    .grade-card, .section-card {
      background: var(--white);
      border-radius: 0.875rem;
      padding: 2.25rem 1.75rem;
      box-shadow: var(--shadow-md);
      cursor: pointer;
      transition: all 0.3s ease;
      text-align: center;
      border: 2px solid var(--gray-200);
    }

    .grade-card:hover, .section-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-lg);
      border-color: var(--primary-green);
    }

    .grade-card-title, .section-card-title {
      font-size: 1.375rem;
      font-weight: 700;
      color: var(--gray-800);
      margin-bottom: 0.375rem;
    }

    .grade-card-icon, .section-card-icon {
      font-size: 2.5rem;
      color: var(--primary-green);
      margin-bottom: 0.875rem;
    }

    .back-button {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: var(--white);
      color: var(--gray-700);
      padding: 0.75rem 1.5rem;
      border-radius: 0.75rem;
      border: 2px solid var(--gray-300);
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: var(--shadow-sm);
      margin-bottom: 1.5rem;
      font-size: 0.9375rem;
    }

    .back-button:hover {
      background: var(--gray-50);
      border-color: var(--primary-green);
      transform: translateX(-2px);
      box-shadow: var(--shadow-md);
    }

    .back-button i {
      font-size: 1rem;
    }

    .content-section {
      background: var(--white);
      border-radius: 0.875rem;
      padding: 2rem;
      box-shadow: var(--shadow-lg);
      border: 1px solid var(--gray-200);
      margin-bottom: 1.5rem;
    }

    .section-header {
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--gray-100);
    }

    .section-header h3 {
      color: var(--gray-800);
      font-size: 1.5rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 0.625rem;
      margin-bottom: 0.375rem;
    }

    .section-header h3 i {
      color: var(--primary-green);
      font-size: 1.625rem;
    }

    .section-header p {
      color: var(--gray-600);
      font-size: 0.9375rem;
      margin-left: 2.25rem;
    }

    .breadcrumb {
      display: flex;
      align-items: center;
      gap: 0.625rem;
      margin-bottom: 1.5rem;
      padding: 0.75rem 1.25rem;
      background: var(--gray-50);
      border-radius: 0.625rem;
      border: 2px solid var(--gray-200);
      font-size: 0.9375rem;
      box-shadow: var(--shadow-sm);
    }

    .breadcrumb-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--gray-600);
      font-weight: 500;
    }

    .breadcrumb-item.active {
      color: var(--primary-green);
      font-weight: 600;
    }

    .breadcrumb-item i {
      font-size: 1rem;
    }

    .breadcrumb-separator {
      color: var(--gray-400);
      font-size: 0.75rem;
    }

    .student-table-container {
      background: var(--white);
      border-radius: 0.875rem;
      padding: 1.75rem;
      box-shadow: var(--shadow-lg);
      border: 1px solid var(--gray-200);
      margin-bottom: 1.5rem;
    }

    .section-title {
      background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
      color: var(--white);
      padding: 0.875rem 1.25rem;
      border-radius: 0.625rem;
      font-weight: 700;
      font-size: 1.125rem;
      margin-bottom: 1.25rem;
      display: flex;
      align-items: center;
      gap: 0.625rem;
      box-shadow: var(--shadow);
    }

    .table-header-section {
      background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
      color: var(--white);
      padding: 1rem 1.25rem;
      border-radius: 0.75rem;
      margin-bottom: 1.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: var(--shadow-md);
      flex-wrap: wrap;
      gap: 0.75rem;
    }

    .table-title-main {
      display: flex;
      align-items: center;
      gap: 0.625rem;
      font-weight: 700;
      font-size: 1.125rem;
    }

    .table-title-main i {
      font-size: 1.25rem;
    }

    .student-count-badge {
      background: rgba(255, 255, 255, 0.2);
      padding: 0.5rem 1rem;
      border-radius: 2rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
      font-size: 0.875rem;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .student-count-badge i {
      font-size: 1rem;
    }

    .students-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      border-radius: 0.75rem;
      overflow: hidden;
    }

    .students-table thead {
      background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
    }

    .students-table th {
      padding: 0.875rem;
      text-align: left;
      font-weight: 700;
      color: var(--white);
      font-size: 0.8125rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      border-bottom: 2px solid var(--primary-green-dark);
    }

    .students-table th:first-child {
      border-top-left-radius: 0.625rem;
    }

    .students-table th:last-child {
      border-top-right-radius: 0.625rem;
    }

    .students-table td {
      padding: 0.875rem;
      border-bottom: 1px solid var(--gray-200);
      background: var(--white);
      color: var(--gray-700);
    }

    .students-table tbody tr:last-child td {
      border-bottom: none;
    }

    .students-table tbody tr:hover {
      background: var(--gray-50);
    }

    .student-image {
      width: 50px;
      height: 50px;
      border-radius: 0.5rem;
      object-fit: cover;
      border: 2px solid var(--gray-200);
    }

    .student-name {
      font-weight: 600;
      color: var(--gray-800);
    }

    .action-buttons {
      display: flex;
      gap: 0.5rem;
    }

    .btn-edit, .btn-delete {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.375rem;
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      font-weight: 600;
      font-size: 0.875rem;
      text-decoration: none;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .btn-edit::before, .btn-delete::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.5s, height 0.5s;
    }

    .btn-edit:hover::before, .btn-delete:hover::before {
      width: 300px;
      height: 300px;
    }

    .btn-edit {
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      color: var(--white);
      box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);
    }

    .btn-edit:hover {
      background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .btn-delete {
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      color: var(--white);
      box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
    }

    .btn-delete:hover {
      background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    .no-data {
      text-align: center;
      padding: 3rem;
      color: var(--gray-500);
    }

    .no-data i {
      font-size: 4rem;
      color: var(--gray-300);
      margin-bottom: 1rem;
    }

    .no-data h3 {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--gray-700);
      margin-bottom: 0.5rem;
    }

    .no-data p {
      font-size: 1rem;
      color: var(--gray-500);
    }

    .fade-in {
      animation: fadeIn 0.4s ease-in-out;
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

    .button-container {
      display: flex;
      justify-content: center;
      margin-top: 2rem;
    }

    /* Modern Edit Modal */
    .modal-edit {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 10000;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: modalFadeIn 0.2s ease-out;
    }

    @keyframes modalFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .modal-edit-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(3px);
    }

    .modal-edit-container {
      position: relative;
      background: white;
      border-radius: 20px;
      box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35), 
                  0 0 100px rgba(46, 107, 61, 0.15),
                  0 0 0 1px rgba(46, 107, 61, 0.1);
      max-width: 950px;
      width: 92%;
      max-height: 92vh;
      overflow: hidden;
      animation: modalSlideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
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

    .modal-edit-header {
      background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
      padding: 1.75rem 2.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 20px rgba(46, 107, 61, 0.25);
      position: relative;
      overflow: hidden;
    }
    
    .modal-edit-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #f59e0b, #2E6B3D, #3b82f6);
      background-size: 200% 100%;
      animation: gradientShift 3s ease infinite;
    }
    
    @keyframes gradientShift {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    .modal-edit-title {
      display: flex;
      align-items: center;
      gap: 1rem;
      color: white;
    }

    .modal-edit-icon {
      width: 48px;
      height: 48px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .modal-edit-title h2 {
      margin: 0;
      font-size: 1.5rem;
      font-weight: 700;
    }

    .modal-edit-title p {
      margin: 0.25rem 0 0 0;
      font-size: 0.875rem;
      opacity: 0.9;
    }

    .modal-edit-close {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.15);
      border: none;
      color: white;
      font-size: 1.25rem;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-edit-close:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: scale(1.05);
    }

    .modal-edit-body {
      padding: 1.75rem 2.25rem;
      max-height: calc(92vh - 200px);
      overflow-y: auto;
    }

    .modal-edit-body::-webkit-scrollbar {
      width: 8px;
    }

    .modal-edit-body::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 10px;
    }

    .modal-edit-body::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 10px;
    }

    .modal-edit-body::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    .form-section {
      margin-bottom: 2.25rem;
      padding-bottom: 0.5rem;
    }

    .form-section:last-child {
      margin-bottom: 0;
    }

    .form-section h3 {
      margin: 0 0 1.5rem 0;
      font-size: 1rem;
      font-weight: 700;
      color: #1e5631;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 1rem 1.25rem;
      background: linear-gradient(135deg, #d1f4e0 0%, #b8eacc 100%);
      border-radius: 12px;
      border-left: 5px solid #2E6B3D;
      box-shadow: 0 2px 8px rgba(46, 107, 61, 0.08);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .form-section h3::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 5px;
      background: linear-gradient(180deg, #2E6B3D, #f59e0b);
    }
    
    .form-section h3:hover {
      transform: translateX(3px);
      box-shadow: 0 4px 12px rgba(46, 107, 61, 0.15);
    }

    .form-section h3 i {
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

    /* Photo Section */
    .photo-container {
      display: flex;
      gap: 1.5rem;
      align-items: center;
    }

    .photo-preview {
      width: 150px;
      height: 150px;
      border-radius: 12px;
      overflow: hidden;
      border: 3px solid #2E6B3D;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #d1f4e0 0%, #b8eacc 100%);
      box-shadow: 0 4px 12px rgba(46, 107, 61, 0.15);
    }

    .photo-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .photo-placeholder {
      font-size: 4rem;
      color: #d1d5db;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .photo-actions {
      flex: 1;
    }

    .btn-camera {
      padding: 0.75rem 1.5rem;
      background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s ease;
      box-shadow: 0 2px 8px rgba(46, 107, 61, 0.2);
    }

    .btn-camera:hover {
      background: linear-gradient(135deg, #245230 0%, #1a3d23 100%);
      box-shadow: 0 6px 16px rgba(46, 107, 61, 0.35);
      transform: translateY(-2px);
    }

    .photo-note {
      margin: 0.75rem 0 0 0;
      font-size: 0.875rem;
      color: #6b7280;
    }

    /* Camera Modal */
    .camera-modal {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.9);
      z-index: 10001;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .camera-container {
      text-align: center;
    }

    #editCameraVideo {
      max-width: 640px;
      width: 100%;
      border-radius: 12px;
    }

    .camera-controls {
      margin-top: 1.5rem;
      display: flex;
      gap: 1rem;
      justify-content: center;
    }

    .btn-capture,
    .btn-cancel-cam {
      padding: 0.875rem 2rem;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s ease;
    }

    .btn-capture {
      background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
      color: white;
      box-shadow: 0 2px 8px rgba(46, 107, 61, 0.3);
    }

    .btn-capture:hover {
      background: linear-gradient(135deg, #245230 0%, #1a3d23 100%);
      box-shadow: 0 6px 16px rgba(46, 107, 61, 0.45);
      transform: translateY(-1px);
    }

    .btn-cancel-cam {
      background: #374151;
      color: white;
    }

    .btn-cancel-cam:hover {
      background: #1f2937;
    }

    /* Error Messages & Field Help */
    .field-help {
      margin: 0.5rem 0 0 0;
      font-size: 0.8125rem;
      color: #6b7280;
      font-style: italic;
      line-height: 1.5;
      padding-left: 0.125rem;
    }
    
    .error-message {
      color: #dc2626;
      font-weight: 500;
      font-size: 0.75rem;
      margin-top: 0.375rem;
      display: flex;
      align-items: center;
      gap: 0.375rem;
      animation: slideDown 0.2s ease;
      line-height: 1.3;
    }
    
    .error-message i {
      font-size: 0.75rem;
      flex-shrink: 0;
    }
    
    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-4px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Form Rows */
    .form-row-3 {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      margin-bottom: 0.75rem;
    }


    .form-row-2 {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
      margin-bottom: 0.75rem;
    }
    
    .form-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      margin-bottom: 0.75rem;
    }

    .form-row-connected {
      display: flex;
      gap: 0;
      background: white;
      border: 2px solid #d1f4e0;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 1px 3px rgba(46, 107, 61, 0.08);
      transition: all 0.2s ease;
    }

    /* reverted two-column grid */

    .form-row-connected:focus-within {
      border-color: #2E6B3D;
      box-shadow: 0 0 0 3px rgba(46, 107, 61, 0.1);
    }

    .form-field {
      display: flex;
      flex-direction: column;
      gap: 0.625rem;
      margin-bottom: 0.5rem;
    }

    .form-field-connected {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 0.625rem;
      padding: 0.75rem 1rem;
      border-right: 1.5px solid #e5e7eb;
    }

    .form-field-connected:last-child {
      border-right: none;
    }

    .form-field label,
    .form-field-connected label {
      font-size: 0.8125rem;
      font-weight: 600;
      color: #374151;
      text-transform: uppercase;
      letter-spacing: 0.025em;
      margin-bottom: 0.25rem;
      line-height: 1.4;
    }

    .form-field .required,
    .form-field-connected .required {
      color: #ef4444;
      font-weight: 700;
      margin-left: 0.125rem;
    }

    .form-field input,
    .form-field select {
      padding: 1rem 1.25rem;
      border: 2px solid #e5e7eb;
      border-radius: 10px;
      font-size: 0.9375rem;
      transition: all 0.2s ease;
      background: white;
      color: #1f2937;
      outline: none;
      line-height: 1.5;
      font-weight: 500;
    }
    
    /* Valid and Error States */
    .form-field input.valid-field,
    .form-field select.valid-field {
      border-color: #2E6B3D !important;
      background-color: #f0fdf4 !important;
    }
    
    .form-field input.error-field,
    .form-field select.error-field {
      border-color: #ef4444 !important;
      background-color: #fef2f2 !important;
    }
    
    /* Animation for form fields */
    @keyframes inputShake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-4px); }
      75% { transform: translateX(4px); }
    }
    
    .error-field {
      animation: inputShake 0.3s ease;
    }

    .form-field-connected input,
    .form-field-connected select {
      padding: 0.625rem 0;
      border: none;
      border-bottom: 2px solid transparent;
      font-size: 0.9375rem;
      transition: all 0.2s ease;
      background: transparent;
      color: #1f2937;
      font-weight: 500;
    }

    .form-field input:focus,
    .form-field select:focus {
      outline: none;
      border-color: #2E6B3D;
      box-shadow: 0 0 0 3px rgba(46, 107, 61, 0.1);
      background: #eef8f1;
    }

    .form-field-connected input:focus,
    .form-field-connected select:focus {
      outline: none;
      border-bottom-color: #2d6a4f;
      background: rgba(240, 253, 244, 0.3);
    }

    .modal-edit-footer {
      padding: 1.5rem 2.25rem;
      background: linear-gradient(to top, #f9fafb 0%, white 100%);
      border-top: 2px solid #e5e7eb;
      display: flex;
      gap: 1rem;
      justify-content: flex-end;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.03);
    }

    .btn-modal-cancel,
    .btn-modal-save {
      padding: 0.75rem 1.5rem;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.9375rem;
      cursor: pointer;
      transition: all 0.2s ease;
      border: none;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-modal-cancel {
      background: white;
      color: #6b7280;
      border: 1.5px solid #e5e7eb;
    }

    .btn-modal-cancel:hover {
      background: #f9fafb;
      border-color: #d1d5db;
    }

    .btn-modal-save {
      background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
      color: white;
      box-shadow: 0 2px 8px rgba(46, 107, 61, 0.25);
      font-weight: 600;
    }

    .btn-modal-save:hover {
      background: linear-gradient(135deg, #245230 0%, #1a3d23 100%);
      box-shadow: 0 6px 16px rgba(46, 107, 61, 0.4);
      transform: translateY(-2px);
    }

    .btn-modal-save:active {
      transform: translateY(0);
      box-shadow: 0 2px 4px rgba(46, 107, 61, 0.3);
    }

    /* Mark Graduates Modal */
    .modal-mark-graduates {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 10000;
      display: none;
      align-items: center;
      justify-content: center;
      animation: modalFadeIn 0.2s ease-out;
    }

    .modal-mark-graduates.show {
      display: flex;
    }

    .modal-mark-graduates-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(3px);
    }

    .modal-mark-graduates-container {
      position: relative;
      background: white;
      border-radius: 20px;
      box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35), 
                  0 0 100px rgba(46, 107, 61, 0.15),
                  0 0 0 1px rgba(46, 107, 61, 0.1);
      max-width: 95%;
      width: 1400px;
      max-height: 95vh;
      overflow: hidden;
      animation: modalSlideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: 2px solid rgba(46, 107, 61, 0.1);
    }

    .modal-mark-graduates-header {
      background: linear-gradient(135deg, #2E6B3D 0%, #245230 100%);
      padding: 1.75rem 2.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 20px rgba(46, 107, 61, 0.25);
      position: relative;
      overflow: hidden;
    }

    .modal-mark-graduates-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #f59e0b, #2E6B3D, #3b82f6);
      background-size: 200% 100%;
      animation: gradientShift 3s ease infinite;
    }

    .modal-mark-graduates-title {
      display: flex;
      align-items: center;
      gap: 1rem;
      color: white;
    }

    .modal-mark-graduates-icon {
      width: 48px;
      height: 48px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .modal-mark-graduates-title h2 {
      margin: 0;
      font-size: 1.5rem;
      font-weight: 700;
    }

    .modal-mark-graduates-close {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.15);
      border: none;
      color: white;
      font-size: 1.25rem;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-mark-graduates-close:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: scale(1.05);
    }

    .modal-mark-graduates-body {
      padding: 0;
      max-height: calc(95vh - 120px);
      overflow: hidden;
      background: rgb(207, 250, 180);
    }

    .modal-mark-graduates-iframe {
      width: 100%;
      height: calc(95vh - 120px);
      border: none;
      display: block;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header-content h1 {
        font-size: 1.5rem;
      }

      .logo {
        height: 5rem;
      }

      nav a {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
      }

      .quick-actions-bar {
        padding: 1rem;
        flex-direction: column;
        gap: 1rem;
      }

      .actions-left {
        width: 100%;
        flex-direction: column;
        gap: 0.625rem;
      }

      .action-btn {
        width: 100%;
        justify-content: center;
        padding: 0.875rem 1rem;
      }

      .actions-right {
        width: 100%;
        max-width: 100%;
        min-width: auto;
      }

      .search-box-inline {
        flex-direction: row;
      }

      .search-box-inline input {
        font-size: 0.875rem;
      }

      .search-btn-inline {
        padding: 0.75rem 1rem;
      }

      .stats-overview {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
      }

      .stat-card-mini {
        padding: 1rem;
      }

      .stat-icon {
        width: 3rem;
        height: 3rem;
      }

      .stat-icon i {
        font-size: 1.5rem;
      }

      .stat-value {
        font-size: 1.5rem;
      }

      .search-box {
        flex-direction: column;
        gap: 0.625rem;
      }

      .search-btn {
        width: 100%;
        justify-content: center;
      }

      .category-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .table-header-section {
        padding: 0.875rem 1rem;
      }

      .table-title-main {
        font-size: 1rem;
      }

      .student-count-badge {
        padding: 0.375rem 0.875rem;
        font-size: 0.8125rem;
      }

      .grade-grid, .section-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      }

      .students-table {
        font-size: 0.8125rem;
      }

      .student-table-container {
        padding: 1.25rem;
        overflow-x: auto;
      }

      .container {
        padding: 0.75rem;
      }

      .modal-edit-container {
        width: 96%;
        max-height: 94vh;
      }

      .modal-edit-header {
        padding: 1.25rem 1.5rem;
      }

      .modal-edit-icon {
        width: 40px;
        height: 40px;
        font-size: 1.25rem;
      }

      .modal-edit-title h2 {
        font-size: 1.25rem;
      }

      .modal-edit-title p {
        font-size: 0.8125rem;
      }

      .modal-edit-body {
        padding: 1.5rem;
        max-height: calc(94vh - 190px);
      }

      .photo-container {
        flex-direction: column;
        gap: 1.5rem;
      }

      .photo-preview {
        width: 120px;
        height: 120px;
      }

      .form-row-3,
      .form-row-2 {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      /* reverted two-column grid responsive rules */

      .form-row-connected {
        flex-direction: column;
      }

      .form-field-connected {
        border-right: none;
        border-bottom: 1.5px solid #e5e7eb;
      }

      .form-field-connected:last-child {
        border-bottom: none;
      }

      .modal-edit-footer {
        padding: 1.25rem 1.5rem;
        flex-direction: column-reverse;
      }

      .btn-modal-cancel,
      .btn-modal-save {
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
    <h1><i class="fas fa-users"></i> Student Information</h1>
    
  </div>
</header>

<nav>
  <div class="nav-container">
    <a href="<?= site_url('Dashboard')?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="<?= site_url('StudentLogs')?>"><i class="fas fa-clipboard-list"></i> Student Logs</a>
    <a href="<?= site_url('StudentInfo')?>" class="active"><i class="fas fa-users"></i> Student Information</a>
    <a href="<?= site_url('ManageTeachers')?>"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a>
    
    <a href="<?= site_url('SMS')?>"><i class="fas fa-sms"></i> SMS Notifications</a>
    <a href="<?= site_url('DataVisualization')?>"><i class="fas fa-chart-pie"></i> Data Visualization</a>
    <a href="<?= site_url('Dashboard/logout')?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>

<div class="container">
  <!-- Flash Messages -->
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle"></i>
      <span><?= $this->session->flashdata('success'); ?></span>
      <button class="alert-close" onclick="this.parentElement.remove()">
        <i class="fas fa-times"></i>
      </button>
    </div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-error">
      <i class="fas fa-exclamation-circle"></i>
      <span><?= $this->session->flashdata('error'); ?></span>
      <button class="alert-close" onclick="this.parentElement.remove()">
        <i class="fas fa-times"></i>
      </button>
</div>
  <?php endif; ?>

  <!-- Quick Actions Bar -->
  <div class="quick-actions-bar">
    <div class="actions-left">
      <div class="search-container-inline">
        <div class="search-box-inline">
          <i class="fas fa-search"></i>
          <input type="text" id="searchInput" placeholder="Search student by name, ID, or guardian..." onkeyup="filterAllStudents()" onkeypress="if(event.key === 'Enter') filterAllStudents()">
          <button class="search-btn-inline" onclick="filterAllStudents()">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </div>
    <div class="actions-right">
      <button class="action-btn action-primary" onclick="openCreateModal()">
        <i class="fas fa-user-plus"></i>
        <span>Add New Student</span>
      </button>
      <button class="action-btn action-secondary" onclick="showAllStudents()">
        <i class="fas fa-list"></i>
        <span>View All</span>
      </button>
      <button class="action-btn action-secondary" onclick="openMarkGraduatesModal()" title="Mark students as graduated">
        <i class="fas fa-graduation-cap"></i>
        <span>Mark Graduates</span>
      </button>
      <button class="action-btn action-secondary" onclick="openRegisterVisitorModal()" title="Register visitor with RFID code">
        <i class="fas fa-user-tag"></i>
        <span>Register Visitors</span>
      </button>
    </div>
</div>

  <!-- Statistics Cards -->
  <div class="stats-overview" id="statsOverview">
    <div class="stat-card-mini" onclick="toggleStatCard('Total')" title="Click to toggle all students">
      <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
        <i class="fas fa-users"></i>
      </div>
      <div class="stat-content">
        <div class="stat-value" id="totalStudents">0</div>
        <div class="stat-label">Total Students</div>
      </div>
</div>

    <div class="stat-card-mini" onclick="toggleStatCard('Elementary')" title="Click to toggle Elementary students">
      <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
        <i class="fas fa-child"></i>
      </div>
      <div class="stat-content">
        <div class="stat-value" id="elementaryCount">0</div>
        <div class="stat-label">Elementary</div>
      </div>
</div>

    <div class="stat-card-mini" onclick="toggleStatCard('Junior High School')" title="Click to toggle Junior High students">
      <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
        <i class="fas fa-user-graduate"></i>
      </div>
      <div class="stat-content">
        <div class="stat-value" id="jhsCount">0</div>
        <div class="stat-label">Junior High</div>
      </div>
    </div>
    
    <div class="stat-card-mini" onclick="toggleStatCard('Senior High School')" title="Click to toggle Senior High students">
      <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <div class="stat-content">
        <div class="stat-value" id="shsCount">0</div>
        <div class="stat-label">Senior High</div>
      </div>
    </div>
  </div>

  <!-- Category Selection -->
  <div class="category-grid" id="categoryContainer">
    <div class="category-card" onclick="showGrades('Elementary')">
      <div class="category-card-content">
        <div class="category-card-icon">
          <i class="fas fa-child"></i>
        </div>
        <div class="category-card-title">Elementary</div>
        <div class="category-card-subtitle">Primary Education</div>
      </div>
    </div>
    
    <div class="category-card" onclick="showGrades('Junior High School')">
      <div class="category-card-content">
        <div class="category-card-icon">
          <i class="fas fa-user-graduate"></i>
        </div>
        <div class="category-card-title">Junior High School</div>
        <div class="category-card-subtitle">Grades 7-10</div>
      </div>
    </div>
    
    <div class="category-card" onclick="showGrades('Senior High School')">
      <div class="category-card-content">
        <div class="category-card-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="category-card-title">Senior High School</div>
        <div class="category-card-subtitle">Grades 11-12</div>
      </div>
    </div>
</div>

  <!-- Grade Selection -->
  <div id="gradeContainer" class="grade-grid fade-in" style="display:none;"></div>

  <!-- Section Selection -->
  <div id="sectionContainer" class="section-grid fade-in" style="display:none;"></div>

  <!-- Students Table -->
  <div id="studentContainer" style="display:none;"></div>
</div>

<!-- Edit Student Modal -->
<div id="editStudentModal" class="modal-edit" style="display: none;">
  <div class="modal-edit-overlay"></div>
  <div class="modal-edit-container">
    <div class="modal-edit-header">
      <div class="modal-edit-title">
        <div class="modal-edit-icon">
          <i class="fas fa-user-edit"></i>
        </div>
        <div>
          <h2>Edit Student</h2>
          <p>Update student information</p>
        </div>
      </div>
      <button class="modal-edit-close" onclick="closeEditModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>
    
    <form action="<?= site_url('StudentInfo/update') ?>" method="POST" id="editForm">
      <div class="modal-edit-body">
        <input type="hidden" id="edit_student_id" name="student_id">
        <input type="hidden" id="edit_student_image_data" name="student_image_data">
        
        <!-- Photo Section -->
        <div class="form-section">
          <h3><i class="fas fa-camera"></i> Student Photo</h3>
          <div class="photo-container">
            <div class="photo-preview">
              <img id="edit_preview_image" src="" alt="Student Photo" style="display:none;">
              <div id="edit_preview_placeholder" class="photo-placeholder">
                <i class="fas fa-user"></i>
              </div>
            </div>
            <div class="photo-actions">
              <button type="button" class="btn-camera" onclick="startEditCamera()">
                <i class="fas fa-camera"></i>
                <span>Take New Photo</span>
              </button>
              <p class="photo-note">Click to capture a new photo</p>
            </div>
          </div>
          
          <!-- Camera Modal -->
          <div id="editCameraModal" class="camera-modal" style="display: none;">
            <div class="camera-container">
              <video id="editCameraVideo" autoplay playsinline></video>
              <canvas id="editCameraCanvas" style="display:none;"></canvas>
              <div class="camera-controls">
                <button type="button" class="btn-capture" onclick="captureEditPhoto()">
                  <i class="fas fa-camera"></i> Capture
                </button>
                <button type="button" class="btn-cancel-cam" onclick="stopEditCamera()">
                  <i class="fas fa-times"></i> Cancel
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3><i class="fas fa-id-badge"></i> Personal Information</h3>
          <div class="form-row-3">
            <div class="form-field">
              <label>First Name <span class="required">*</span></label>
              <input type="text" id="edit_first_name" name="first_name" required>
            </div>
            <div class="form-field">
              <label>Middle Name</label>
              <input type="text" id="edit_middle_name" name="middle_name" pattern="[A-Za-z\s]*">
            </div>
            <div class="form-field">
              <label>Last Name <span class="required">*</span></label>
              <input type="text" id="edit_last_name" name="last_name" required>
            </div>
          </div>
          <div class="form-row-3">
            <div class="form-field" style="grid-column: 1 / span 1;">
              <label>Suffix</label>
              <input type="text" id="edit_suffix" name="suffix" pattern="[A-Za-z\s]*" placeholder="Jr., Sr., III, etc.">
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3><i class="fas fa-graduation-cap"></i> Academic Information</h3>
          <div class="form-row-connected">
            <div class="form-field-connected">
              <label>Grade Level <span class="required">*</span></label>
              <select id="edit_grade_level" name="grade_level" required onchange="updateEditGrades()">
                <option value="">Select Level</option>
                <option value="Elementary">Elementary</option>
                <option value="Junior High School">Junior High School</option>
                <option value="Senior High School">Senior High School</option>
              </select>
            </div>
            <div class="form-field-connected">
              <label>Grade <span class="required">*</span></label>
              <select id="edit_grade" name="grade" required onchange="updateEditSections()">
                <option value="">Select Grade</option>
              </select>
            </div>
            <div class="form-field-connected">
              <label>Section <span class="required">*</span></label>
              <select id="edit_section" name="section" required>
                <option value="">Select Section</option>
              </select>
            </div>
          </div>
          <div class="form-row-3" style="margin-top: 1rem;">
            <div class="form-field">
              <label>RFID Code <span class="required">*</span></label>
              <input type="text" id="edit_rfid_code" name="rfid_code" required pattern="[0-9]+" minlength="3" maxlength="20" placeholder="Enter RFID code">
            </div>
            <div class="form-field">
              <label>School Year <span class="required">*</span></label>
              <input type="text" id="edit_school_year" name="school_year" required pattern="\d{4}-\d{4}" maxlength="9" placeholder="e.g., 2024-2025">
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3><i class="fas fa-user-shield"></i> Guardian Information</h3>
          <div class="form-row-3">
            <div class="form-field">
              <label>Guardian First Name <span class="required">*</span></label>
              <input type="text" id="edit_guardian_first_name" name="guardian_first_name" required pattern="[A-Za-z\s]+">
            </div>
            <div class="form-field">
              <label>Guardian Middle Name</label>
              <input type="text" id="edit_guardian_middle_name" name="guardian_middle_name" pattern="[A-Za-z\s]*">
            </div>
            <div class="form-field">
              <label>Guardian Last Name <span class="required">*</span></label>
              <input type="text" id="edit_guardian_last_name" name="guardian_last_name" required pattern="[A-Za-z\s]+">
            </div>
          </div>
          <div class="form-row-3">
            <div class="form-field">
              <label>Guardian Suffix</label>
              <input type="text" id="edit_guardian_suffix" name="guardian_suffix" pattern="[A-Za-z\s]*" placeholder="Jr., Sr., III, etc.">
            </div>
            <div class="form-field">
              <label>Guardian Relationship <span class="required">*</span></label>
              <select id="edit_guardian_relationship" name="guardian_relationship" required>
                <option value="">Select relationship</option>
                <option value="Mother">Mother</option>
                <option value="Father">Father</option>
                <option value="Guardian">Guardian</option>
                <option value="Grandmother">Grandmother</option>
                <option value="Grandfather">Grandfather</option>
                <option value="Aunt">Aunt</option>
                <option value="Uncle">Uncle</option>
                <option value="Sister">Sister</option>
                <option value="Brother">Brother</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="form-field">
              <label>Guardian Contact <span class="required">*</span></label>
              <input type="text" id="edit_guardian_contact" name="guardian_contact" required>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-edit-footer">
        <button type="button" class="btn-modal-cancel" onclick="closeEditModal()">
          <i class="fas fa-times"></i>
          <span>Cancel</span>
        </button>
        <button type="submit" class="btn-modal-save">
          <i class="fas fa-check"></i>
          <span>Save Changes</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Create Student Modal -->
<div id="createStudentModal" class="modal-edit" style="display: none;">
  <div class="modal-edit-overlay" onclick="closeCreateModal()"></div>
  <div class="modal-edit-container">
    <div class="modal-edit-header">
      <div class="modal-edit-title">
        <i class="fas fa-user-plus"></i>
        <h2>Register New Student</h2>
      </div>
      <button type="button" class="modal-edit-close" onclick="closeCreateModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <form action="<?= site_url('CreateStudent/add'); ?>" method="post" id="createStudentForm" onsubmit="return validateCreateForm()">
      <div class="modal-edit-body">
        
        <!-- Student Photo Section -->
        <div class="form-section">
          <h3><i class="fas fa-camera"></i> Student Photo</h3>
          <div class="photo-container">
            <div class="photo-preview">
              <video id="create_video" autoplay playsinline style="display: none; width: 100%; height: 100%; object-fit: cover;"></video>
              <canvas id="create_canvas" style="display: none; width: 100%; height: 100%;"></canvas>
              <img id="create_preview_image" src="<?= base_url('uploads/students/default-avatar.png'); ?>" alt="Student Photo" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="photo-actions">
              <button type="button" class="btn-camera" id="btn_create_camera">
                <i class="fas fa-camera"></i>
                <span>Take New Photo</span>
              </button>
              <div id="create_camera_controls" style="display: none; margin-top: 1rem; display: flex; gap: 0.75rem;">
                <button type="button" class="btn-capture" id="btn_create_capture">
                  <i class="fas fa-camera"></i>
                  <span>Capture</span>
                </button>
                <button type="button" class="btn-cancel-cam" id="btn_create_cancel">
                  <i class="fas fa-times"></i>
                  <span>Cancel</span>
                </button>
              </div>
              <p class="photo-note">📸 Click to capture student photo</p>
            </div>
          </div>
          <input type="hidden" name="captured_image" id="create_captured_image">
        </div>

        <!-- Student Information Section -->
        <div class="form-section">
          <h3><i class="fas fa-user-graduate"></i> Student Information</h3>
          <div class="form-row-2">
            <div class="form-field">
              <label>Student ID <span class="required">*</span></label>
              <input type="text" name="student_ids" id="create_student_ids" 
                     pattern="\d{4}" maxlength="4" required 
                     placeholder="Enter 4 digits">
              <div class="field-help">4 digits only</div>
              <div class="error-message" id="create_student_ids_error" style="display: none;"></div>
            </div>
            <div class="form-field">
              <label>RFID Code <span class="required">*</span></label>
              <input type="text" name="rfid_code" id="create_rfid_code" 
                     pattern="\d+" required 
                     placeholder="Enter RFID code">
              <div class="field-help">Numbers only</div>
              <div class="error-message" id="create_rfid_code_error" style="display: none;"></div>
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <label>First Name <span class="required">*</span></label>
              <input type="text" name="first_name" id="create_first_name" 
                     pattern="[A-Za-z\s]+" required 
                     placeholder="Enter first name">
              <div class="field-help">Letters only</div>
              <div class="error-message" id="create_first_name_error" style="display: none;"></div>
            </div>
            <div class="form-field">
              <label>Middle Name</label>
              <input type="text" name="middle_name" id="create_middle_name" 
                     pattern="[A-Za-z\s]*" 
                     placeholder="Enter middle name">
              <div class="field-help">Optional</div>
              <div class="error-message" id="create_middle_name_error" style="display: none;"></div>
            </div>
            <div class="form-field">
              <label>Last Name <span class="required">*</span></label>
              <input type="text" name="last_name" id="create_last_name" 
                     pattern="[A-Za-z\s]+" required 
                     placeholder="Enter last name">
              <div class="field-help">Letters only</div>
              <div class="error-message" id="create_last_name_error" style="display: none;"></div>
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <label>Suffix</label>
              <input type="text" name="suffix" id="create_suffix"
                     pattern="[A-Za-z\s]*" placeholder="Jr., Sr., III, etc.">
              <div class="field-help">Optional (Jr., Sr., III, etc.)</div>
              <div class="error-message" id="create_suffix_error" style="display: none;"></div>
            </div>
          </div>
        </div>

        <!-- Academic Information Section -->
        <div class="form-section">
          <h3><i class="fas fa-graduation-cap"></i> Academic Information</h3>
          
          <div class="form-row-connected">
            <div class="form-field-connected">
              <label>GRADE LEVEL <span class="required">*</span></label>
              <select name="grade_level" id="create_grade_level" required onchange="updateCreateGrades()">
                <option value="">Select Grade Level</option>
                <option value="Elementary">Elementary</option>
                <option value="Junior High School">Junior High School</option>
                <option value="Senior High School">Senior High School</option>
              </select>
            </div>
            
            <div class="form-field-connected">
              <label>GRADE <span class="required">*</span></label>
              <select name="grade" id="create_grade" required onchange="updateCreateSections()">
                <option value="">Select Grade</option>
              </select>
            </div>
            
            <div class="form-field-connected">
              <label>SECTION <span class="required">*</span></label>
              <select name="section" id="create_section" required>
                <option value="">Select Section</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Guardian Information Section -->
        <div class="form-section">
          <h3><i class="fas fa-user-friends"></i> Guardian Information</h3>
          
          <div class="form-row">
            <div class="form-field">
              <label>Guardian First Name <span class="required">*</span></label>
              <input type="text" name="guardian_first_name" id="create_guardian_first_name"
                     pattern="[A-Za-z\s]+" required placeholder="Enter guardian's first name">
              <div class="field-help">Letters only</div>
              <div class="error-message" id="create_guardian_first_name_error" style="display: none;"></div>
            </div>
            <div class="form-field">
              <label>Guardian Middle Name</label>
              <input type="text" name="guardian_middle_name" id="create_guardian_middle_name"
                     pattern="[A-Za-z\s]*" placeholder="Enter guardian's middle name">
              <div class="field-help">Optional</div>
              <div class="error-message" id="create_guardian_middle_name_error" style="display: none;"></div>
            </div>
            <div class="form-field">
              <label>Guardian Last Name <span class="required">*</span></label>
              <input type="text" name="guardian_last_name" id="create_guardian_last_name"
                     pattern="[A-Za-z\s]+" required placeholder="Enter guardian's last name">
              <div class="field-help">Letters only</div>
              <div class="error-message" id="create_guardian_last_name_error" style="display: none;"></div>
            </div>
          </div>

          <div class="form-row-3">
            <div class="form-field">
              <label>Guardian Relationship <span class="required">*</span></label>
              <select name="guardian_relationship" id="create_guardian_relationship" required>
                <option value="">Select relationship</option>
                <option value="Mother">Mother</option>
                <option value="Father">Father</option>
                <option value="Guardian">Guardian</option>
                <option value="Grandmother">Grandmother</option>
                <option value="Grandfather">Grandfather</option>
                <option value="Aunt">Aunt</option>
                <option value="Uncle">Uncle</option>
                <option value="Sister">Sister</option>
                <option value="Brother">Brother</option>
                <option value="Other">Other</option>
              </select>
              <div class="error-message" id="create_guardian_relationship_error" style="display: none;"></div>
            </div>
            <div class="form-field">
              <label>Guardian Suffix</label>
              <input type="text" name="guardian_suffix" id="create_guardian_suffix"
                     pattern="[A-Za-z\s]*" placeholder="Jr., Sr., III, etc.">
              <div class="field-help">Optional (Jr., Sr., III, etc.)</div>
              <div class="error-message" id="create_guardian_suffix_error" style="display: none;"></div>
            </div>
            
            <div class="form-field">
              <label>Guardian Contact <span class="required">*</span></label>
              <input type="text" name="guardian_contact" id="create_guardian_contact" 
                     pattern="09\d{9}" maxlength="11" required 
                     placeholder="09XXXXXXXXX">
              <div class="field-help">11 digits, starts with 09</div>
              <div class="error-message" id="create_guardian_contact_error" style="display: none;"></div>
            </div>
          </div>
        </div>

      </div>

      <div class="modal-edit-footer">
        <button type="button" class="btn-modal-cancel" onclick="closeCreateModal()">
          <i class="fas fa-times"></i>
          <span>Cancel</span>
        </button>
        <button type="submit" class="btn-modal-save">
          <i class="fas fa-check"></i>
          <span>Register Student</span>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
const studentsData = <?= json_encode($students) ?> || [];

// Normalize grade_level
studentsData.forEach(s => {
  if (!s.grade_level) return;
  let level = s.grade_level.trim().toLowerCase();
  if (level === 'high school' || level === 'highschool' || level === 'junior high') {
    s.grade_level = 'Junior High School';
  } else if (level === 'senior high' || level === 'seniorhigh' || level === 'senior high school') {
    s.grade_level = 'Senior High School';
  } else if (level === 'elementary') {
    s.grade_level = 'Elementary';
  }
});

const categorized = {};
studentsData.forEach(s => {
  const level = s.grade_level || 'Uncategorized';
  const grade = s.grade || 'Unassigned';
  const section = s.section || 'Unassigned';
  if (!categorized[level]) categorized[level] = {};
  if (!categorized[level][grade]) categorized[level][grade] = {};
  if (!categorized[level][grade][section]) categorized[level][grade][section] = [];
  categorized[level][grade][section].push(s);
});

// Update statistics
function updateStatistics() {
  const total = studentsData.length;
  const elementary = studentsData.filter(s => s.grade_level === 'Elementary').length;
  const jhs = studentsData.filter(s => s.grade_level === 'Junior High School').length;
  const shs = studentsData.filter(s => s.grade_level === 'Senior High School').length;

  document.getElementById('totalStudents').textContent = total.toLocaleString();
  document.getElementById('elementaryCount').textContent = elementary.toLocaleString();
  document.getElementById('jhsCount').textContent = jhs.toLocaleString();
  document.getElementById('shsCount').textContent = shs.toLocaleString();
}

// Call on page load
updateStatistics();

// Auto-navigate to specific section if URL parameters exist
function autoNavigateToSection() {
  const urlParams = new URLSearchParams(window.location.search);
  const level = urlParams.get('level');
  const grade = urlParams.get('grade');
  const section = urlParams.get('section');
  
  if (level && grade && section) {
    // Wait a bit for DOM to be ready
    setTimeout(() => {
      // First show grades for the level
      showGrades(level);
      
      // Then show students for the specific section
      setTimeout(() => {
        showStudents(level, grade, section);
        
        // Clean URL (remove parameters)
        const cleanUrl = window.location.origin + window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);
      }, 100);
    }, 200);
  }
}

// Call auto-navigation on page load
autoNavigateToSection();

let lastLevel = '';
let lastGrade = '';
let currentView = 'categories'; // Track current view
let lastClickedLevel = ''; // Track last clicked level for toggle
let lastStatCard = ''; // Track last clicked stat card

  // Toggle stat card functionality
function toggleStatCard(level) {
  const container = document.querySelector('.container');
  const catEl = document.getElementById('categoryContainer');
  const gradeEl = document.getElementById('gradeContainer');
  const secEl = document.getElementById('sectionContainer');
  const studEl = document.getElementById('studentContainer');

  // If clicking same stat card again, go back to categories
  if (lastStatCard === level && currentView !== 'categories') {
    // Remove active class from all stat cards
    document.querySelectorAll('.stat-card-mini').forEach(card => {
      card.classList.remove('active');
    });

    // Remove any existing wrappers and breadcrumbs
    const gradeWrapper = document.getElementById('gradeWrapper');
    const sectionWrapper = document.getElementById('sectionWrapper');
    const breadcrumb = container.querySelector('.breadcrumb');
    if (gradeWrapper) gradeWrapper.remove();
    if (sectionWrapper) sectionWrapper.remove();
    if (breadcrumb) breadcrumb.remove();

    // Show category view
    catEl.style.display = 'grid';
    gradeEl.style.display = 'none';
    secEl.style.display = 'none';
    studEl.style.display = 'none';
    
    currentView = 'categories';
    lastStatCard = '';
    lastClickedLevel = '';
    return;
  }

  // Set last clicked stat card
  lastStatCard = level;

  // Remove active class from all stat cards
  document.querySelectorAll('.stat-card-mini').forEach(card => {
    card.classList.remove('active');
  });

  // Add active class to clicked card
  event.currentTarget.classList.add('active');

  // Handle different stat cards
  if (level === 'Total') {
    showAllStudents();
  } else {
    showGrades(level);
  }
}

function showGrades(level) {
  const container = document.querySelector('.container');
  const catEl = document.getElementById('categoryContainer');
  const gradeEl = document.getElementById('gradeContainer');
  const secEl = document.getElementById('sectionContainer');
  const studEl = document.getElementById('studentContainer');

  // Toggle functionality - if clicking same level again, go back to categories
  if (currentView === 'grades' && lastClickedLevel === level) {
    // Remove any existing wrappers and breadcrumbs
    const gradeWrapper = document.getElementById('gradeWrapper');
    const sectionWrapper = document.getElementById('sectionWrapper');
    const breadcrumb = container.querySelector('.breadcrumb');
    if (gradeWrapper) gradeWrapper.remove();
    if (sectionWrapper) sectionWrapper.remove();
    if (breadcrumb) breadcrumb.remove();

    // Show category view
    catEl.style.display = 'grid';
    gradeEl.style.display = 'none';
    secEl.style.display = 'none';
    studEl.style.display = 'none';
    
    currentView = 'categories';
    lastClickedLevel = '';
    return;
  }

  lastLevel = level;
  lastClickedLevel = level;
  currentView = 'grades';

  // Hide everything first
  catEl.style.display = 'none';
  gradeEl.style.display = 'none';
  gradeEl.innerHTML = '';
  secEl.style.display = 'none';
  secEl.innerHTML = '';
  studEl.style.display = 'none';
  studEl.innerHTML = '';

  // Remove any existing breadcrumbs and wrappers
  const existingBreadcrumb = container.querySelector('.breadcrumb');
  const gradeWrapper = document.getElementById('gradeWrapper');
  const sectionWrapper = document.getElementById('sectionWrapper');
  if (existingBreadcrumb) existingBreadcrumb.remove();
  if (gradeWrapper) gradeWrapper.remove();
  if (sectionWrapper) sectionWrapper.remove();

  // Create breadcrumb
  const breadcrumb = document.createElement('div');
  breadcrumb.className = 'breadcrumb fade-in';
  breadcrumb.innerHTML = `
    <div class="breadcrumb-item">
      <i class="fas fa-home"></i>
      <span>Home</span>
    </div>
    <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
    <div class="breadcrumb-item active">
      <span>${level}</span>
    </div>
  `;
  container.insertBefore(breadcrumb, gradeEl);

  // Create section wrapper
  const wrapper = document.createElement('div');
  wrapper.className = 'content-section fade-in';
  wrapper.id = 'gradeWrapper';

  // Section header
  const header = document.createElement('div');
  header.className = 'section-header';
  header.innerHTML = `
    <h3><i class="fas fa-book-open"></i> Select Grade</h3>
    <p>Choose a grade level to view sections</p>
  `;
  wrapper.appendChild(header);

  // Back button inside wrapper
  const backBtn = document.createElement('button');
  backBtn.className = 'back-button';
  backBtn.innerHTML = '<i class="fas fa-arrow-left"></i> Back to Categories';
  backBtn.onclick = () => {
    catEl.style.display = 'grid';
    gradeEl.style.display = 'none';
    secEl.style.display = 'none';
    studEl.style.display = 'none';
    
    // Reset state
    currentView = 'categories';
    lastClickedLevel = '';
    lastStatCard = '';
    
    // Remove active class from all stat cards
    document.querySelectorAll('.stat-card-mini').forEach(card => {
      card.classList.remove('active');
    });
    
    breadcrumb.remove();
    wrapper.remove();
  };
  wrapper.appendChild(backBtn);

  // Grade grid container
  const gradeGrid = document.createElement('div');
  gradeGrid.className = 'grade-grid';

  // Grade cards
  Object.keys(categorized[level] || {}).sort().forEach(g => {
    const card = document.createElement('div');
    card.className = 'grade-card fade-in';
    card.innerHTML = `
      <div class="grade-card-icon"><i class="fas fa-book"></i></div>
      <div class="grade-card-title">${g}</div>
    `;
    card.onclick = () => showSections(level, g);
    gradeGrid.appendChild(card);
  });

  wrapper.appendChild(gradeGrid);
  container.insertBefore(wrapper, gradeEl);
}

function showSections(level, grade) {
  lastGrade = grade;
  const container = document.querySelector('.container');
  const catEl = document.getElementById('categoryContainer');
  const gradeEl = document.getElementById('gradeContainer');
  const secEl = document.getElementById('sectionContainer');
  const studEl = document.getElementById('studentContainer');

  // Hide everything first
  catEl.style.display = 'none';
  gradeEl.style.display = 'none';
  gradeEl.innerHTML = '';
  secEl.style.display = 'none';
  secEl.innerHTML = '';
  studEl.style.display = 'none';
  studEl.innerHTML = '';

  // Remove all wrappers
  const gradeWrapper = document.getElementById('gradeWrapper');
  const sectionWrapper = document.getElementById('sectionWrapper');
  if (gradeWrapper) gradeWrapper.remove();
  if (sectionWrapper) sectionWrapper.remove();

  // Update breadcrumb
  const breadcrumb = container.querySelector('.breadcrumb');
  if (breadcrumb) {
    breadcrumb.innerHTML = `
      <div class="breadcrumb-item">
        <i class="fas fa-home"></i>
        <span>Home</span>
      </div>
      <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
      <div class="breadcrumb-item">
        <span>${level}</span>
      </div>
      <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
      <div class="breadcrumb-item active">
        <span>${grade}</span>
      </div>
    `;
  }

  // Create section wrapper
  const wrapper = document.createElement('div');
  wrapper.className = 'content-section fade-in';
  wrapper.id = 'sectionWrapper';

  // Section header
  const header = document.createElement('div');
  header.className = 'section-header';
  header.innerHTML = `
    <h3><i class="fas fa-users"></i> Select Section</h3>
    <p>Choose a section to view students</p>
  `;
  wrapper.appendChild(header);

  // Back button
  const backBtn = document.createElement('button');
  backBtn.className = 'back-button';
  backBtn.innerHTML = '<i class="fas fa-arrow-left"></i> Back to Grades';
  backBtn.onclick = () => showGrades(level);
  wrapper.appendChild(backBtn);

  // Section grid
  const sectionGrid = document.createElement('div');
  sectionGrid.className = 'section-grid';

  // Section cards
  Object.keys(categorized[level][grade] || {}).sort().forEach(sec => {
    const card = document.createElement('div');
    card.className = 'section-card fade-in';
    card.innerHTML = `
      <div class="section-card-icon"><i class="fas fa-users"></i></div>
      <div class="section-card-title">${sec}</div>
    `;
    card.onclick = () => showStudents(level, grade, sec);
    sectionGrid.appendChild(card);
  });

  wrapper.appendChild(sectionGrid);
  container.insertBefore(wrapper, secEl);
}

function showStudents(level, grade, sectionOrList) {
  const container = document.querySelector('.container');
  const catEl = document.getElementById('categoryContainer');
  const gradeEl = document.getElementById('gradeContainer');
  const secEl = document.getElementById('sectionContainer');
  const studEl = document.getElementById('studentContainer');

  // Hide everything first
  catEl.style.display = 'none';
  gradeEl.style.display = 'none';
  gradeEl.innerHTML = '';
  secEl.style.display = 'none';
  secEl.innerHTML = '';
  studEl.innerHTML = '';
  studEl.style.display = 'block';

  // Remove all wrappers
  const gradeWrapper = document.getElementById('gradeWrapper');
  const sectionWrapper = document.getElementById('sectionWrapper');
  if (gradeWrapper) gradeWrapper.remove();
  if (sectionWrapper) sectionWrapper.remove();

  let list = [];
  let titleText = '';
  let titleIcon = '';
  let isSearchResult = false;
  
  if (Array.isArray(sectionOrList)) {
    list = sectionOrList; 
    titleText = 'Search Results'; 
    titleIcon = 'fas fa-search';
    isSearchResult = true;
  } else { 
    list = categorized[level][grade][sectionOrList] || []; 
    titleText = `${level} - ${grade} - ${sectionOrList}`; 
    titleIcon = 'fas fa-users';
  }

  // Update breadcrumb (only for non-search results)
  if (!isSearchResult) {
    const breadcrumb = container.querySelector('.breadcrumb');
    if (breadcrumb) {
      breadcrumb.innerHTML = `
        <div class="breadcrumb-item">
          <i class="fas fa-home"></i>
          <span>Home</span>
        </div>
        <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
        <div class="breadcrumb-item">
          <span>${level}</span>
        </div>
        <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
        <div class="breadcrumb-item">
          <span>${grade}</span>
        </div>
        <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
        <div class="breadcrumb-item active">
          <span>${sectionOrList}</span>
        </div>
      `;
    }
  }

  const tableContainer = document.createElement('div');
  tableContainer.className = 'student-table-container fade-in';

  const titleHeader = document.createElement('div');
  titleHeader.className = 'table-header-section';
  titleHeader.innerHTML = `
    <div class="table-title-main">
      <i class="${titleIcon}"></i>
      <span>${titleText}</span>
    </div>
    <div class="student-count-badge">
      <i class="fas fa-users"></i>
      <span>${list.length} Student${list.length !== 1 ? 's' : ''}</span>
    </div>
  `;
  tableContainer.appendChild(titleHeader);

  if (list.length === 0) {
    const noData = document.createElement('div');
    noData.className = 'no-data';
    noData.innerHTML = `
      <i class="fas fa-user-slash"></i>
      <h3>No Students Found</h3>
      <p>There are no students registered in this section yet.</p>
    `;
    tableContainer.appendChild(noData);
  } else {
    const table = document.createElement('table');
    table.className = 'students-table';
    table.innerHTML = `
      <thead>
        <tr>
          <th>Image</th>
          <th>Student ID</th>
          <th>Full Name</th>
          <th>Grade</th>
          <th>Section</th>
          <th>Guardian</th>
          <th>Contact</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    `;
    
    const tbody = table.querySelector('tbody');
    list.forEach(s => {
      const tr = document.createElement('tr');
      const imgUrl = s.student_image 
        ? '<?= base_url("uploads/students/") ?>' + s.student_image 
        : '<?= base_url("assets/images/default.png") ?>';
      
      const middleInitial = s.middle_name ? s.middle_name.charAt(0) + '. ' : '';
      const studentSuffix = s.suffix ? ` ${s.suffix}` : '';
      const fullName = `${(s.first_name || '')} ${middleInitial}${(s.last_name || '')}${studentSuffix}`.trim();

      const gmi = s.guardian_middle_name ? s.guardian_middle_name.charAt(0) + '. ' : '';
      const gsuffix = s.guardian_suffix ? ` ${s.guardian_suffix}` : '';
      const guardianFull = `${(s.guardian_first_name || '')} ${gmi}${(s.guardian_last_name || '')}${gsuffix}`.trim();
      const guardianDisplay = `${guardianFull}${s.guardian_relationship ? ` (${s.guardian_relationship})` : ''}`.trim();
      
      tr.innerHTML = `
        <td><img src="${imgUrl}" class="student-image" alt="Student"></td>
        <td><strong>${s.student_ids || '-'}</strong></td>
        <td><span class="student-name">${fullName}</span></td>
        <td>${s.grade || '-'}</td>
        <td>${s.section || '-'}</td>
        <td>${guardianDisplay || '-'}</td>
        <td>${s.guardian_contact || '-'}</td>
        <td>
          <div class="action-buttons">
            <button class="btn-edit" onclick='openEditModal(${JSON.stringify(s)})'>
              <i class="fas fa-edit"></i> Edit
            </button>
            <a href="<?= site_url('StudentInfo/delete/') ?>${s.student_id}" class="btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">
              <i class="fas fa-trash"></i> Delete
            </a>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });
    
    tableContainer.appendChild(table);
  }

  // Back button
  const buttonWrapper = document.createElement('div');
  buttonWrapper.className = 'button-container';
  const backBtn = document.createElement('button');
  backBtn.className = 'back-button';
  
  // Check if this is "All Students" view or a search result
  if (isSearchResult || level === 'All') {
    backBtn.innerHTML = '<i class="fas fa-arrow-left"></i> Back to Categories';
    backBtn.onclick = () => {
      const catEl = document.getElementById('categoryContainer');
      const gradeEl = document.getElementById('gradeContainer');
      const secEl = document.getElementById('sectionContainer');
      const studEl = document.getElementById('studentContainer');
      
      // Clear search input if it's a search result
      if (isSearchResult) {
        document.getElementById('searchInput').value = '';
      }
      
      // Remove any wrappers and breadcrumbs
      const gradeWrapper = document.getElementById('gradeWrapper');
      const sectionWrapper = document.getElementById('sectionWrapper');
      const breadcrumb = container.querySelector('.breadcrumb');
      if (gradeWrapper) gradeWrapper.remove();
      if (sectionWrapper) sectionWrapper.remove();
      if (breadcrumb) breadcrumb.remove();
      
      // Reset state
      currentView = 'categories';
      lastClickedLevel = '';
      lastStatCard = '';
      
      // Remove active class from all stat cards
      document.querySelectorAll('.stat-card-mini').forEach(card => {
        card.classList.remove('active');
      });
      
      // Show category view
      catEl.style.display = 'grid';
      gradeEl.style.display = 'none';
      secEl.style.display = 'none';
      studEl.style.display = 'none';
    };
  } else {
    backBtn.innerHTML = '<i class="fas fa-arrow-left"></i> Back to Sections';
    backBtn.onclick = () => showSections(level, grade);
  }
  
  buttonWrapper.appendChild(backBtn);
  tableContainer.appendChild(buttonWrapper);

  studEl.appendChild(tableContainer);
}

function showAllStudents() {
  const container = document.querySelector('.container');
  const catEl = document.getElementById('categoryContainer');
  const gradeEl = document.getElementById('gradeContainer');
  const secEl = document.getElementById('sectionContainer');
  const studEl = document.getElementById('studentContainer');

  // Hide category/grade/section views
  catEl.style.display = 'none';
  gradeEl.style.display = 'none';
  secEl.style.display = 'none';

  // Remove any existing wrappers and breadcrumbs
  const gradeWrapper = document.getElementById('gradeWrapper');
  const sectionWrapper = document.getElementById('sectionWrapper');
  const breadcrumb = container.querySelector('.breadcrumb');
  if (gradeWrapper) gradeWrapper.remove();
  if (sectionWrapper) sectionWrapper.remove();
  if (breadcrumb) breadcrumb.remove();

  // Update view state
  currentView = 'allStudents';

  // Show all students
  showStudents('All', 'Levels', studentsData);
}

function filterAllStudents() {
  const input = document.getElementById('searchInput').value.toLowerCase().trim();
  const container = document.querySelector('.container');
  const catEl = document.getElementById('categoryContainer');
  const gradeEl = document.getElementById('gradeContainer');
  const secEl = document.getElementById('sectionContainer');
  const studEl = document.getElementById('studentContainer');

  // Remove any existing wrappers and breadcrumbs
  const gradeWrapper = document.getElementById('gradeWrapper');
  const sectionWrapper = document.getElementById('sectionWrapper');
  const breadcrumb = container.querySelector('.breadcrumb');
  if (gradeWrapper) gradeWrapper.remove();
  if (sectionWrapper) sectionWrapper.remove();
  if (breadcrumb) breadcrumb.remove();

  if (input) {
    catEl.style.display = 'none';
    gradeEl.style.display = 'none';
    secEl.style.display = 'none';
  } else {
    // Reset state when clearing search
    currentView = 'categories';
    lastClickedLevel = '';
    lastStatCard = '';
    
    // Remove active class from all stat cards
    document.querySelectorAll('.stat-card-mini').forEach(card => {
      card.classList.remove('active');
    });
    
    catEl.style.display = 'grid';
    gradeEl.style.display = 'none';
    secEl.style.display = 'none';
    studEl.style.display = 'none';
    return;
  }

  const matched = studentsData.filter(s => {
    const middleInitial = s.middle_name ? (s.middle_name.charAt(0) + '. ') : '';
    const studentSuffix = s.suffix ? (' ' + s.suffix) : '';
    const fullName = `${s.first_name || ''} ${middleInitial}${s.last_name || ''}${studentSuffix}`.trim().toLowerCase();

    const gmi = s.guardian_middle_name ? (s.guardian_middle_name.charAt(0) + '. ') : '';
    const gsuffix = s.guardian_suffix ? (' ' + s.guardian_suffix) : '';
    const guardianFull = `${s.guardian_first_name || ''} ${gmi}${s.guardian_last_name || ''}${gsuffix}`.trim().toLowerCase();

    return (
      fullName.includes(input) ||
      guardianFull.includes(input) ||
      ((s.student_ids || '').toLowerCase().includes(input))
    );
  });

  showStudents('', '', matched);
}

// Modal Functions
let editCameraStream = null;
let currentEditStudent = null;

function openEditModal(student) {
  // Store student data for later use
  currentEditStudent = student;
  
  // Populate form fields
  document.getElementById('edit_student_id').value = student.student_id || '';
  document.getElementById('edit_first_name').value = student.first_name || '';
  document.getElementById('edit_middle_name').value = student.middle_name || '';
  document.getElementById('edit_last_name').value = student.last_name || '';
  document.getElementById('edit_suffix').value = student.suffix || '';
  document.getElementById('edit_rfid_code').value = student.rfid_code || '';
  document.getElementById('edit_school_year').value = student.school_year || '';
  document.getElementById('edit_guardian_first_name').value = student.guardian_first_name || '';
  document.getElementById('edit_guardian_middle_name').value = student.guardian_middle_name || '';
  document.getElementById('edit_guardian_last_name').value = student.guardian_last_name || '';
  document.getElementById('edit_guardian_suffix').value = student.guardian_suffix || '';
  document.getElementById('edit_guardian_contact').value = student.guardian_contact || '';
  
  // Set guardian relationship if available
  if (student.guardian_relationship) {
    document.getElementById('edit_guardian_relationship').value = student.guardian_relationship || '';
  }
  
  // Set grade level and populate dropdowns
  document.getElementById('edit_grade_level').value = student.grade_level || '';
  updateEditGrades();
  
  // Set grade and populate sections
  setTimeout(() => {
    document.getElementById('edit_grade').value = student.grade || '';
    updateEditSections();
    
    // Set section after sections are loaded
    setTimeout(() => {
      document.getElementById('edit_section').value = student.section || '';
    }, 50);
  }, 50);
  
  // Show student photo if available
  const previewImg = document.getElementById('edit_preview_image');
  const placeholder = document.getElementById('edit_preview_placeholder');
  
  if (student.student_image && student.student_image !== '' && student.student_image !== 'null') {
    const imageUrl = '<?= base_url("uploads/students/") ?>' + student.student_image;
    previewImg.src = imageUrl;
    previewImg.style.display = 'block';
    placeholder.style.display = 'none';
  } else {
    previewImg.style.display = 'none';
    placeholder.style.display = 'flex';
  }
  
  // Clear hidden image data
  document.getElementById('edit_student_image_data').value = '';
  
  // Show modal
  const modal = document.getElementById('editStudentModal');
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';
}

// Update grades based on grade level
function updateEditGrades() {
  const gradeLevel = document.getElementById('edit_grade_level').value;
  const gradeSelect = document.getElementById('edit_grade');
  const sectionSelect = document.getElementById('edit_section');
  
  // Clear current options
  gradeSelect.innerHTML = '<option value="">Select Grade</option>';
  sectionSelect.innerHTML = '<option value="">Select Section</option>';
  
  if (!gradeLevel) return;
  
  let grades = [];
  
  if (gradeLevel === 'Elementary') {
    grades = ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'];
  } else if (gradeLevel === 'Junior High School') {
    grades = ['Grade 7', 'Grade 8', 'Grade 9', 'Grade 10'];
  } else if (gradeLevel === 'Senior High School') {
    grades = ['Grade 11', 'Grade 12'];
  }
  
  // Populate grade dropdown
  grades.forEach(grade => {
    const option = document.createElement('option');
    option.value = grade;
    option.textContent = grade;
    gradeSelect.appendChild(option);
  });
}

// Update sections based on grade level and grade
function updateEditSections() {
  const gradeLevel = document.getElementById('edit_grade_level').value;
  const grade = document.getElementById('edit_grade').value;
  const sectionSelect = document.getElementById('edit_section');
  
  // Clear current options
  sectionSelect.innerHTML = '<option value="">Select Section</option>';
  
  if (!gradeLevel || !grade) return;
  
  // Define sections based on grade level
  let allowedSections = [];
  
  if (gradeLevel === 'Elementary') {
    allowedSections = ['Section A', 'Section B', 'Section C'];
  } else if (gradeLevel === 'Junior High School') {
    allowedSections = ['Section D', 'Section E', 'Section F'];
  } else if (gradeLevel === 'Senior High School') {
    allowedSections = ['Section G', 'Section H', 'Section I'];
  }
  
  // Get registered sections for this grade level from database
  const registeredSections = new Set();
  
  studentsData.forEach(student => {
    if (student.grade_level === gradeLevel && student.section) {
      registeredSections.add(student.section);
    }
  });
  
  // Combine allowed sections with registered sections (to include any existing data)
  const sectionsSet = new Set([...allowedSections, ...registeredSections]);
  
  // Filter to only show sections that belong to this grade level
  const filteredSections = Array.from(sectionsSet).filter(section => {
    return allowedSections.includes(section);
  });
  
  // Sort alphabetically
  const sortedSections = filteredSections.sort((a, b) => {
    const letterA = a.replace('Section ', '');
    const letterB = b.replace('Section ', '');
    return letterA.localeCompare(letterB);
  });
  
  // Populate section dropdown
  sortedSections.forEach(section => {
    const option = document.createElement('option');
    option.value = section;
    option.textContent = section;
    sectionSelect.appendChild(option);
  });
}

function closeEditModal() {
  const modal = document.getElementById('editStudentModal');
  modal.style.display = 'none';
  document.body.style.overflow = 'auto';
  
  // Stop camera if running
  if (editCameraStream) {
    stopEditCamera();
  }
}

// ==================== CREATE STUDENT MODAL FUNCTIONS ====================

let createCameraStream = null;

function openCreateModal() {
  const modal = document.getElementById('createStudentModal');
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';
  
  // Reset form
  document.getElementById('createStudentForm').reset();
  
  // Reset photo preview
  const previewImg = document.getElementById('create_preview_image');
  previewImg.src = '<?= base_url("uploads/students/default-avatar.png"); ?>';
  
  // Hide camera controls
  document.getElementById('create_camera_controls').style.display = 'none';
  document.getElementById('create_video').style.display = 'none';
  document.getElementById('create_canvas').style.display = 'none';
  previewImg.style.display = 'block';
}

function closeCreateModal() {
  const modal = document.getElementById('createStudentModal');
  modal.style.display = 'none';
  document.body.style.overflow = 'auto';
  
  // Stop camera if running
  if (createCameraStream) {
    stopCreateCamera();
  }
}

// Camera Functions for Create Modal
function startCreateCamera() {
  const video = document.getElementById('create_video');
  const previewImg = document.getElementById('create_preview_image');
  const cameraControls = document.getElementById('create_camera_controls');
  
  navigator.mediaDevices.getUserMedia({ 
    video: { 
      width: { ideal: 1280 },
      height: { ideal: 720 },
      facingMode: 'user'
    } 
  })
  .then(stream => {
    createCameraStream = stream;
    video.srcObject = stream;
    video.style.display = 'block';
    previewImg.style.display = 'none';
    cameraControls.style.display = 'flex';
  })
  .catch(err => {
    console.error('Error accessing camera:', err);
    alert('Unable to access camera. Please check permissions.');
  });
}

function stopCreateCamera() {
  if (createCameraStream) {
    createCameraStream.getTracks().forEach(track => track.stop());
    createCameraStream = null;
  }
  
  const video = document.getElementById('create_video');
  const previewImg = document.getElementById('create_preview_image');
  const cameraControls = document.getElementById('create_camera_controls');
  
  video.style.display = 'none';
  previewImg.style.display = 'block';
  cameraControls.style.display = 'none';
}

function captureCreatePhoto() {
  const video = document.getElementById('create_video');
  const canvas = document.getElementById('create_canvas');
  const previewImg = document.getElementById('create_preview_image');
  const capturedImageInput = document.getElementById('create_captured_image');
  
  // Set canvas size to match video
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  
  // Draw video frame to canvas
  const context = canvas.getContext('2d');
  context.drawImage(video, 0, 0, canvas.width, canvas.height);
  
  // Convert canvas to data URL
  const imageDataUrl = canvas.toDataURL('image/jpeg', 0.9);
  
  // Set preview image
  previewImg.src = imageDataUrl;
  
  // Store in hidden input
  capturedImageInput.value = imageDataUrl;
  
  // Stop camera and show preview
  stopCreateCamera();
}

// Update Grades for Create Modal - EXACT MATCH sa original
function updateCreateGrades() {
  const gradeLevel = document.getElementById('create_grade_level').value;
  const gradeSelect = document.getElementById('create_grade');
  const sectionSelect = document.getElementById('create_section');
  
  // Clear current options
  gradeSelect.innerHTML = '<option value="">Select Grade</option>';
  sectionSelect.innerHTML = '<option value="">Select Section</option>';
  
  if (!gradeLevel) return;
  
  const gradeOptions = {
    "Elementary": ["Grade 1", "Grade 2", "Grade 3", "Grade 4", "Grade 5", "Grade 6"],
    "Junior High School": ["Grade 7", "Grade 8", "Grade 9", "Grade 10"],
    "Senior High School": ["Grade 11", "Grade 12"]
  };
  
  const grades = gradeOptions[gradeLevel] || [];
  
  // Populate grade dropdown
  grades.forEach(grade => {
    const option = document.createElement('option');
    option.value = grade;
    option.textContent = grade;
    gradeSelect.appendChild(option);
  });
}

// Update Sections for Create Modal - EXACT MATCH sa original
function updateCreateSections() {
  const gradeLevel = document.getElementById('create_grade_level').value;
  const sectionSelect = document.getElementById('create_section');
  
  // Clear current options
  sectionSelect.innerHTML = '<option value="">Select Section</option>';
  
  if (!gradeLevel) return;
  
  const sectionOptions = {
    "Elementary": ["Section A", "Section B", "Section C"],
    "Junior High School": ["Section D", "Section E", "Section F"],
    "Senior High School": ["Section G", "Section H", "Section I"]
  };
  
  const sections = sectionOptions[gradeLevel] || [];
  
  // Populate section dropdown
  sections.forEach(section => {
    const option = document.createElement('option');
    option.value = section;
    option.textContent = section;
    sectionSelect.appendChild(option);
  });
}

// Camera Button Event Listeners for Create Modal
document.addEventListener('DOMContentLoaded', function() {
  // Create Modal Camera Events
  const btnCreateCamera = document.getElementById('btn_create_camera');
  const btnCreateCapture = document.getElementById('btn_create_capture');
  const btnCreateCancel = document.getElementById('btn_create_cancel');
  
  if (btnCreateCamera) {
    btnCreateCamera.addEventListener('click', startCreateCamera);
  }
  
  if (btnCreateCapture) {
    btnCreateCapture.addEventListener('click', captureCreatePhoto);
  }
  
  if (btnCreateCancel) {
    btnCreateCancel.addEventListener('click', stopCreateCamera);
  }
  
  // Real-time validation for create modal with visual feedback
  const createInputs = document.querySelectorAll('#createStudentForm input[type="text"], #createStudentForm select');
  
  createInputs.forEach(input => {
    // Input event for real-time validation and filtering
    input.addEventListener('input', () => {
      validateCreateFieldInRealTime(input);
    });
    
    // Change event for selects
    if (input.tagName === 'SELECT') {
      input.addEventListener('change', () => {
        validateCreateFieldInRealTime(input);
      });
    }
    
    // Blur event for final validation
    input.addEventListener('blur', () => {
      validateCreateFieldInRealTime(input, true);
    });
  });
});

// Check for duplicate Student ID or RFID Code in real-time
let duplicateCheckTimeout = {};
function checkDuplicate(type, value, field, errorEl) {
  // Clear previous timeout
  if (duplicateCheckTimeout[field.id]) {
    clearTimeout(duplicateCheckTimeout[field.id]);
  }
  
  // Debounce: Wait 500ms after user stops typing
  duplicateCheckTimeout[field.id] = setTimeout(() => {
    fetch('<?= site_url("StudentInfo/check_duplicate") ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: `type=${type}&value=${encodeURIComponent(value)}`
    })
    .then(response => response.json())
    .then(data => {
      if (data.exists) {
        field.classList.add('error-field');
        field.classList.remove('valid-field');
        if (errorEl) {
          errorEl.textContent = data.message;
          errorEl.style.display = 'block';
          errorEl.style.color = '#e74c3c';
        }
      } else {
        field.classList.remove('error-field');
        if (field.value && field.checkValidity()) {
          field.classList.add('valid-field');
        }
        if (errorEl) {
          errorEl.style.display = 'none';
        }
      }
    })
    .catch(error => {
      console.error('Error checking duplicate:', error);
    });
  }, 500);
}

// Real-time field validation with input filtering and visual feedback
function validateCreateFieldInRealTime(field, isFinalValidation = false) {
  const value = field.value ? field.value.trim() : '';
  let isValid = true;
  let errorMessage = '';
  
  // Remove previous styling
  field.classList.remove('error-field', 'valid-field');
  
  // Get error container
  let errorEl = document.getElementById(field.id + '_error');
  if (!errorEl) {
    errorEl = document.getElementById('create_' + field.name + '_error');
  }
  
  // Validate based on field type
  if (field.hasAttribute('required') && !value) {
    if (isFinalValidation) {
      isValid = false;
      errorMessage = 'This field is required.';
    }
    } else if (value) {
    // Field-specific validation with input filtering
    if (field.name === 'student_ids') {
      // Only allow digits, max 4
      const filtered = value.replace(/\D/g, '').slice(0, 4);
      if (field.value !== filtered) {
        field.value = filtered;
      }
      if (!/^\d{4}$/.test(filtered) && isFinalValidation) {
        isValid = false;
        errorMessage = 'Student ID must be exactly 4 digits.';
      } else if (/^\d{4}$/.test(filtered)) {
        // Check for duplicate Student ID in real-time
        checkDuplicate('student_id', filtered, field, errorEl);
      }
    } else if (field.name === 'rfid_code') {
      // Only allow numbers, max 20
      const filtered = value.replace(/\D/g, '').slice(0, 20);
      if (field.value !== filtered) {
        field.value = filtered;
      }
      if (filtered.length < 3 && isFinalValidation) {
        isValid = false;
        errorMessage = 'RFID Code must be at least 3 digits.';
      } else if (filtered.length >= 3) {
        // Check for duplicate RFID Code in real-time
        checkDuplicate('rfid_code', filtered, field, errorEl);
      }
    } else if (field.name === 'first_name' || field.name === 'middle_name' || field.name === 'last_name' || field.name === 'guardian_first_name' || field.name === 'guardian_middle_name' || field.name === 'guardian_last_name') {
      // Only allow letters and spaces
      const filtered = value.replace(/[^A-Za-z\s]/g, '').slice(0, 50);
      if (field.value !== filtered) {
        field.value = filtered;
      }
      if (!/^[A-Za-z\s]+$/.test(filtered)) {
        isValid = false;
        errorMessage = 'Only letters and spaces allowed.';
      }
    } else if (field.name === 'guardian_contact') {
      // Only allow digits, max 11, must start with 09
      const filtered = value.replace(/[^0-9]/g, '').slice(0, 11);
      if (field.value !== filtered) {
        field.value = filtered;
      }
      if (!/^09\d{9}$/.test(filtered) && isFinalValidation) {
        isValid = false;
        errorMessage = 'Must start with 09 and be exactly 11 digits.';
      } else if (filtered.length > 0 && !filtered.startsWith('09')) {
        isValid = false;
        errorMessage = 'Contact number must start with 09.';
      }
    }
  }
  
  // Apply visual feedback
  if (!isValid) {
    field.classList.add('error-field');
    if (errorEl && errorMessage) {
      errorEl.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${errorMessage}`;
      errorEl.style.display = 'flex';
    }
  } else if (value && field.hasAttribute('required')) {
    field.classList.add('valid-field');
    if (errorEl) {
      errorEl.style.display = 'none';
    }
  } else {
    if (errorEl) {
      errorEl.style.display = 'none';
    }
  }
}

// Validation function for Create Form
function validateCreateForm() {
  clearCreateErrorStyling();
  
  let isValid = true;
  
  // Validate photo capture (CRITICAL - must have photo)
  const capturedImageInput = document.getElementById('create_captured_image');
  if (!capturedImageInput || !capturedImageInput.value) {
    alert('⚠️ Please capture a student photo before submitting!');
    isValid = false;
  }
  
  // Validate required fields
  const requiredFields = document.querySelectorAll('#createStudentForm input[required], #createStudentForm select[required]');
  requiredFields.forEach(field => {
    const value = field.value ? field.value.trim() : '';
    
    if (!value) {
      showCreateFieldError(field, 'This field is required.');
      isValid = false;
    } else if (field.type === 'text') {
      // Specific validations for text fields
      if (field.name === 'student_ids') {
        if (!/^\d{4}$/.test(value)) {
          showCreateFieldError(field, 'Student ID must be exactly 4 digits.');
          isValid = false;
        }
      } else if (field.name === 'rfid_code') {
        if (!/^\d{3,20}$/.test(value)) {
          showCreateFieldError(field, 'RFID Code must be 3-20 digits, numbers only.');
          isValid = false;
        }
      } else if (field.name === 'guardian_contact') {
        if (!/^09\d{9}$/.test(value)) {
          showCreateFieldError(field, 'Guardian Contact must start with 09 and be exactly 11 digits.');
          isValid = false;
        }
      } else if (field.name === 'first_name' || field.name === 'middle_name' || field.name === 'last_name' || field.name === 'guardian_first_name' || field.name === 'guardian_middle_name' || field.name === 'guardian_last_name') {
        if (!/^[A-Za-z\s]+$/.test(value)) {
          showCreateFieldError(field, 'This field must contain letters only.');
          isValid = false;
        }
      }
    }
  });
  
  // Validate academic information
  const gradeLevel = document.getElementById('create_grade_level').value;
  const grade = document.getElementById('create_grade').value;
  const section = document.getElementById('create_section').value;
  
  if (gradeLevel && !grade) {
    showCreateFieldError(document.getElementById('create_grade'), 'Please select a Grade.');
    isValid = false;
  }
  
  if (gradeLevel && !section) {
    showCreateFieldError(document.getElementById('create_section'), 'Please select a Section.');
    isValid = false;
  }
  
  // Scroll to first error if validation failed
  if (!isValid) {
    const firstError = document.querySelector('#createStudentForm .error-field');
    if (firstError) {
      firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
      firstError.focus();
    }
  }
  
  return isValid;
}

function showCreateFieldError(field, message) {
  field.classList.add('error-field');
  
  // Get error container using field ID instead of name
  const errorContainer = document.getElementById(field.id + '_error');
  if (errorContainer) {
    errorContainer.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
    errorContainer.style.display = 'flex';
  } else {
    // Fallback: try using field name
    const errorByName = document.getElementById('create_' + field.name + '_error');
    if (errorByName) {
      errorByName.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
      errorByName.style.display = 'flex';
    }
  }
}

function clearCreateErrorStyling() {
  document.querySelectorAll('#createStudentForm .error-field').forEach(field => {
    field.classList.remove('error-field');
  });
  
  const errorContainers = [
    'create_student_ids_error', 'create_rfid_code_error', 'create_first_name_error', 
    'create_middle_name_error', 'create_last_name_error', 'create_suffix_error',
    'create_guardian_first_name_error', 'create_guardian_middle_name_error', 'create_guardian_last_name_error', 'create_guardian_relationship_error',
    'create_guardian_suffix_error', 'create_guardian_contact_error'
  ];
  
  errorContainers.forEach(containerId => {
    const container = document.getElementById(containerId);
    if (container) {
      container.style.display = 'none';
    }
  });
}

// Camera Functions
function startEditCamera() {
  const cameraModal = document.getElementById('editCameraModal');
  const video = document.getElementById('editCameraVideo');
  
  navigator.mediaDevices.getUserMedia({ 
    video: { 
      width: { ideal: 640 },
      height: { ideal: 480 },
      facingMode: 'user'
    } 
  })
  .then(stream => {
    editCameraStream = stream;
    video.srcObject = stream;
    cameraModal.style.display = 'flex';
  })
  .catch(err => {
    console.error('Camera error:', err);
    alert('Unable to access camera. Please check permissions.');
  });
}

function stopEditCamera() {
  if (editCameraStream) {
    editCameraStream.getTracks().forEach(track => track.stop());
    editCameraStream = null;
  }
  
  const cameraModal = document.getElementById('editCameraModal');
  const video = document.getElementById('editCameraVideo');
  
  video.srcObject = null;
  cameraModal.style.display = 'none';
}

function captureEditPhoto() {
  const video = document.getElementById('editCameraVideo');
  const canvas = document.getElementById('editCameraCanvas');
  const previewImg = document.getElementById('edit_preview_image');
  const placeholder = document.getElementById('edit_preview_placeholder');
  const hiddenInput = document.getElementById('edit_student_image_data');
  
  // Set canvas size to video size
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  
  // Draw video frame to canvas
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0);
  
  // Get image data
  const imageData = canvas.toDataURL('image/png');
  
  // Update preview
  previewImg.src = imageData;
  previewImg.style.display = 'block';
  placeholder.style.display = 'none';
  
  // Store in hidden input
  hiddenInput.value = imageData;
  
  // Stop camera
  stopEditCamera();
}

// Close on overlay click
document.addEventListener('DOMContentLoaded', function() {
  const overlay = document.querySelector('.modal-edit-overlay');
  if (overlay) {
    overlay.addEventListener('click', closeEditModal);
  }
  
  // Close on Escape key
  document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('editStudentModal');
    if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
      closeEditModal();
    }
  });
});

// Mark Graduates Modal Functions
function openMarkGraduatesModal() {
  const modal = document.getElementById('markGraduatesModal');
  if (modal) {
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
    
    // Reload iframe to ensure fresh data
    const iframe = document.getElementById('markGraduatesIframe');
    if (iframe) {
      iframe.src = iframe.src;
    }
  }
}

function closeMarkGraduatesModal() {
  const modal = document.getElementById('markGraduatesModal');
  if (modal) {
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
  }
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('markGraduatesModal');
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === modal || e.target.classList.contains('modal-mark-graduates-overlay')) {
        closeMarkGraduatesModal();
      }
    });
  }
  
  // Listen for messages from iframe to close modal (e.g., after successful mark)
  window.addEventListener('message', function(event) {
    if (event.data === 'closeMarkGraduatesModal') {
      closeMarkGraduatesModal();
      // Reload page to refresh student data
      location.reload();
    }
  });
});
</script>

<!-- Mark Graduates Modal -->
<div class="modal-mark-graduates" id="markGraduatesModal">
  <div class="modal-mark-graduates-overlay"></div>
  <div class="modal-mark-graduates-container">
    <div class="modal-mark-graduates-header">
      <div class="modal-mark-graduates-title">
        <div class="modal-mark-graduates-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <div>
          <h2>Mark Graduates</h2>
          <p style="margin: 0.25rem 0 0 0; font-size: 0.875rem; opacity: 0.9;">Mark students as graduated and archive their logs</p>
        </div>
      </div>
      <button class="modal-mark-graduates-close" onclick="closeMarkGraduatesModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <div class="modal-mark-graduates-body">
      <iframe id="markGraduatesIframe" class="modal-mark-graduates-iframe" src="<?= site_url('MarkGraduates') ?>"></iframe>
    </div>
  </div>
</div>

<!-- Register Visitor Modal -->
<div class="modal" id="registerVisitorModal" style="display: none;">
  <div class="modal-content" style="max-width: 450px;">
    <div class="modal-header" style="background: #2E6B3D; color: white; padding: 1.5rem; border-radius: 8px 8px 0 0; position: relative;">
      <h2 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-user-tag"></i> Register Visitor
      </h2>
      <span class="close" onclick="closeRegisterVisitorModal()" style="color: white; font-size: 1.5rem; font-weight: bold; cursor: pointer; position: absolute; right: 1.5rem; top: 1.5rem;">&times;</span>
    </div>
    <div class="modal-body" style="padding: 1.5rem;">
      <form id="visitorRegisterForm" onsubmit="return false;">
        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--gray-700);">
            RFID Code <span style="color: red;">*</span>
          </label>
          <input type="text" id="visitor_rfid_code" name="visitor_rfid_code" 
                 style="width: 100%; padding: 0.75rem; border: 2px solid var(--gray-300); border-radius: 6px; font-size: 1rem;"
                 placeholder="Scan or enter RFID code" maxlength="20" autofocus
                 oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                 onkeydown="if(event.key === 'Enter') { event.preventDefault(); return false; }">
          <small style="color: var(--gray-600); font-size: 0.875rem; display: block; margin-top: 0.25rem;">
            <i class="fas fa-info-circle"></i> Numbers only. This RFID will be registered for visitor access.
          </small>
        </div>
        
        <div id="visitorRegisterMessage" style="margin-bottom: 1rem; padding: 0.75rem; border-radius: 6px; display: none; min-height: 0;"></div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
          <button type="button" onclick="closeRegisterVisitorModal()" 
                  style="flex: 1; padding: 0.75rem; background: var(--gray-300); color: var(--gray-700); border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
            Cancel
          </button>
          <button type="button" id="registerVisitorRFIDBtn" onclick="registerVisitorRFIDClick()"
                  style="flex: 1; padding: 0.75rem; background: #2E6B3D; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-save"></i> Register
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  .modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    animation: fadeIn 0.3s;
  }
  
  .modal-content {
    background-color: white;
    margin: 5% auto;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    animation: slideDown 0.3s;
  }
  
  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  
  @keyframes slideDown {
    from {
      transform: translateY(-50px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }
  
  .close:hover,
  .close:focus {
    opacity: 0.7;
  }
</style>

<script>
// Register Visitor Modal Functions
function openRegisterVisitorModal() {
  document.getElementById('registerVisitorModal').style.display = 'block';
  document.body.style.overflow = 'hidden';
  // Clear form and error messages
  document.getElementById('visitorRegisterForm').reset();
  const messageDiv = document.getElementById('visitorRegisterMessage');
  messageDiv.style.display = 'none';
  messageDiv.textContent = '';
  messageDiv.innerHTML = '';
  // Focus on input
  setTimeout(() => {
    document.getElementById('visitor_rfid_code').focus();
  }, 100);
}

function closeRegisterVisitorModal() {
  document.getElementById('registerVisitorModal').style.display = 'none';
  document.body.style.overflow = 'auto';
  // Clear form and error messages
  document.getElementById('visitorRegisterForm').reset();
  const messageDiv = document.getElementById('visitorRegisterMessage');
  messageDiv.style.display = 'none';
  messageDiv.textContent = '';
  messageDiv.innerHTML = '';
  
  // Reset button state
  const registerBtn = document.getElementById('registerVisitorRFIDBtn');
  if (registerBtn) {
    registerBtn.disabled = false;
    registerBtn.innerHTML = '<i class="fas fa-save"></i> Register';
  }
}

// Register Visitor with RFID only
function registerVisitorRFIDClick() {
  const rfidInput = document.getElementById('visitor_rfid_code');
  // Get value and remove all whitespace (spaces, tabs, newlines)
  let rfidCode = rfidInput.value.replace(/\s+/g, '').trim();
  
  // Clear any previous error messages first
  const messageDiv = document.getElementById('visitorRegisterMessage');
  messageDiv.style.display = 'none';
  messageDiv.textContent = '';
  messageDiv.innerHTML = '';
  
  // Update the input field value (remove any spaces that were entered)
  if (rfidInput.value !== rfidCode) {
    rfidInput.value = rfidCode;
  }
  
  // Check if RFID code is empty after removing whitespace
  if (!rfidCode || rfidCode.length === 0) {
    showVisitorRegisterMessage('Please enter an RFID code.', 'error');
    rfidInput.focus();
    return;
  }
  
  // Validate RFID code (numbers only, no spaces, no special characters)
  // Allow leading zeros (like 0037956354)
  if (!/^\d+$/.test(rfidCode)) {
    showVisitorRegisterMessage('RFID code must contain numbers only (no spaces or special characters).', 'error');
    rfidInput.focus();
    return;
  }
  
  // Show loading state
  const submitBtn = document.getElementById('registerVisitorRFIDBtn');
  if (!submitBtn) {
    showVisitorRegisterMessage('Form button not found. Please refresh the page.', 'error');
    return;
  }
  const originalText = submitBtn.innerHTML;
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
  
  // Send AJAX request - only RFID code needed
  fetch('<?= site_url("Dashboard/register_visitor_rfid") ?>', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: JSON.stringify({
      visitor_rfid: rfidCode
    })
  })
  .then(async response => {
    const text = await response.text();
    if (!response.ok) {
      let errorMsg = `HTTP error! status: ${response.status}`;
      try {
        const json = JSON.parse(text);
        errorMsg = json.error || errorMsg;
      } catch (e) {
        console.error('Response text:', text);
        errorMsg = text || errorMsg;
      }
      throw new Error(errorMsg);
    }
    return JSON.parse(text);
  })
  .then(data => {
    console.log('Response data:', data);
    if (data.success) {
      showVisitorRegisterMessage(data.message || 'Visitor RFID registered successfully!', 'success');
      setTimeout(() => {
        closeRegisterVisitorModal();
      }, 1500);
    } else {
      showVisitorRegisterMessage(data.error || 'Failed to register visitor RFID. Please try again.', 'error');
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showVisitorRegisterMessage('An error occurred: ' + error.message, 'error');
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalText;
  });
}

function showVisitorRegisterMessage(message, type) {
  const messageDiv = document.getElementById('visitorRegisterMessage');
  if (!messageDiv) return;
  
  messageDiv.textContent = message;
  messageDiv.innerHTML = message; // Clear any previous HTML
  messageDiv.style.display = 'block';
  messageDiv.style.background = type === 'success' ? '#d1fae5' : '#fee2e2';
  messageDiv.style.color = type === 'success' ? '#065f46' : '#991b1b';
  messageDiv.style.border = `2px solid ${type === 'success' ? '#6ee7b7' : '#fca5a5'}`;
  messageDiv.style.padding = '0.75rem';
  messageDiv.style.borderRadius = '6px';
  messageDiv.style.marginBottom = '1rem';
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('registerVisitorModal');
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === modal) {
        closeRegisterVisitorModal();
      }
    });
  }
});
</script>

</body>
</html>
