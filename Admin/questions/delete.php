<?php
require '../config/db.php';
require '../includes/auth.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM questions WHERE question_id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
