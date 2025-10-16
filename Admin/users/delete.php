<?php
require '../config/db.php';
require '../includes/auth.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("User ID not provided.");
}

$sql = "DELETE FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Error deleting user: " . $conn->error;
}
