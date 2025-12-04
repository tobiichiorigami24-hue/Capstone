<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Download Export - RFID System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-green: #2E6B3D;
      --white: #ffffff;
      --gray-50: #f9fafb;
      --gray-200: #e5e7eb;
      --gray-600: #4b5563;
      --gray-800: #1f2937;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background: rgb(207, 250, 180);
      color: var(--gray-800);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }
    .download-container {
      background: white;
      border-radius: 16px;
      padding: 2.5rem;
      max-width: 600px;
      width: 100%;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      border: 2px solid rgba(46, 107, 61, 0.1);
    }
    .download-header {
      text-align: center;
      margin-bottom: 2rem;
    }
    .download-icon {
      width: 80px;
      height: 80px;
      background: #d1fae5;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      font-size: 2.5rem;
      color: var(--primary-green);
    }
    .download-title {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--primary-green);
      margin-bottom: 0.5rem;
    }
    .download-subtitle {
      color: var(--gray-600);
      font-size: 0.95rem;
    }
    .download-info {
      background: var(--gray-50);
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      border-left: 4px solid var(--primary-green);
    }
    .info-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem 0;
      border-bottom: 1px solid var(--gray-200);
    }
    .info-item:last-child {
      border-bottom: none;
    }
    .info-label {
      font-weight: 600;
      color: var(--gray-800);
    }
    .info-value {
      color: var(--gray-600);
    }
    .filename-input-group {
      margin-bottom: 2rem;
    }
    .filename-label {
      display: block;
      font-weight: 600;
      color: var(--gray-800);
      margin-bottom: 0.75rem;
      font-size: 0.95rem;
    }
    .filename-input {
      width: 100%;
      padding: 0.875rem 1rem;
      border: 2px solid var(--gray-200);
      border-radius: 10px;
      font-size: 1rem;
      font-family: inherit;
      transition: all 0.3s;
    }
    .filename-input:focus {
      outline: none;
      border-color: var(--primary-green);
      box-shadow: 0 0 0 3px rgba(46, 107, 61, 0.1);
    }
    .filename-hint {
      font-size: 0.85rem;
      color: var(--gray-600);
      margin-top: 0.5rem;
    }
    .download-actions {
      display: flex;
      gap: 1rem;
    }
    .btn {
      flex: 1;
      padding: 1rem 1.5rem;
      border-radius: 10px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s;
      border: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .btn-primary {
      background: var(--primary-green);
      color: white;
    }
    .btn-primary:hover {
      background: #245230;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(46, 107, 61, 0.3);
    }
    .btn-secondary {
      background: var(--gray-200);
      color: var(--gray-800);
    }
    .btn-secondary:hover {
      background: var(--gray-300);
    }
    .file-extension {
      color: var(--gray-600);
      font-weight: normal;
    }
  </style>
</head>
<body>
  <div class="download-container">
    <div class="download-header">
      <div class="download-icon">
        <i class="fas fa-file-download"></i>
      </div>
      <h1 class="download-title">Ready to Download</h1>
      <p class="download-subtitle">Choose a filename and location for your export file</p>
    </div>
    
    <div class="download-info">
      <div class="info-item">
        <span class="info-label"><i class="fas fa-file"></i> File Type:</span>
        <span class="info-value"><?= strtoupper($file_type ?? 'excel') ?> File</span>
      </div>
      <div class="info-item">
        <span class="info-label"><i class="fas fa-weight"></i> File Size:</span>
        <span class="info-value"><?= $file_size_mb ?? '0' ?> MB</span>
      </div>
      <div class="info-item">
        <span class="info-label"><i class="fas fa-calendar"></i> Generated:</span>
        <span class="info-value"><?= date('M d, Y h:i A') ?></span>
      </div>
    </div>
    
    <form id="downloadForm" method="get" action="<?= site_url('ArchiveLogs/download_export') ?>">
      <div class="filename-input-group">
        <label for="filename" class="filename-label">
          <i class="fas fa-edit"></i> Filename (without extension)
        </label>
        <input 
          type="text" 
          id="filename" 
          name="filename" 
          class="filename-input" 
          value="<?= htmlspecialchars(pathinfo($default_filename ?? 'archived_logs', PATHINFO_FILENAME)) ?>"
          placeholder="Enter filename"
          required
        >
        <p class="filename-hint">
          <i class="fas fa-info-circle"></i> 
          Extension (<span class="file-extension">.<?= pathinfo($default_filename ?? 'xls', PATHINFO_EXTENSION) ?></span>) will be added automatically
        </p>
      </div>
      
      <div class="download-actions">
        <a href="<?= site_url('ArchiveLogs') ?>" class="btn btn-secondary">
          <i class="fas fa-times"></i> Cancel
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-download"></i> Download File
        </button>
      </div>
    </form>
  </div>
  
  <script>
    // Auto-focus filename input and select text
    document.addEventListener('DOMContentLoaded', function() {
      const filenameInput = document.getElementById('filename');
      if (filenameInput) {
        filenameInput.focus();
        filenameInput.select();
      }
    });
    
    // Handle form submission
    document.getElementById('downloadForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const filename = document.getElementById('filename').value.trim();
      if (!filename) {
        alert('Please enter a filename.');
        return;
      }
      
      // Build download URL with filename
      const form = this;
      const action = form.getAttribute('action');
      const url = action + '?filename=' + encodeURIComponent(filename);
      
      // Open download in new window/tab to trigger Save As dialog
      window.location.href = url;
    });
  </script>
</body>
</html>

