<?php
require_once 'config.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';

if (!empty($errors)) {
    foreach ($errors as $e) echo '<p>' . htmlspecialchars($e) . '</p>';
    echo '<p><a href="create.php">Go back</a></p>';
    exit;
}

$sql = 'INSERT INTO students (name, email) VALUES (:name, :email)';
$stmt = $pdo->prepare($sql);
try {
    $stmt->execute(['name' => $name, 'email' => $email]);
    header('Location: index.php'); exit;
} catch (PDOException $e) {
    echo 'Database error: ' . htmlspecialchars($e->getMessage());
}