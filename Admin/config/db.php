<?php
$host = "localhost"; // usually localhost
$user = "root";      // your MySQL username (root for XAMPP)
$pass = "";          // your MySQL password (empty by default in XAMPP)
$dbname = "skillpathweb"; // your actual DB name

// MySQLi connection (optional if only using PDO)
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("MySQLi Connection failed: " . mysqli_connect_error());
}

// PDO connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("PDO Connection failed: " . $e->getMessage());
}
?>
