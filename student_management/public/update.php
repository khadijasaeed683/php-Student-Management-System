<?php
require_once 'config.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
if (!$id || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Invalid input.'; exit;
}

$sql = 'UPDATE students SET name = :name, email = :email WHERE id = :id';
$stmt = $pdo->prepare($sql);
try {
    $stmt->execute(['name' => $name, 'email' => $email, 'id' => $id]);
    header('Location: index.php'); exit;
} catch (PDOException $e) {
    echo 'Database error: ' . htmlspecialchars($e->getMessage());
}