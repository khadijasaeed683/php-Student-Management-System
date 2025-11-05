<?php
require_once 'config.php';
$title = 'Student List';
require 'header.php';

$stmt = $pdo->query('SELECT id, name, email FROM students ORDER BY id DESC');
$students = $stmt->fetchAll();
?>
<!-- Page-specific styles -->
<style>
  body {
    margin: 0;
    padding: 0;
    background: #0a0a0a;
    color: #e6f9ef;
    font-family: "Segoe UI", Tahoma, Arial, sans-serif;
  }

  /* Project Title Bar */
  .project-header {
    width: 100%;
    background: linear-gradient(90deg, #00b36b, #00ff88);
    color: #06110b;
    text-align: center;
    padding: 16px 0;
    font-size: 26px;
    font-weight: 600;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(0, 255, 136, 0.2);
  }

  /* Container */
  .sm-card {
    max-width: 980px;
    margin: 40px auto 80px auto;
    padding: 22px;
    border-radius: 12px;
    background: linear-gradient(180deg, #0b0b0b 0%, #111111 100%);
    box-shadow: 0 6px 20px rgba(0, 255, 130, 0.06);
  }

  h1.sm-title {
    color: #00ff88;
    font-size: 26px;
    margin: 0 0 18px 0;
    text-align: left;
  }

  .actions {
    display: flex;
    gap: 8px;
    justify-content: center;
  }

  .btn {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
  }

  .btn-add {
    background: linear-gradient(90deg,#00b36b,#00ff88);
    color: #06110b;
    border: none;
  }

  .btn-edit {
    background: #FFC857;
    color: #111;
  }

  .btn-delete {
    background: #ff6b6b;
    color: #111;
  }

  table.sm-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 14px;
    color: #dfffe6;
    font-size: 15px;
  }

  table.sm-table thead th {
    text-align: left;
    padding: 10px 12px;
    background: rgba(0, 179, 107, 0.12);
    color: #bfffd8;
    font-weight: 600;
    border-bottom: 1px solid rgba(255,255,255,0.04);
  }

  table.sm-table tbody td {
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    vertical-align: middle;
  }

  table.sm-table tbody tr:hover {
    background: rgba(255,255,255,0.02);
  }

  .empty-msg {
    padding: 18px;
    border-radius: 8px;
    background: rgba(255,255,255,0.02);
    color: #cbead5;
    margin-top: 10px;
  }

  .top-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 6px;
  }

  /* Footer */
  footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    background: #0d1f17;
    color: #00ff88;
    text-align: center;
    padding: 10px 0;
    font-size: 14px;
    border-top: 1px solid rgba(0, 255, 136, 0.2);
  }

  @media (max-width:720px) {
    .sm-card { padding: 14px; }
    table.sm-table thead { display: none; }
    table.sm-table tbody td { display: block; padding: 10px 8px; }
    table.sm-table tbody tr { margin-bottom: 10px; display: block; border-radius: 8px; background: rgba(255,255,255,0.01); }
    .actions { justify-content: flex-start; }
  }
</style>

<!-- Project Header -->
<div class="project-header">
  Student Management System
</div>

<div class="sm-card">
  <div class="top-row">
    <h1 class="sm-title">All Students</h1>
    <div>
      <a href="create.php" class="btn btn-add">+ Add Student</a>
    </div>
  </div>

  <?php if(empty($students)): ?>
    <div class="empty-msg">
      No students found. <a href="create.php" style="color:#00ff88; text-decoration:underline;">Add one</a>.
    </div>
  <?php else: ?>
    <table class="sm-table" role="table">
      <thead>
        <tr>
          <th style="width:8%;">ID</th>
          <th style="width:34%;">Name</th>
          <th style="width:38%;">Email</th>
          <th style="width:20%;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $s): ?>
          <tr>
            <td><?= $s['id'] ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td>
              <div class="actions" aria-label="row-actions">
                <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this student?')">Delete</a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>


