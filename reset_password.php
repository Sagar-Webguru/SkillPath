<?php
include "db.php";
session_start();

if (!isset($_GET['token'])) {
    die("Invalid or missing reset token.");
}

$token = mysqli_real_escape_string($conn, $_GET['token']);
$result = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token'");
if (mysqli_num_rows($result) != 1) {
    die("Invalid or expired token.");
}

if (isset($_POST['password'])) {
    $newPass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password='$newPass', reset_token=NULL WHERE reset_token='$token'");
    echo "<script>alert('Password reset successful! You can now log in.'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f5f7fb;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
form {
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
input[type="password"], button {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border-radius: 5px;
  border: 1px solid #ccc;
}
button {
  background: #1976d2;
  color: white;
  border: none;
}
</style>
</head>
<body>

<form method="POST">
  <h2>Reset Your Password</h2>
  <input type="password" name="password" placeholder="New Password" required>
  <button type="submit">Update Password</button>
</form>

</body>
</html>
