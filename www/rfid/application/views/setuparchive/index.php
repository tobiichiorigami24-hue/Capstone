<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Setup Archive System - RFID System</title>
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
      --success: #10b981;
      --error: #ef4444;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background: rgb(207, 250, 180);
      color: var(--gray-800);
      line-height: 1.6;
      min-height: 100vh;
      padding: 2rem;
    }
    .container {
      max-width: 800px;
      margin: 0 auto;
      background: var(--white);
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .header {
      text-align: center;
      margin-bottom: 2rem;
      padding-bottom: 1.5rem;
      border-bottom: 2px solid var(--gray-200);
    }
    .header h1 {
      color: var(--primary-green);
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }
    .result-item {
      padding: 0.75rem 1rem;
      margin-bottom: 0.5rem;
      border-radius: 8px;
      background: var(--gray-50);
      border-left: 4px solid var(--success);
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .result-item.error {
      border-left-color: var(--error);
      background: #fee2e2;
      color: #991b1b;
    }
    .result-item i {
      color: var(--success);
      font-size: 1.2rem;
    }
    .result-item.error i {
      color: var(--error);
    }
    .success-box {
      background: #d1fae5;
      border: 2px solid var(--success);
      border-radius: 8px;
      padding: 1.5rem;
      margin-top: 2rem;
      text-align: center;
    }
    .success-box h2 {
      color: var(--success);
      margin-bottom: 1rem;
    }
    .btn {
      display: inline-block;
      padding: 0.75rem 2rem;
      background: var(--primary-green);
      color: var(--white);
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      margin-top: 1rem;
      transition: all 0.3s;
    }
    .btn:hover {
      background: #245230;
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1><i class="fas fa-cog"></i> Archive System Setup</h1>
      <p>Setting up archive system for graduated students</p>
    </div>

    <div>
      <h2 style="margin-bottom: 1rem; color: var(--primary-green);">Setup Results:</h2>
      
      <?php if (!empty($results)): ?>
        <?php foreach ($results as $result): ?>
          <div class="result-item">
            <i class="fas fa-check-circle"></i>
            <span><?= htmlspecialchars($result) ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
      
      <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
          <div class="result-item error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= htmlspecialchars($error) ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <?php if ($success): ?>
      <div class="success-box">
        <h2><i class="fas fa-check-circle"></i> Setup Complete!</h2>
        <p>The archive system has been successfully set up. You can now use it to archive graduated students' logs.</p>
        <a href="<?= site_url('ArchiveLogs') ?>" class="btn">
          <i class="fas fa-archive"></i> Go to Archive Logs
        </a>
        <a href="<?= site_url('StudentLogs') ?>" class="btn" style="background: var(--gray-600); margin-left: 0.5rem;">
          <i class="fas fa-arrow-left"></i> Back to Student Logs
        </a>
      </div>
    <?php else: ?>
      <div style="background: #fee2e2; border: 2px solid var(--error); border-radius: 8px; padding: 1.5rem; margin-top: 2rem;">
        <h2 style="color: var(--error); margin-bottom: 1rem;"><i class="fas fa-exclamation-triangle"></i> Setup Incomplete</h2>
        <p style="color: #991b1b;">There were some errors during setup. Please check the errors above and try again.</p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>


