<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMS Logs - Holy Family Academy</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial', sans-serif;
      background: #f5f5f5;
      color: #333;
    }

    .header {
      background: linear-gradient(135deg, #2e8b57 0%, #3fa66a 100%);
      color: white;
      padding: 25px;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .header h1 {
      font-size: 2rem;
      margin-bottom: 5px;
    }

    .nav {
      background: #3fa66a;
      padding: 15px;
      text-align: center;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .nav a {
      color: white;
      text-decoration: none;
      padding: 10px 16px;
      border-radius: 6px;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
      border: 2px solid transparent;
    }

    .nav a:hover {
      background: #2e8b57;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .nav a.active {
      background: #2e8b57;
      border-color: rgba(255,255,255,0.3);
      font-weight: 600;
    }

    .nav a i {
      font-size: 1rem;
    }

    .container {
      max-width: 1200px;
      margin: 30px auto;
      padding: 0 20px;
    }

    .alert {
      padding: 15px 20px;
      margin-bottom: 25px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 12px;
      animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
      border-left: 4px solid #28a745;
    }

    .alert-error {
      background: #f8d7da;
      color: #721c24;
      border-left: 4px solid #dc3545;
    }

    .alert-info {
      background: #d1ecf1;
      color: #0c5460;
      border-left: 4px solid #17a2b8;
    }

    .card {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      margin-bottom: 25px;
    }

    .card h2 {
      color: #2e8b57;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.5rem;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 25px;
    }

    .stat-card {
      background: linear-gradient(135deg, #2e8b57 0%, #3fa66a 100%);
      color: white;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
    }

    .stat-card h3 {
      font-size: 2rem;
      margin-bottom: 5px;
      border: none;
      padding: 0;
    }

    .stat-card p {
      opacity: 0.9;
      font-size: 0.9rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
    }

    th, td {
      padding: 15px 12px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #2e8b57;
      color: white;
      font-weight: 600;
      text-align: center;
    }

    td {
      background-color: #fcfcfc;
      text-align: center;
    }

    tr:hover td {
      background-color: #f5f5f5;
    }

    .status-badge {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-block;
      text-transform: uppercase;
    }

    .status-sent {
      background-color: #28a745;
      color: white;
    }

    .status-simulated {
      background-color: #ffc107;
      color: #333;
    }

    .status-failed {
      background-color: #dc3545;
      color: white;
    }

    .status-pending {
      background-color: #6c757d;
      color: white;
    }

    .message-cell {
      max-width: 400px;
      word-wrap: break-word;
      text-align: left !important;
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #666;
    }

    .empty-state i {
      font-size: 4rem;
      color: #ccc;
      margin-bottom: 20px;
    }

    .empty-state h3 {
      color: #999;
      margin-bottom: 10px;
    }

    @media (max-width: 768px) {
      .container {
        padding: 0 15px;
      }

      .card {
        padding: 20px;
      }

      table {
        font-size: 0.85rem;
      }

      th, td {
        padding: 10px 8px;
      }

      .message-cell {
        max-width: 200px;
      }
    }
  </style>
</head>
<body>
  <div class="header">
    <h1><i class="fas fa-list"></i> SMS Logs</h1>
    <p>Holy Family Academy - SMS Notification History</p>
  </div>

  <div class="nav">
    <a href="<?= site_url('SMS') ?>"><i class="fas fa-home"></i> SMS Dashboard</a>
    <a href="<?= site_url('SMS/view_local_logs') ?>"><i class="fas fa-file-alt"></i> Local Logs</a>
    <a href="<?= site_url('SMSLogs') ?>" class="active"><i class="fas fa-list"></i> SMS Logs</a>
    <a href="<?= site_url('SMS/settings') ?>"><i class="fas fa-cog"></i> Settings</a>
    <a href="<?= site_url('Dashboard') ?>"><i class="fas fa-arrow-left"></i> Dashboard</a>
  </div>

  <div class="container">
    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?= $this->session->flashdata('success') ?></span>
      </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <span><?= $this->session->flashdata('error') ?></span>
      </div>
    <?php endif; ?>

    <div class="card">
      <h2><i class="fas fa-chart-bar"></i> Statistics</h2>
      <div class="stats-grid">
        <div class="stat-card">
          <h3><?= $total_logs ?? 0 ?></h3>
          <p>Total Logs</p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #34ce57 100%);">
          <h3><?= $sent_count ?? 0 ?></h3>
          <p>Sent</p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ffcd39 100%);">
          <h3><?= $simulated_count ?? 0 ?></h3>
          <p>Simulated</p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #e4606d 100%);">
          <h3><?= $failed_count ?? 0 ?></h3>
          <p>Failed</p>
        </div>
      </div>
    </div>

    <?php if (empty($logs)): ?>
      <div class="card">
        <div class="empty-state">
          <i class="fas fa-inbox"></i>
          <h3>No SMS logs yet</h3>
          <p>SMS notifications will appear here when students tap their RFID cards.</p>
        </div>
      </div>
    <?php else: ?>
      <div class="card">
        <h2><i class="fas fa-table"></i> SMS Logs</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Student ID</th>
              <th>Guardian Number</th>
              <th>Message</th>
              <th>Status</th>
              <th>Date Sent</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($logs as $log): ?>
              <?php
                // Determine status class based on status value
                $statusLower = strtolower($log->status);
                if ($statusLower === 'sent') {
                  $statusClass = 'status-sent';
                } elseif ($statusLower === 'simulated') {
                  $statusClass = 'status-simulated';
                } elseif ($statusLower === 'failed') {
                  $statusClass = 'status-failed';
                } else {
                  $statusClass = 'status-pending';
                }
              ?>
              <tr>
                <td><?= html_escape($log->id) ?></td>
                <td><?= html_escape($log->student_id) ?></td>
                <td><?= !empty($log->guardian_number) ? html_escape($log->guardian_number) : '<span style="color: #999;">N/A</span>' ?></td>
                <td class="message-cell"><?= html_escape($log->message) ?></td>
                <td>
                  <span class="status-badge <?= $statusClass ?>">
                    <?php
                      // Add emoji based on status
                      $statusLower = strtolower($log->status);
                      if ($statusLower === 'sent') {
                        $emoji = '🟢';
                      } elseif ($statusLower === 'simulated') {
                        $emoji = '🟡';
                      } elseif ($statusLower === 'failed') {
                        $emoji = '🔴';
                      } else {
                        $emoji = '⚪';
                      }
                      echo $emoji . ' ' . html_escape($log->status);
                    ?>
                  </span>
                </td>
                <td><?= date('M d, Y h:i A', strtotime($log->sent_at)) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>

