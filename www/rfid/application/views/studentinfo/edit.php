<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Student - RFID Timekeeping</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --main-green: #2e8b57;
  --light-green: #b2d8b2;
  --white: #ffffff;
  --accent-yellow: #ffd54f;
  --shadow: rgba(0,0,0,0.15);
  --bg: #e8f5e9;
  --danger-red: #e74c3c;
  --button-yellow: #fbc02d;
  --card-gradient: linear-gradient(145deg,#b2d8b2,#ffffff);
}

* { box-sizing:border-box; margin:0; padding:0; }
body { font-family:'Poppins', sans-serif; background:var(--bg); color:#333; line-height: 1.6; }

.container { max-width:1400px; margin:20px auto; padding:15px; }
.card { 
  background: var(--card-gradient);
  border-radius:20px; 
  padding:30px; 
  box-shadow:0 8px 25px var(--shadow); 
  position:relative; 
  overflow:hidden; 
}

.header { display:flex; align-items:center; margin-bottom:25px; padding-bottom:15px; border-bottom:1px solid var(--light-green); }
.logo-wrapper { display:flex; align-items:center; gap:15px; margin-right:auto; }
.logo-wrapper img { width:60px; height:60px; object-fit:contain; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.1); }
.form-title h2 { color:var(--main-green); margin-bottom:4px; font-size:24px; font-weight:600; }
.form-subtitle { font-size:14px; color:#666; }

/* HORIZONTAL FORM LAYOUT */
.form-horizontal { display:grid; grid-template-columns:1fr 1.8fr; gap:25px; align-items:start; }
.left-panel { display:flex; flex-direction:column; gap:20px; }
.right-panel { display:grid; grid-template-columns:1fr 1fr; gap:20px; align-items:start; }

/* SQUARE CAMERA SECTION */
.camera-container { 
  background: var(--light-green); 
  border-radius:12px; 
  padding:20px; 
  border:2px dashed #90c790; 
}
.camera-preview { 
  width: 100%; 
  aspect-ratio: 1 / 1;
  max-width: 350px; 
  border-radius:10px; 
  overflow:hidden; 
  margin:0 auto 15px; 
  background:#f0f0f0; 
  display:flex; 
  align-items:center; 
  justify-content:center; 
  position:relative; 
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  border: 2px solid #ccc;
}
.camera-preview video, .camera-preview canvas { width:100%; height:100%; object-fit:cover; }
.camera-controls { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; }
.camera-btn { 
  padding:10px 18px; 
  border-radius:8px; 
  font-weight:600; 
  font-size:14px; 
  cursor:pointer; 
  border:none; 
  background-color:var(--main-green); 
  color:#fff; 
  transition:all 0.3s ease; 
  display:flex; 
  align-items:center; 
  gap:6px; 
}
.camera-btn:hover { background-color:#256b45; transform:translateY(-1px); }
.camera-btn.danger { background-color:var(--danger-red); }
.camera-btn.danger:hover { background-color:#c0392b; }
.camera-status { font-size:13px; color:#666; text-align:center; margin-top:10px; }

/* Form Fields - Compact */
.form-group { margin-bottom:8px; }
.form-section-title { 
  font-size:16px; 
  font-weight:600; 
  color:var(--main-green); 
  margin-bottom:12px; 
  padding-bottom:6px; 
  border-bottom:1px dashed var(--light-green); 
  display:flex; 
  align-items:center; 
  gap:8px; 
}
.form-section-title i { font-size:16px; }
label { font-weight:500; color:var(--main-green); margin-bottom:6px; display:block; font-size:14px; }
.required::after { content:" *"; color:var(--danger-red); }
input[type="text"], select { 
  width:100%; 
  padding:12px 14px; 
  border-radius:10px; 
  border:1px solid #ccc; 
  background:#fdfde6;
  font-size:14px; 
  outline:none; 
  transition:all 0.3s ease; 
}
input[type="text"]:focus, select:focus { 
  border-color:var(--main-green); 
  box-shadow:0 2px 6px rgba(46,139,87,0.2); 
}

/* Buttons */
.button-container { 
  grid-column:1/-1; 
  display:flex; 
  justify-content:space-between; 
  gap:15px; 
  margin-top:25px; 
  padding-top:15px; 
  border-top:1px solid var(--light-green); 
}
.btn { 
  padding:12px 28px; 
  border-radius:10px; 
  font-weight:700; 
  font-size:16px; 
  cursor:pointer; 
  transition:all 0.3s ease; 
  display:inline-flex; 
  align-items:center; 
  justify-content:center; 
  gap:8px; 
  text-decoration:none; 
  border:none; 
  text-align:center;
}
.btn-primary { 
  background-color:var(--main-green); 
  color:#fff; 
}
.btn-primary:hover { 
  background-color:#256b45; 
  transform:scale(1.05); 
}
.btn-secondary { 
  background-color:var(--button-yellow); 
  color:#000; 
}
.btn-secondary:hover { 
  background-color:#ffd54f; 
  transform:scale(1.05); 
}

/* Current Image Preview */
.current-image-container { text-align:center; }
.current-image-preview { 
  width: 100%; 
  aspect-ratio: 1 / 1;
  max-width: 350px; 
  border-radius:10px; 
  overflow:hidden; 
  margin:0 auto 15px; 
  background:#f0f0f0; 
  display:flex; 
  align-items:center; 
  justify-content:center; 
  position:relative; 
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  border: 2px solid #ccc;
}
.current-image-preview img { width:100%; height:100%; object-fit:cover; }

/* Responsive */
@media (max-width:1200px) {
  .form-horizontal { grid-template-columns:1fr; gap:20px; }
  .right-panel { grid-template-columns:1fr 1fr; }
  .camera-preview, .current-image-preview { max-width: 300px; }
}

@media (max-width:768px) {
  .container { padding:10px; }
  .card { padding:20px; }
  .right-panel { grid-template-columns:1fr; }
  .button-container { flex-wrap: wrap; }
  .btn { flex: 1; min-width: 140px; }
  .camera-preview, .current-image-preview { max-width: 250px; }
}

@media (max-width:480px) {
  .header { flex-direction:column; text-align:center; gap:12px; }
  .logo-wrapper { margin-right:0; }
  .camera-controls { flex-direction:column; }
  .camera-btn { width:100%; justify-content:center; }
  .camera-preview, .current-image-preview { max-width: 100%; }
  .button-container { flex-direction: column; }
  .btn { width: 100%; }
}

.hidden { display: none !important; }
@keyframes photoCapture { 0% { opacity: 0; transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }
.captured { animation: photoCapture 0.5s ease; }
</style>
</head>
<body>

<!-- Container -->
<div class="container">
  <!-- Card -->
  <div class="card">

    <!-- Header with Logo and Title -->
    <div class="header">
      <div class="logo-wrapper">
        <img src="<?= base_url('assets/images/MOLY.png'); ?>" alt="School Logo">
        <div class="form-title">
          <h2>Edit Student Information</h2>
          <span class="form-subtitle">Update student details and photo</span>
        </div>
      </div>
    </div>

    <form action="<?= site_url('StudentInfo/update') ?>" method="post" id="studentForm" class="form-horizontal">

      <!-- Left Panel - Current Image & Camera -->
      <div class="left-panel">
        <!-- Current Image -->
        <div class="form-section-title">
          <i class="fas fa-image"></i>
          <span>Current Photo</span>
        </div>
        <div class="current-image-container">
          <div class="current-image-preview">
            <?php if ($student->student_image): ?>
              <img src="<?= base_url('uploads/students/' . $student->student_image) ?>" alt="Current Student Image">
            <?php else: ?>
              <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; color: #bdc3c7;">
                <i class="fas fa-user" style="font-size: 48px; margin-bottom: 15px;"></i>
                <p>No image available</p>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Camera Section -->
        <div class="form-section-title">
          <i class="fas fa-camera"></i>
          <span>Update Photo</span>
        </div>
        <div class="camera-container">
          <div class="camera-preview">
            <video id="video" autoplay playsinline class="hidden"></video>
            <canvas id="canvas" class="hidden"></canvas>
            <div id="cameraPlaceholder" style="display: flex; flex-direction: column; align-items: center; justify-content: center; color: #bdc3c7;">
              <i class="fas fa-camera" style="font-size: 48px; margin-bottom: 15px;"></i>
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
        </div>
        
        <!-- Hidden inputs -->
        <input type="hidden" name="student_id" value="<?= $student->student_id ?>">
        <input type="hidden" name="student_image_data" id="student_image_data">
      </div>

      <!-- Right Panel - Form Fields -->
      <div class="right-panel">
        
        <!-- Student Information Section -->
        <div class="form-group" style="grid-column: span 2;">
          <div class="form-section-title">
            <i class="fas fa-user-graduate"></i>
            <span>Student Information</span>
          </div>
        </div>

        <div class="form-group">
          <label for="first_name" class="required">First Name</label>
          <input type="text" name="first_name" value="<?= $student->first_name ?>" required>
        </div>

        <div class="form-group">
          <label for="middle_name">Middle Name</label>
          <input type="text" name="middle_name" value="<?= $student->middle_name ?>">
        </div>

        <div class="form-group">
          <label for="last_name" class="required">Last Name</label>
          <input type="text" name="last_name" value="<?= $student->last_name ?>" required>
        </div>

        <div class="form-group">
          <label for="suffix">Suffix</label>
          <input type="text" name="suffix" value="<?= $student->suffix ?>" placeholder="Jr., Sr., III, etc.">
        </div>

        <!-- Academic Information Section -->
        <div class="form-group" style="grid-column: span 2;">
          <div class="form-section-title">
            <i class="fas fa-school"></i>
            <span>Academic Information</span>
          </div>
        </div>

        <div class="form-group">
          <label for="grade_level" class="required">Grade Level</label>
          <select name="grade_level" id="grade_level" required>
            <option value="">Select Grade Level</option>
            <option value="Elementary" <?= $student->grade_level === 'Elementary' ? 'selected' : '' ?>>Elementary</option>
            <option value="High School" <?= $student->grade_level === 'High School' ? 'selected' : '' ?>>High School</option>
            <option value="Senior High School" <?= $student->grade_level === 'Senior High School' ? 'selected' : '' ?>>Senior High School</option>
          </select>
        </div>

        <div class="form-group">
          <label for="grade" class="required">Grade</label>
          <select name="grade" id="grade" required>
            <option value="">Select Grade</option>
          </select>
        </div>

        <div class="form-group">
          <label for="section" class="required">Section</label>
          <select name="section" id="section" required>
            <option value="">Select Section</option>
          </select>
        </div>

        <div class="form-group">
          <label for="rfid_code" class="required">RFID Code</label>
          <input type="text" name="rfid_code" id="rfid_code" value="<?= isset($student->rfid_code) ? $student->rfid_code : '' ?>" required placeholder="Enter RFID code">
        </div>

        <div class="form-group">
          <label for="school_year" class="required">School Year</label>
          <input type="text" name="school_year" id="school_year" value="<?= isset($student->school_year) ? $student->school_year : '' ?>" required placeholder="e.g., 2024-2025" pattern="\d{4}-\d{4}" maxlength="9">
          <div style="font-size: 12px; color: #666; margin-top: 4px;">Format: YYYY-YYYY (e.g., 2024-2025)</div>
        </div>

        <!-- Guardian Information Section -->
        <div class="form-group" style="grid-column: span 2;">
          <div class="form-section-title">
            <i class="fas fa-user-friends"></i>
            <span>Guardian Information</span>
          </div>
        </div>

        <div class="form-group">
          <label for="guardian_first_name" class="required">Guardian First Name</label>
          <input type="text" name="guardian_first_name" value="<?= $student->guardian_first_name ?>" required>
        </div>

        <div class="form-group">
          <label for="guardian_middle_name">Guardian Middle Name</label>
          <input type="text" name="guardian_middle_name" value="<?= $student->guardian_middle_name ?>">
        </div>

        <div class="form-group">
          <label for="guardian_last_name" class="required">Guardian Last Name</label>
          <input type="text" name="guardian_last_name" value="<?= $student->guardian_last_name ?>" required>
        </div>

        <div class="form-group">
          <label for="guardian_suffix">Guardian Suffix</label>
          <input type="text" name="guardian_suffix" value="<?= $student->guardian_suffix ?>" placeholder="Jr., Sr., III, etc.">
        </div>

        <div class="form-group">
          <label for="guardian_relationship" class="required">Guardian Relationship</label>
          <select name="guardian_relationship" id="guardian_relationship" required>
            <option value="">Select relationship</option>
            <option value="Mother" <?= ($student->guardian_relationship === 'Mother') ? 'selected' : '' ?>>Mother</option>
            <option value="Father" <?= ($student->guardian_relationship === 'Father') ? 'selected' : '' ?>>Father</option>
            <option value="Guardian" <?= ($student->guardian_relationship === 'Guardian') ? 'selected' : '' ?>>Guardian</option>
            <option value="Grandmother" <?= ($student->guardian_relationship === 'Grandmother') ? 'selected' : '' ?>>Grandmother</option>
            <option value="Grandfather" <?= ($student->guardian_relationship === 'Grandfather') ? 'selected' : '' ?>>Grandfather</option>
            <option value="Aunt" <?= ($student->guardian_relationship === 'Aunt') ? 'selected' : '' ?>>Aunt</option>
            <option value="Uncle" <?= ($student->guardian_relationship === 'Uncle') ? 'selected' : '' ?>>Uncle</option>
            <option value="Sister" <?= ($student->guardian_relationship === 'Sister') ? 'selected' : '' ?>>Sister</option>
            <option value="Brother" <?= ($student->guardian_relationship === 'Brother') ? 'selected' : '' ?>>Brother</option>
            <option value="Other" <?= ($student->guardian_relationship === 'Other') ? 'selected' : '' ?>>Other</option>
          </select>
        </div>

        <div class="form-group">
          <label for="guardian_contact" class="required">Guardian Contact</label>
          <input type="text" name="guardian_contact" value="<?= $student->guardian_contact ?>" required>
        </div>

      </div>

      <!-- Buttons -->
      <div class="button-container">
        <a href="<?= site_url('StudentInfo') ?>" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i>
          Back to Student List
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i>
          Update Student
        </button>
      </div>

    </form>

    <script>
      // Grade and Section Dropdown Logic - EXACTLY like index.php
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

      // Set current values
      const currentGradeLevel = "<?= $student->grade_level ?>";
      const currentGrade = "<?= $student->grade ?>";
      const currentSection = "<?= $student->section ?>";

      // Initialize on page load
      document.addEventListener('DOMContentLoaded', function() {
        const gradeLevelSelect = document.getElementById('grade_level');
        const gradeSelect = document.getElementById('grade');
        const sectionSelect = document.getElementById('section');

        // If we have current values, populate the dropdowns
        if (currentGradeLevel && gradeOptions[currentGradeLevel]) {
          // Populate grade dropdown
          gradeOptions[currentGradeLevel].forEach(grade => {
            const option = document.createElement('option');
            option.value = grade;
            option.textContent = grade;
            gradeSelect.appendChild(option);
          });

          // Populate section dropdown
          sectionOptions[currentGradeLevel].forEach(section => {
            const option = document.createElement('option');
            option.value = section;
            option.textContent = section;
            sectionSelect.appendChild(option);
          });

          // Set current values
          if (currentGrade) {
            gradeSelect.value = currentGrade;
          }
          if (currentSection) {
            sectionSelect.value = currentSection;
          }
        }

        // Grade level change event - EXACTLY like index.php
        gradeLevelSelect.addEventListener('change', function () {
          const level = this.value;
          const gradeSelect = document.getElementById('grade');
          const sectionSelect = document.getElementById('section');

          // Clear existing options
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
      });

      // Camera functionality
      let stream = null;
      const video = document.getElementById('video');
      const canvas = document.getElementById('canvas');
      const cameraPlaceholder = document.getElementById('cameraPlaceholder');
      const startCameraBtn = document.getElementById('startCamera');
      const capturePhotoBtn = document.getElementById('capturePhoto');
      const retakePhotoBtn = document.getElementById('retakePhoto');
      const cameraStatus = document.getElementById('cameraStatus');
      const studentImageData = document.getElementById('student_image_data');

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
        } catch (error) {
          console.error('Error accessing camera:', error);
          cameraStatus.textContent = 'Error: Could not access camera. Please check permissions.';
          startCameraBtn.disabled = false;
        }
      });

      capturePhotoBtn.addEventListener('click', () => {
        if (stream) {
          const context = canvas.getContext('2d');
          canvas.width = video.videoWidth;
          canvas.height = video.videoHeight;
          
          // Draw the video frame to canvas
          context.drawImage(video, 0, 0, canvas.width, canvas.height);
          
          // Convert canvas to base64 (PNG format)
          const base64Image = canvas.toDataURL('image/png');
          studentImageData.value = base64Image;
          
          // Show canvas instead of video
          video.classList.add('hidden');
          canvas.classList.remove('hidden');
          canvas.classList.add('captured');
          
          // Update buttons
          capturePhotoBtn.classList.add('hidden');
          retakePhotoBtn.classList.remove('hidden');
          
          cameraStatus.textContent = 'Photo captured successfully! Click "Retake Photo" if needed.';
        }
      });

      retakePhotoBtn.addEventListener('click', () => {
        video.classList.remove('hidden');
        canvas.classList.add('hidden');
        canvas.classList.remove('captured');
        studentImageData.value = '';
        
        capturePhotoBtn.classList.remove('hidden');
        retakePhotoBtn.classList.add('hidden');
        
        cameraStatus.textContent = 'Camera is active. Position the student and click "Capture Photo".';
      });

      window.addEventListener('beforeunload', () => {
        if (stream) {
          stream.getTracks().forEach(track => track.stop());
        }
      });
    </script>

  </div> <!-- End card -->
</div> <!-- End container -->

</body>
</html>