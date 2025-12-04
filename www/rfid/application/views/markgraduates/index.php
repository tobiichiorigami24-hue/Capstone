<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mark Graduates - RFID System</title>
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
      --accent-orange: #f59e0b;
      --accent-purple: #8b5cf6;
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
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .page-header h1 {
      color: var(--primary-green);
      font-size: 1.75rem;
      margin: 0;
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
      text-transform: uppercase;
    }
    .filter-group select,
    .filter-group input {
      padding: 0.5rem 0.75rem;
      border: 2px solid var(--gray-200);
      border-radius: 8px;
      font-size: 0.9rem;
    }
    .quick-mark-section {
      background: var(--white);
      padding: 1.5rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .quick-mark-section h3 {
      color: var(--primary-green);
      margin-bottom: 1rem;
      font-size: 1.1rem;
    }
    .quick-mark-buttons {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .quick-mark-btn {
      padding: 0.75rem 1.5rem;
      border: 2px solid var(--primary-green);
      background: var(--white);
      color: var(--primary-green);
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }
    .quick-mark-btn:hover {
      background: var(--primary-green);
      color: var(--white);
    }
    .students-table-container {
      background: var(--white);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--gray-200);
    }
    .table-header h3 {
      color: var(--primary-green);
      margin: 0;
    }
    .bulk-actions {
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }
    .btn {
      padding: 0.5rem 1rem;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9rem;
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
    .btn-secondary:hover {
      background: var(--gray-300);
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
    .student-details h4 {
      margin: 0;
      color: var(--gray-800);
      font-size: 0.95rem;
    }
    .student-details p {
      margin: 0;
      color: var(--gray-600);
      font-size: 0.8rem;
    }
    .alert {
      padding: 1rem 1.5rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .alert-success {
      background: #d1fae5;
      color: #065f46;
      border: 2px solid #6ee7b7;
    }
    .alert-error {
      background: #fee2e2;
      color: #991b1b;
      border: 2px solid #fca5a5;
    }
    .modal {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 1000;
      align-items: center;
      justify-content: center;
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(2px);
    }
    .modal.show {
      display: flex;
    }
    .modal-content {
      background: var(--white);
      border-radius: 12px;
      padding: 2rem;
      max-width: 500px;
      width: 90%;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--gray-200);
    }
    .modal-header h2 {
      color: var(--primary-green);
      margin: 0;
    }
    .form-group {
      margin-bottom: 1rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 600;
      color: var(--gray-800);
    }
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 0.75rem;
      border: 2px solid var(--gray-200);
      border-radius: 8px;
      font-size: 0.95rem;
    }
    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: var(--primary-green);
    }
    .modal-actions {
      display: flex;
      gap: 0.75rem;
      justify-content: flex-end;
      margin-top: 1.5rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
      <h1><i class="fas fa-graduation-cap"></i> Mark Graduates</h1>
      <a href="<?= site_url('ArchiveLogs') ?>" class="btn btn-secondary">
        <i class="fas fa-archive"></i> View Archives
      </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?= $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-value"><?= $total_active ?? 0 ?></div>
        <div class="stat-label">Active Students</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $total_graduated ?? 0 ?></div>
        <div class="stat-label">Graduated Students</div>
      </div>
    </div>

    <!-- Quick Mark Graduating Students -->
    <div class="quick-mark-section">
      <h3><i class="fas fa-bolt"></i> Quick Mark Graduating Students</h3>
      <p style="color: var(--gray-600); margin-bottom: 1rem; font-size: 0.9rem;">
        Automatically mark students who are graduating this year (Grade 6, Grade 10, Grade 12)
      </p>
      <div class="quick-mark-buttons">
        <?php
        // Get graduating students count
        $this->db->where('status', 'active');
        $this->db->where('grade_level', 'Elementary');
        $this->db->where('grade', 'Grade 6');
        $elem_grade6 = $this->db->count_all_results('students');
        
        $this->db->where('status', 'active');
        $this->db->where_in('grade_level', ['High School', 'Junior High School']);
        $this->db->where('grade', 'Grade 10');
        $hs_grade10 = $this->db->count_all_results('students');
        
        $this->db->where('status', 'active');
        $this->db->where('grade_level', 'Senior High School');
        $this->db->where('grade', 'Grade 12');
        $shs_grade12 = $this->db->count_all_results('students');
        ?>
        
        <?php if ($elem_grade6 > 0): ?>
          <button class="quick-mark-btn" onclick="quickMarkGraduating('Elementary', 'Grade 6')" style="background: #10b981; color: white; border-color: #10b981;">
            <i class="fas fa-graduation-cap"></i>
            Mark All Grade 6 - Elementary (<?= $elem_grade6 ?>)
          </button>
        <?php endif; ?>
        
        <?php if ($hs_grade10 > 0): ?>
          <button class="quick-mark-btn" onclick="quickMarkGraduating('High School', 'Grade 10')" style="background: #f59e0b; color: white; border-color: #f59e0b;">
            <i class="fas fa-graduation-cap"></i>
            Mark All Grade 10 - High School (<?= $hs_grade10 ?>)
          </button>
        <?php endif; ?>
        
        <?php if ($shs_grade12 > 0): ?>
          <button class="quick-mark-btn" onclick="quickMarkGraduating('Senior High School', 'Grade 12')" style="background: #8b5cf6; color: white; border-color: #8b5cf6;">
            <i class="fas fa-graduation-cap"></i>
            Mark All Grade 12 - Senior High (<?= $shs_grade12 ?>)
          </button>
        <?php endif; ?>
        
        <?php if ($elem_grade6 == 0 && $hs_grade10 == 0 && $shs_grade12 == 0): ?>
          <p style="color: var(--gray-600);">No graduating students found (Grade 6, Grade 10, or Grade 12)</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-bar">
      <div class="filter-group">
        <label>Grade Level</label>
        <select id="filterGradeLevel" onchange="updateGrades();">
          <option value="">All Grade Levels</option>
          <?php if (!empty($grade_levels)): ?>
            <?php foreach ($grade_levels as $gl): ?>
              <option value="<?= htmlspecialchars($gl->grade_level) ?>" <?= ($filters['grade_level'] ?? '') === $gl->grade_level ? 'selected' : '' ?>>
                <?= htmlspecialchars($gl->grade_level) ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>
      <div class="filter-group">
        <label>Grade</label>
        <select id="filterGrade" onchange="updateSections();">
          <option value="">All Grades</option>
          <?php if (!empty($available_grades)): ?>
            <?php foreach ($available_grades as $g): ?>
              <option value="<?= htmlspecialchars($g) ?>" <?= ($filters['grade'] ?? '') === $g ? 'selected' : '' ?>>
                <?= htmlspecialchars($g) ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>
      <div class="filter-group" style="display: flex; flex-direction: row; align-items: flex-end; gap: 0.5rem;">
        <div style="display: flex; flex-direction: column; gap: 0.25rem;">
          <label>Section</label>
          <select id="filterSection">
            <option value="">All Sections</option>
            <?php if (!empty($available_sections)): ?>
              <?php foreach ($available_sections as $s): ?>
                <option value="<?= htmlspecialchars($s) ?>" <?= ($filters['section'] ?? '') === $s ? 'selected' : '' ?>>
                  <?= htmlspecialchars($s) ?>
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
        <button class="btn btn-primary" onclick="applyFilters()" style="height: fit-content;">
          <i class="fas fa-search"></i> Search
        </button>
      </div>
      <div class="filter-group" style="margin-left: auto;">
        <button class="btn btn-secondary" onclick="clearFilters()">
          <i class="fas fa-times"></i> Clear Filters
        </button>
      </div>
    </div>

    <!-- Students Table -->
    <div class="students-table-container">
      <div class="table-header">
        <h3>Active Students (Select to Mark as Graduated)</h3>
        <div class="bulk-actions">
          <button class="btn btn-secondary" onclick="selectAll()">
            <i class="fas fa-check-square"></i> Select All
          </button>
          <button class="btn btn-secondary" onclick="deselectAll()">
            <i class="fas fa-square"></i> Deselect All
          </button>
          <button class="btn btn-primary" onclick="markSelected()" id="markBtn" disabled>
            <i class="fas fa-graduation-cap"></i> Mark Selected as Graduated
          </button>
        </div>
      </div>

      <form id="markForm" method="post" onsubmit="return false;">
        <table>
          <thead>
            <tr>
              <th style="width: 40px;"><input type="checkbox" id="selectAllCheckbox" onchange="toggleAll(this)"></th>
              <th>Student</th>
              <th>Student ID</th>
              <th>Grade Level</th>
              <th>Grade</th>
              <th>Section</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($students)): ?>
              <?php 
              // Check if student is graduating
              function isGraduating($grade_level, $grade) {
                if ($grade_level === 'Elementary' && $grade === 'Grade 6') return true;
                if (($grade_level === 'High School' || $grade_level === 'Junior High School') && $grade === 'Grade 10') return true;
                if ($grade_level === 'Senior High School' && $grade === 'Grade 12') return true;
                return false;
              }
              ?>
              <?php foreach ($students as $student): ?>
                <?php $is_graduating = isGraduating($student->grade_level, $student->grade); ?>
                <tr style="<?= $is_graduating ? 'background: #fef3c7; border-left: 4px solid #f59e0b;' : '' ?>">
                  <td>
                    <input type="checkbox" name="student_ids[]" value="<?= $student->student_id ?>" class="student-checkbox" onchange="updateMarkButton()" <?= $is_graduating ? 'checked' : '' ?>>
                  </td>
                  <td>
                    <div class="student-info">
                      <img src="<?= base_url('uploads/students/' . ($student->student_image ?? 'default.png')) ?>" 
                           alt="Photo" class="student-avatar"
                           onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNlNWU3ZWIiLz4KPC9zdmc+'">
                      <div class="student-details">
                        <h4>
                          <?= htmlspecialchars(trim($student->first_name . ' ' . $student->middle_name . ' ' . $student->last_name)) ?>
                          <?php if ($is_graduating): ?>
                            <span style="background: #f59e0b; color: white; padding: 0.2rem 0.5rem; border-radius: 12px; font-size: 0.7rem; margin-left: 0.5rem; font-weight: 600;">GRADUATING</span>
                          <?php endif; ?>
                        </h4>
                        <p><?= htmlspecialchars($student->student_ids ?? '-') ?></p>
                      </div>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($student->student_ids ?? '-') ?></td>
                  <td><?= htmlspecialchars($student->grade_level ?? '-') ?></td>
                  <td><?= htmlspecialchars($student->grade ?? '-') ?></td>
                  <td><?= htmlspecialchars($student->section ?? '-') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--gray-600);">
                  <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem;"></i>
                  No active students found
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </form>
    </div>
  </div>

  <!-- Mark Graduated Modal -->
  <div class="modal" id="markModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2><i class="fas fa-graduation-cap"></i> Mark as Graduated and Archive</h2>
        <button onclick="closeModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--gray-600);">&times;</button>
      </div>
      <div id="modalInfo" style="background: #fef3c7; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #f59e0b;">
        <p style="margin: 0; color: #92400e; font-weight: 600;">
          <i class="fas fa-info-circle"></i> <span id="modalInfoText">Please confirm the graduation details below.</span>
        </p>
      </div>
      <form id="markModalForm" method="post">
        <input type="hidden" name="action_type" id="modalActionType" value="selected">
        <input type="hidden" name="quick_grade_level" id="modalQuickGradeLevel" value="">
        <input type="hidden" name="quick_grade" id="modalQuickGrade" value="">
        <div class="form-group">
          <label>Graduation Year *</label>
          <input type="number" name="graduation_year" id="graduationYear" value="<?= date('Y') ?>" min="2000" max="2100" required>
        </div>
        <div class="form-group">
          <label>Graduation Date *</label>
          <input type="date" name="graduation_date" id="graduationDate" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
          <label>Grade Level (for archive organization)</label>
          <input type="text" name="grade_level" id="modalGradeLevel" readonly>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-check"></i> Mark as Graduated and Archive
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function applyFilters() {
      const gradeLevel = document.getElementById('filterGradeLevel').value;
      const grade = document.getElementById('filterGrade').value;
      const section = document.getElementById('filterSection').value;
      
      const params = new URLSearchParams();
      if (gradeLevel) params.append('grade_level', gradeLevel);
      if (grade) params.append('grade', grade);
      if (section) params.append('section', section);
      
      window.location.href = '<?= site_url('MarkGraduates') ?>?' + params.toString();
    }

    function clearFilters() {
      document.getElementById('filterGradeLevel').value = '';
      document.getElementById('filterGrade').value = '';
      document.getElementById('filterSection').value = '';
      updateGrades(); // Reset grades dropdown
      window.location.href = '<?= site_url('MarkGraduates') ?>';
    }

    // Pre-loaded data for instant filtering (no AJAX delay)
    const gradesByLevel = <?= json_encode($grades_by_level ?? []) ?>;
    const sectionsByLevelGrade = <?= json_encode($sections_by_level_grade ?? []) ?>;

    // Update Grades dropdown based on selected Grade Level (INSTANT - no AJAX)
    function updateGrades() {
      const gradeLevel = document.getElementById('filterGradeLevel').value;
      const gradeSelect = document.getElementById('filterGrade');
      const sectionSelect = document.getElementById('filterSection');
      
      // Clear current options
      gradeSelect.innerHTML = '<option value="">All Grades</option>';
      sectionSelect.innerHTML = '<option value="">All Sections</option>';
      
      // Reset selected values
      gradeSelect.value = '';
      sectionSelect.value = '';
      
      // If no grade level selected, don't load any grades
      if (!gradeLevel) {
        return;
      }
      
      // INSTANT filtering from pre-loaded data (no AJAX delay)
      if (gradesByLevel[gradeLevel] && gradesByLevel[gradeLevel].length > 0) {
        gradesByLevel[gradeLevel].forEach(grade => {
          const option = document.createElement('option');
          option.value = grade;
          option.textContent = grade;
          gradeSelect.appendChild(option);
        });
      }
    }

    // Update Sections dropdown based on selected Grade Level and Grade (INSTANT - no AJAX)
    function updateSections() {
      const gradeLevel = document.getElementById('filterGradeLevel').value;
      const grade = document.getElementById('filterGrade').value;
      const sectionSelect = document.getElementById('filterSection');
      
      // Clear current options
      sectionSelect.innerHTML = '<option value="">All Sections</option>';
      
      // If no grade level selected, don't load any sections
      if (!gradeLevel) {
        return;
      }
      
      // Collect unique sections
      const sectionsSet = new Set();
      
      // If grade is selected, show only sections for that grade level AND grade
      if (grade) {
        const key = gradeLevel + '|' + grade;
        if (sectionsByLevelGrade[key] && sectionsByLevelGrade[key].length > 0) {
          sectionsByLevelGrade[key].forEach(section => {
            sectionsSet.add(section);
          });
        }
      } else {
        // If no grade selected, show all sections for the grade level
        // Get all sections for this grade level across all grades
        Object.keys(sectionsByLevelGrade).forEach(key => {
          if (key.startsWith(gradeLevel + '|')) {
            if (sectionsByLevelGrade[key] && sectionsByLevelGrade[key].length > 0) {
              sectionsByLevelGrade[key].forEach(section => {
                sectionsSet.add(section);
              });
            }
          }
        });
      }
      
      // Add sections to dropdown (sorted)
      const sortedSections = Array.from(sectionsSet).sort();
      sortedSections.forEach(section => {
        const option = document.createElement('option');
        option.value = section;
        option.textContent = section;
        sectionSelect.appendChild(option);
      });
    }

    // Initialize grades and sections on page load
    document.addEventListener('DOMContentLoaded', function() {
      const gradeLevel = document.getElementById('filterGradeLevel').value;
      // Only load grades if grade level is already selected (from URL parameter)
      if (gradeLevel) {
        updateGrades();
        // Also load sections if grade is already selected
        const grade = document.getElementById('filterGrade').value;
        if (grade) {
          updateSections();
        }
      } else {
        // Clear grades and sections if no grade level selected
        document.getElementById('filterGrade').innerHTML = '<option value="">All Grades</option>';
        document.getElementById('filterSection').innerHTML = '<option value="">All Sections</option>';
      }
    });

    function toggleAll(checkbox) {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      checkboxes.forEach(cb => cb.checked = checkbox.checked);
      updateMarkButton();
    }

    function selectAll() {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      checkboxes.forEach(cb => cb.checked = true);
      document.getElementById('selectAllCheckbox').checked = true;
      updateMarkButton();
    }

    function deselectAll() {
      const checkboxes = document.querySelectorAll('.student-checkbox');
      checkboxes.forEach(cb => cb.checked = false);
      document.getElementById('selectAllCheckbox').checked = false;
      updateMarkButton();
    }

    function updateMarkButton() {
      const checked = document.querySelectorAll('.student-checkbox:checked').length;
      const btn = document.getElementById('markBtn');
      btn.disabled = checked === 0;
      if (checked > 0) {
        btn.innerHTML = `<i class="fas fa-graduation-cap"></i> Mark ${checked} Selected as Graduated`;
      } else {
        btn.innerHTML = `<i class="fas fa-graduation-cap"></i> Mark Selected as Graduated`;
      }
      
      // Update select all checkbox
      const total = document.querySelectorAll('.student-checkbox').length;
      document.getElementById('selectAllCheckbox').checked = (checked === total && total > 0);
    }
    
    // Auto-select graduating students on page load
    window.addEventListener('DOMContentLoaded', function() {
      updateMarkButton();
    });

    function markSelected() {
      const checked = document.querySelectorAll('.student-checkbox:checked');
      if (checked.length === 0) {
        alert('Please select at least one student.');
        return;
      }
      
      // Get grade level from first selected student (if all same)
      const firstRow = checked[0].closest('tr');
      const gradeLevel = firstRow.cells[3].textContent.trim();
      
      // Set modal values
      document.getElementById('modalActionType').value = 'selected';
      document.getElementById('modalQuickGradeLevel').value = '';
      document.getElementById('modalQuickGrade').value = '';
      document.getElementById('modalGradeLevel').value = gradeLevel;
      document.getElementById('modalInfoText').textContent = `This will mark ${checked.length} selected student(s) as graduated and archive all their logs.`;
      document.getElementById('markModal').classList.add('show');
    }

    function closeModal() {
      document.getElementById('markModal').classList.remove('show');
    }

    function quickMarkGradeLevel(gradeLevel) {
      if (!confirm(`Mark ALL ${gradeLevel} students as graduated? This will archive all their logs.`)) {
        return;
      }
      
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '<?= site_url('MarkGraduates/mark_by_grade_level') ?>';
      
      const yearInput = document.createElement('input');
      yearInput.type = 'hidden';
      yearInput.name = 'graduation_year';
      yearInput.value = new Date().getFullYear();
      form.appendChild(yearInput);
      
      const levelInput = document.createElement('input');
      levelInput.type = 'hidden';
      levelInput.name = 'grade_level';
      levelInput.value = gradeLevel;
      form.appendChild(levelInput);
      
      document.body.appendChild(form);
      form.submit();
    }

    function quickMarkGraduating(gradeLevel, grade) {
      // Show modal for quick mark
      document.getElementById('modalActionType').value = 'quick_graduating';
      document.getElementById('modalQuickGradeLevel').value = gradeLevel;
      document.getElementById('modalQuickGrade').value = grade;
      document.getElementById('modalGradeLevel').value = gradeLevel;
      document.getElementById('modalInfoText').textContent = `This will mark ALL ${grade} - ${gradeLevel} students as graduated and archive all their logs.`;
      document.getElementById('markModal').classList.add('show');
    }

    // Handle modal form submission
    document.getElementById('markModalForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const actionType = document.getElementById('modalActionType').value;
      const formData = new FormData(this);
      
      let submitForm = document.createElement('form');
      submitForm.method = 'POST';
      
      if (actionType === 'quick_graduating') {
        // Quick mark graduating students
        submitForm.action = '<?= site_url('MarkGraduates/mark_graduating') ?>';
        submitForm.appendChild(createHiddenInput('graduation_year', formData.get('graduation_year')));
        submitForm.appendChild(createHiddenInput('graduation_date', formData.get('graduation_date')));
        submitForm.appendChild(createHiddenInput('grade_level', document.getElementById('modalQuickGradeLevel').value));
        submitForm.appendChild(createHiddenInput('grade', document.getElementById('modalQuickGrade').value));
      } else {
        // Mark selected students
        submitForm.action = '<?= site_url('MarkGraduates/mark_graduated') ?>';
        const studentIds = Array.from(document.querySelectorAll('.student-checkbox:checked')).map(cb => cb.value);
        
        studentIds.forEach(id => {
          submitForm.appendChild(createHiddenInput('student_ids[]', id));
        });
        
        submitForm.appendChild(createHiddenInput('graduation_year', formData.get('graduation_year')));
        submitForm.appendChild(createHiddenInput('graduation_date', formData.get('graduation_date')));
        submitForm.appendChild(createHiddenInput('grade_level', formData.get('grade_level')));
      }
      
      document.body.appendChild(submitForm);
      submitForm.submit();
    });
    
    function createHiddenInput(name, value) {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = name;
      input.value = value;
      return input;
    }

    // Close modal on outside click
    document.getElementById('markModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    // If this page is loaded in an iframe and there's a success message, redirect parent to Archive Logs
    if (window.self !== window.top) {
      // Check for success message after a short delay (to allow flashdata to render)
      setTimeout(function() {
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
          // Redirect parent window to Archive Logs
          if (window.parent) {
            window.parent.location.href = '<?= site_url('ArchiveLogs') ?>';
          }
        }
      }, 500);
    }

  </script>
</body>
</html>

