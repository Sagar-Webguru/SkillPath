<?php
session_start();
include "../db.php"; // Your DB connection file

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM admins WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_name'] = $admin['name'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | SkillPath Finder</title>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
  }

  body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #1976d2, #42a5f5);
    overflow: hidden;
  }

  .login-container {
    position: relative;
    background: #fff;
    padding: 40px 35px;
    width: 350px;
    border-radius: 12px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.15);
    animation: fadeInUp 0.8s ease;
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(40px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .login-container h2 {
    text-align: center;
    color: #1976d2;
    margin-bottom: 25px;
  }

  .input-box {
    position: relative;
    margin-bottom: 20px;
  }

  .input-box input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
    font-size: 15px;
    transition: 0.3s;
  }

  .input-box input:focus {
    border-color: #1976d2;
    box-shadow: 0 0 6px rgba(25,118,210,0.3);
  }

  button {
    width: 100%;
    padding: 12px;
    background: #1976d2;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
  }

  button:hover {
    background: #125ca1;
    transform: translateY(-2px);
  }

  .error {
    color: #d32f2f;
    background: #ffebee;
    border: 1px solid #ffcdd2;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
  }

  .footer {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
    color: #555;
  }

  .footer a {
    color: #1976d2;
    text-decoration: none;
  }

  .footer a:hover {
    text-decoration: underline;
  }

</style>
</head>
<body>

<div class="login-container">
  <h2>Admin Login</h2>

  <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
      <div class="input-box">
          <input type="text" name="email" placeholder="Enter Email" required>
      </div>
      <div class="input-box">
          <input type="password" name="password" placeholder="Enter Password" required>
      </div>
      <button type="submit">Login</button>
  </form>

  <div class="footer">
      <p>← <a href="../login.php">Back to User Login</a></p>
  </div>
</div>

<script>
  // Simple animation when page loads
  document.body.style.opacity = "0";
  window.addEventListener("load", () => {
    document.body.style.transition = "opacity 0.5s";
    document.body.style.opacity = "1";
  });
</script>

</body>
</html>
