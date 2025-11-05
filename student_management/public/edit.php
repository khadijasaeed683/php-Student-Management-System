<?php
require_once 'config.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT id, name, email FROM students WHERE id = :id');
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();
if (!$student) { header('Location: index.php'); exit; }
$title = 'Edit Student';
require 'header.php';
?>
<h1>Edit Student</h1>
<form action="update.php" method="post">
  <input type="hidden" name="id" value="<?= $student['id'] ?>">
  <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required></label><br>
  <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required></label><br>
  <button type="submit">Update</button>
</form>
<?php require 'footer.php'; ?>