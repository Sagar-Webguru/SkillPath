<?php
require '../config/db.php';
require '../includes/auth.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM roadmaps WHERE roadmap_id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
