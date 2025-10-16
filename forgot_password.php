<?php
include "db.php";
session_start();

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($result) == 1) {
        $token = bin2hex(random_bytes(16)); // unique reset token
        mysqli_query($conn, "UPDATE users SET reset_token='$token' WHERE email='$email'");
        
        $resetLink = "http://localhost/skillpath/reset_password.php?token=$token";
        
        echo "<script>alert('Password reset link: $resetLink');</script>"; 
        // In real project → mail($email, "Password Reset", "Click here: $resetLink");
    } else {
        echo "<script>alert('No account found with that email');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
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
input[type="email"], button {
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
a { text-decoration: none; color: #1976d2; }
</style>
</head>
<body>

<form method="POST">
  <h2>Forgot Password</h2>
  <p>Enter your registered email</p>
  <input type="email" name="email" required placeholder="Enter your email">
  <button type="submit">Send Reset Link</button>
  <p><a href="login.php">Back to Login</a></p>
</form>

</body>
</html>
