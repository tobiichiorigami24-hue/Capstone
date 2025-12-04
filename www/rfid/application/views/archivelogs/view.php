<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Archive - RFID System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-green: #2E6B3D;
      --white: #ffffff;
      --gray-50: #f9fafb;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-600: #4b5563;
      --gray-800: #1f2937;
      --accent-blue: #3b82f6;
      --accent-red: #ef4444;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background: rgb(207, 250, 180);
      color: var(--gray-800);
      line-height: 1.6;
      min-height: 100vh;
    }
    .container { max-width: 1400px; margin: 0 auto; padding: 1rem; }
    .page-header {
      background: var(--white);
      padding: 1.5rem 2rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .page-header h1 {
      color: var(--primary-green);
      font-size: 1.75rem;
      margin-bottom: 0.5rem;
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .stat-card {
      background: var(--white);
      padding: 1.5rem;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-left: 4px solid var(--primary-green);
    }
    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      color: var(--primary-green);
    }
    .stat-label {
      color: var(--gray-600);
      font-size: 0.9rem;
      margin-top: 0.5rem;
    }
    .filters-bar {
      background: var(--white);
      padding: 1.25rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      align-items: center;
    }
    .filter-group {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .filter-group label {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--gray-600);
    }
    .filter-group input,
    .filter-group select {
      padding: 0.5rem 0.75rem;
      border: 2px solid var(--gray-200);
      border-radius: 8px;
      font-size: 0.9rem;
    }
    .logs-table-container {
      background: var(--white);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th {
      background: var(--gray-50);
      padding: 0.75rem;
      text-align: left;
      font-weight: 600;
      color: var(--gray-800);
      border-bottom: 2px solid var(--gray-200);
      font-size: 0.85rem;
      text-transform: uppercase;
    }
    td {
      padding: 1rem 0.75rem;
      border-bottom: 1px solid var(--gray-100);
    }
    tr:hover {
      background: var(--gray-50);
    }
    .log-type-badge {
      padding: 0.4rem 0.75rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }
    .log-type-entry {
      background: #dbeafe;
      color: var(--accent-blue);
    }
    .log-type-exit {
      background: #fee2e2;
      color: var(--accent-red);
    }
    .student-info {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .student-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
    }
    .btn {
      padding: 0.5rem 1rem;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.3s;
    }
    .btn-primary {
      background: var(--primary-green);
      color: var(--white);
    }
    .btn-primary:hover {
      background: #245230;
    }
    .btn-secondary {
      background: var(--gray-200);
      color: var(--gray-800);
    }
    .alert {
      padding: 1rem 1.5rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
    }
    .alert-success {
      background: #d1fae5;
      color: #065f46;
    }
    .alert-error {
      background: #fee2e2;
      color: #991b1b;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
      <h1><i class="fas fa-archive"></i> Archived Logs - <?= htmlspecialchars($grade_level ?? 'All') ?> (<?= $graduation_year ?>)</h1>
      <a href="<?= site_url('ArchiveLogs') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Archives
      </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-value"><?= $total_logs ?? 0 ?></div>
        <div class="stat-label">Total Logs</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $total_entry_logs ?? 0 ?></div>
        <div class="stat-label">Entry Logs</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $total_exit_logs ?? 0 ?></div>
        <div class="stat-label">Exit Logs</div>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-bar">
      <form method="get" action="<?= site_url('ArchiveLogs/view') ?>" style="display: flex; gap: 1rem; flex-wrap: wrap; width: 100%;">
        <input type="hidden" name="year" value="<?= htmlspecialchars($graduation_year) ?>">
        <input type="hidden" name="level" value="<?= htmlspecialchars($grade_level ?? '') ?>">
        
        <div class="filter-group">
          <label>Search Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($filters['name'] ?? '') ?>" placeholder="Student name...">
        </div>
        <div class="filter-group">
          <label>Grade</label>
          <select name="grade">
            <option value="">All Grades</option>
            <?php if (!empty($available_grades)): ?>
              <?php foreach ($available_grades as $grade): ?>
                <option value="<?= htmlspecialchars($grade) ?>" <?= ($filters['grade'] ?? '') === $grade ? 'selected' : '' ?>>
                  <?= htmlspecialchars($grade) ?>
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
        <div class="filter-group">
          <label>Section</label>
          <select name="section">
            <option value="">All Sections</option>
            <?php if (!empty($available_sections)): ?>
              <?php foreach ($available_sections as $section): ?>
                <option value="<?= htmlspecialchars($section) ?>" <?= ($filters['section'] ?? '') === $section ? 'selected' : '' ?>>
                  <?= htmlspecialchars($section) ?>
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
        <div class="filter-group">
          <label>Date</label>
          <input type="date" name="date" value="<?= htmlspecialchars($filters['date'] ?? '') ?>">
        </div>
        <div class="filter-group">
          <label>Log Type</label>
          <select name="log_type">
            <option value="all" <?= ($filters['log_type'] ?? 'all') === 'all' ? 'selected' : '' ?>>All</option>
            <option value="entry" <?= ($filters['log_type'] ?? '') === 'entry' ? 'selected' : '' ?>>Entry</option>
            <option value="exit" <?= ($filters['log_type'] ?? '') === 'exit' ? 'selected' : '' ?>>Exit</option>
          </select>
        </div>
        <div class="filter-group" style="align-self: flex-end;">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Apply Filters
          </button>
        </div>
      </form>
    </div>

    <!-- Logs Table -->
    <div class="logs-table-container">
      <?php if (!empty($logs)): ?>
        <table>
          <thead>
            <tr>
              <th>Log Type</th>
              <th>Student</th>
              <th>Student ID</th>
              <th>Grade & Section</th>
              <th>Date & Time</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($logs as $log): ?>
              <tr>
                <td>
                  <span class="log-type-badge log-type-<?= $log->log_type ?>">
                    <i class="fas fa-sign-<?= $log->log_type === 'entry' ? 'in' : 'out' ?>-alt"></i>
                    <?= ucfirst($log->log_type) ?>
                  </span>
                </td>
                <td>
                  <div class="student-info">
                    <img src="<?= $log->student_image ?>" alt="Photo" class="student-avatar"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
                    <div>
                      <strong><?= htmlspecialchars($log->full_name) ?></strong>
                      <div style="font-size: 0.8rem; color: var(--gray-600);"><?= htmlspecialchars($log->grade_level) ?></div>
                    </div>
                  </div>
                </td>
                <td><?= htmlspecialchars($log->student_ids) ?></td>
                <td><?= htmlspecialchars($log->grade_section) ?></td>
                <td>
                  <div><?= htmlspecialchars($log->formatted_time) ?></div>
                  <div style="font-size: 0.8rem; color: var(--gray-600);"><?= htmlspecialchars($log->time_ago) ?></div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
          <div style="margin-top: 1.5rem; text-align: center;">
            <p style="color: var(--gray-600); margin-bottom: 1rem;">
              Page <?= $current_page ?> of <?= $total_pages ?>
            </p>
            <div style="display: flex; gap: 0.5rem; justify-content: center;">
              <?php if ($current_page > 1): ?>
                <a href="?year=<?= urlencode($graduation_year) ?>&level=<?= urlencode($grade_level ?? '') ?>&page=<?= $current_page - 1 ?>" class="btn btn-secondary">
                  <i class="fas fa-chevron-left"></i> Previous
                </a>
              <?php endif; ?>
              <?php if ($current_page < $total_pages): ?>
                <a href="?year=<?= urlencode($graduation_year) ?>&level=<?= urlencode($grade_level ?? '') ?>&page=<?= $current_page + 1 ?>" class="btn btn-secondary">
                  Next <i class="fas fa-chevron-right"></i>
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: var(--gray-600);">
          <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem;"></i>
          <h3>No archived logs found</h3>
          <p>No logs match the selected criteria.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>



