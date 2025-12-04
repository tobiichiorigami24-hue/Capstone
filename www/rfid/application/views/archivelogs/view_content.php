<?php if (!empty($logs)): ?>
  <div class="al-stats-grid" style="margin-bottom: 1.5rem;">
    <div class="al-stat-card">
      <div class="al-stat-value"><?= $total_logs ?? 0 ?></div>
      <div class="al-stat-label">Total Logs</div>
    </div>
    <div class="al-stat-card">
      <div class="al-stat-value"><?= $total_entry_logs ?? 0 ?></div>
      <div class="al-stat-label">Entry Logs</div>
    </div>
    <div class="al-stat-card">
      <div class="al-stat-value"><?= $total_exit_logs ?? 0 ?></div>
      <div class="al-stat-label">Exit Logs</div>
    </div>
  </div>

  <!-- Filters -->
  <div class="mg-filters-bar" style="margin-bottom: 1.5rem;">
    <form method="get" action="#" onsubmit="return false;" id="archiveViewFilters">
      <input type="hidden" name="year" value="<?= htmlspecialchars($graduation_year) ?>">
      <input type="hidden" name="level" value="<?= htmlspecialchars($grade_level ?? '') ?>">
      
      <div class="mg-filter-group">
        <label>Search Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($filters['name'] ?? '') ?>" placeholder="Student name..." onchange="applyArchiveFilters()">
      </div>
      <div class="mg-filter-group">
        <label>Grade</label>
        <select name="grade" onchange="applyArchiveFilters()">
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
      <div class="mg-filter-group">
        <label>Section</label>
        <select name="section" onchange="applyArchiveFilters()">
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
      <div class="mg-filter-group">
        <label>Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($filters['date'] ?? '') ?>" onchange="applyArchiveFilters()">
      </div>
      <div class="mg-filter-group">
        <label>Log Type</label>
        <select name="log_type" onchange="applyArchiveFilters()">
          <option value="all" <?= ($filters['log_type'] ?? 'all') === 'all' ? 'selected' : '' ?>>All</option>
          <option value="entry" <?= ($filters['log_type'] ?? '') === 'entry' ? 'selected' : '' ?>>Entry</option>
          <option value="exit" <?= ($filters['log_type'] ?? '') === 'exit' ? 'selected' : '' ?>>Exit</option>
        </select>
      </div>
      <div class="mg-filter-group" style="align-self: flex-end;">
        <button type="button" class="mg-btn mg-btn-secondary" onclick="clearArchiveFilters()">
          <i class="fas fa-times"></i> Clear
        </button>
      </div>
    </form>
  </div>

  <!-- Logs Table -->
  <div class="mg-students-table-container">
    <table class="mg-table">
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
              <span class="log-type-badge log-type-<?= $log->log_type ?>" style="padding: 0.4rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem; background: <?= $log->log_type === 'entry' ? '#dbeafe' : '#fee2e2' ?>; color: <?= $log->log_type === 'entry' ? '#3b82f6' : '#ef4444' ?>;">
                <i class="fas fa-sign-<?= $log->log_type === 'entry' ? 'in' : 'out' ?>-alt"></i>
                <?= ucfirst($log->log_type) ?>
              </span>
            </td>
            <td>
              <div class="mg-student-info">
                <img src="<?= $log->student_image ?>" alt="Photo" class="mg-student-avatar"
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
            <button class="mg-btn mg-btn-secondary" onclick="loadArchivePage(<?= $current_page - 1 ?>)">
              <i class="fas fa-chevron-left"></i> Previous
            </button>
          <?php endif; ?>
          <?php if ($current_page < $total_pages): ?>
            <button class="mg-btn mg-btn-secondary" onclick="loadArchivePage(<?= $current_page + 1 ?>)">
              Next <i class="fas fa-chevron-right"></i>
            </button>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div style="text-align: center; padding: 3rem; color: var(--gray-600);">
    <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem;"></i>
    <h3>No archived logs found</h3>
    <p>No logs match the selected criteria.</p>
  </div>
<?php endif; ?>

<script>
function applyArchiveFilters() {
  const form = document.getElementById('archiveViewFilters');
  const formData = new FormData(form);
  const params = new URLSearchParams();
  
  for (const [key, value] of formData.entries()) {
    if (value) params.append(key, value);
  }
  
  const year = formData.get('year');
  const level = formData.get('level');
  
  loadArchiveView(year, level, params.toString());
}

function clearArchiveFilters() {
  const year = document.querySelector('input[name="year"]').value;
  const level = document.querySelector('input[name="level"]').value;
  loadArchiveView(year, level, '');
}

function loadArchivePage(page) {
  const form = document.getElementById('archiveViewFilters');
  const formData = new FormData(form);
  const params = new URLSearchParams();
  
  for (const [key, value] of formData.entries()) {
    if (value) params.append(key, value);
  }
  params.append('page', page);
  
  const year = formData.get('year');
  const level = formData.get('level');
  
  loadArchiveView(year, level, params.toString());
}

function loadArchiveView(year, level, queryString) {
  const container = document.getElementById('archiveViewContent');
  if (!container) return;
  
  container.innerHTML = '<div style="text-align: center; padding: 3rem;"><i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #2E6B3D;"></i><p style="margin-top: 1rem; color: var(--gray-600);">Loading...</p></div>';
  
  const url = '<?= site_url('ArchiveLogs/get_view_content') ?>?year=' + year + '&level=' + encodeURIComponent(level) + (queryString ? '&' + queryString : '');
  fetch(url)
    .then(response => response.text())
    .then(html => {
      container.innerHTML = html;
    })
    .catch(error => {
      container.innerHTML = '<div style="text-align: center; padding: 3rem; color: var(--accent-red);"><i class="fas fa-exclamation-circle"></i><p style="margin-top: 1rem;">Error loading archive logs. Please try again.</p></div>';
    });
}
</script>


