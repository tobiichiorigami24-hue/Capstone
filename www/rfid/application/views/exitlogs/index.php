<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Exit Logs - RFID Timekeeping</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f2fdf2;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 1100px;
      margin: auto;
      background: #fff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
      color: #2e8b57;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: center;
    }
    th {
      background-color: #b2d8b2;
    }
    .student-image {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2>RFID Exit Logs</h2>
      <a href="<?= site_url('ExitLogs') ?>" style="background: #2e8b57; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600;">Back to Scanner</a>
    </div>
    <table>
      <thead>
        <tr>
          <th>Time</th>
          <th>RFID Code</th>
          <th>Student</th>
          <th>Grade</th>
          <th>Section</th>
          <th>Image</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($exits as $log): ?>
        <tr>
          <td><?= $log->exit_time ?></td>
          <td><?= html_escape($log->rfid_code) ?></td>
          <td><?= html_escape($log->first_name . ' ' . $log->last_name) ?></td>
          <td><?= html_escape($log->grade_level) ?></td>
          <td><?= html_escape($log->section) ?></td>
          <td>
            <?php if (!empty($log->student_image)): ?>
              <img src="<?= base_url('uploads/students/' . $log->student_image) ?>" class="student-image" alt="Image">
            <?php else: ?>
              <img src="<?= base_url('assets/images/default.png') ?>" class="student-image" alt="Default">
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
