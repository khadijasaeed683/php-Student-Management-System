<?php
require_once 'config.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
$stmt->execute(['id' => $id]);
header('Location: index.php');
exit;