<?php
require '../config/db.php';
require '../includes/auth.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // First check if the career exists
    $stmt = $pdo->prepare("SELECT * FROM careers WHERE career_id = ?");
    $stmt->execute([$career_id]);
    $career = $stmt->fetch();

    if ($career) {
        // Delete the career
        $stmt = $pdo->prepare("DELETE FROM careers WHERE career_id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: index.php");
exit;
