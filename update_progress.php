<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) { exit("Unauthorized"); }

$user_id = $_SESSION['user_id'];
$career_id = (int)$_POST['career_id'];
$step_number = (int)$_POST['step_number'];
$status = $_POST['status'];

$sql = "INSERT INTO progress (user_id, career_id, step_number, status)
        VALUES ($user_id, $career_id, $step_number, '$status')
        ON DUPLICATE KEY UPDATE status = '$status', updated_at = NOW()";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
