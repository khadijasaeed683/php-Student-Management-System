<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'Student Management'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #0f0f0f;
      color: #e0e0e0;
      font-family: 'Segoe UI', sans-serif;
    }
    h1 {
      color: #00ff88;
      text-align: center;
      margin-top: 30px;
    }
    a, a:hover {
      color: #00ff88;
      text-decoration: none;
    }
    .container {
      max-width: 900px;
      margin-top: 40px;
      background-color: #1a1a1a;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 255, 100, 0.15);
    }
    table {
      color: #fff;
    }
    thead {
      background-color: #00b36b;
    }
    tr:hover {
      background-color: #262626;
      transition: 0.3s;
    }
    .btn-green {
      background-color: #00b36b;
      border: none;
      color: #fff;
      transition: background-color 0.3s;
    }
    .btn-green:hover {
      background-color: #00ff88;
      color: #000;
    }
  </style>
</head>
<body>
  <div class="container">
