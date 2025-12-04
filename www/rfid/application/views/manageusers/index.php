<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Users - RFID System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --main-green: #2e8b57;
      --light-green: #d7f5dd;
      --accent-yellow: #ffd54f;
      --light-yellow: #fff8e1;
      --white: #ffffff;
      --shadow: rgba(0, 0, 0, 0.15);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #f2fdf2;
      color: #333;
    }

    header {
      background-color: var(--main-green);
      color: var(--white);
      padding: 25px;
      text-align: center;
      box-shadow: 0 4px 6px var(--shadow);
    }

    nav {
      display: flex;
      justify-content: center;
      gap: 20px;
      padding: 15px;
      background-color: #3fa66a;
      box-shadow: 0 4px 6px var(--shadow);
    }

    nav a {
      text-decoration: none;
      color: var(--white);
      font-weight: 600;
      padding: 10px 16px;
      border-radius: 8px;
      transition: transform 0.2s, background-color 0.3s;
    }

    nav a:hover {
      background-color: var(--accent-yellow);
      color: #333;
      transform: translateY(-3px);
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 30px;
    }

    .card {
      background: var(--white);
      border-radius: 16px;
      padding: 25px;
      box-shadow: 0 10px 20px var(--shadow);
    }

    .card h2 {
      margin-bottom: 20px;
      color: var(--main-green);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      box-shadow: 0 0 12px var(--shadow);
    }

    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: var(--light-yellow);
      color: #333;
    }

    td {
      background-color: #fcfcfc;
    }

    .badge {
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: bold;
      display: inline-block;
    }

    .badge.admin {
      background-color: #2e8b57;
      color: white;
    }

    .badge.teacher {
      background-color: #ffd54f;
      color: #333;
    }

    .badge.staff {
      background-color: #e0e0e0;
      color: #444;
    }

    .actions button {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      margin: 0 5px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.2s;
    }

    .actions .edit-btn {
      background-color: #4caf50;
      color: white;
    }

    .actions .edit-btn:hover {
      background-color: #45a045;
    }

    .actions .delete-btn {
      background-color: #f44336;
      color: white;
    }

    .actions .delete-btn:hover {
      background-color: #d32f2f;
    }
  </style>
</head>
<body>

<header>
  <h1>Manage Users</h1>
</header>

<nav>
<a class="nav-link" href="<?= site_url('Dashboard')?>">Dashboard</a>
  <a href="student-logs.html">Student Logs</a>
  <a href="#">Send SMS</a>
  <a href="#">Reports</a>
  <a href="#">Logout</a>
</nav>

<div class="container">
  <div class="card">
    <h2>User List</h2>
    <table>
      <thead>
        <tr>
          <th>Full Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Juan Dela Cruz</td>
          <td>juan@school.edu.ph</td>
          <td><span class="badge admin">Admin</span></td>
          <td>Active</td>
          <td class="actions">
            <button class="edit-btn">Edit</button>
            <button class="delete-btn">Delete</button>
          </td>
        </tr>
        <tr>
          <td>Maria Santos</td>
          <td>maria@school.edu.ph</td>
          <td><span class="badge teacher">Teacher</span></td>
          <td>Active</td>
          <td class="actions">
            <button class="edit-btn">Edit</button>
            <button class="delete-btn">Delete</button>
          </td>
        </tr>
        <tr>
          <td>Carlos Reyes</td>
          <td>carlos@school.edu.ph</td>
          <td><span class="badge staff">Staff</span></td>
          <td>Inactive</td>
          <td class="actions">
            <button class="edit-btn">Edit</button>
            <button class="delete-btn">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
