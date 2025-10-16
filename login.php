<?php 
include "db.php"; 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillPath Finder - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('imglog.jpg') no-repeat center center/cover;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(2px);
        }

        .form-container {
            position: relative;
            z-index: 1;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        h2 {
            color: #1976D2;
            margin-bottom: 10px;
        }

        h3 {
            color: #333;
            margin-bottom: 20px;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 95%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
        }

        input:focus {
            border-color: #1976D2;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #1976D2;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #1565c0;
        }

        .toggle-link {
            display: block;
            margin-top: 15px;
            color: #1976D2;
            cursor: pointer;
        }

        .toggle-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>SkillPath Finder</h2>

    <!-- Signup Form (Initially Hidden) -->
    <div id="signup-form" style="display: none;">
        <h3>Create Account</h3>
        <form method="POST" action="" onsubmit="return validateSignup();">
            <input type="text" id="name" name="name" placeholder="Full Name" required><br>
            <input type="email" id="email" name="email" placeholder="Email" required><br>
            <input type="password" id="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="signup">Signup</button>
        </form>
        <div class="toggle-link" onclick="toggleForms()">Already have an account? Login here</div>
    </div>

    <!-- Login Form -->
    <div id="login-form">
        <h3>Login</h3>
        <form method="POST" action="">
            <input type="email" name="login_email" placeholder="Email" required><br>
            <input type="password" name="login_password" placeholder="Password" required><br>
            <button type="submit" name="login">Login</button>
            <a href="forgot_password.php" style="display:block;margin-top:10px;color:#1976D2;">Forgot Password?</a>
        </form>
        <div class="toggle-link" onclick="toggleForms()">Don't have an account? Create one</div>
    </div>
</div>

<?php
// Handle Signup
if (isset($_POST['signup'])) {
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $pass = trim(mysqli_real_escape_string($conn, $_POST['password']));

    // ✅ Server-side check: password should not contain name (case-insensitive)
    if (stripos($pass, $name) !== false) {
        echo "<script>alert('Password should not contain your name!');</script>";
    } else {
        // ✅ Check if email already exists
        $check_sql = "SELECT * FROM users WHERE email='$email'";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            echo "<script>alert('Email already exists! Please use a different email or login.');</script>";
        } else {
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

            // ✅ Insert new user (user_id auto increments)
            $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_pass')";
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Signup successful! Please login.');</script>";
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        }
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['login_email']);
    $pass = mysqli_real_escape_string($conn, $_POST['login_password']);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('No account found with this email.');</script>";
    }
}
?>

<script>
// Toggle between login and signup
function toggleForms() {
    const signupForm = document.getElementById('signup-form');
    const loginForm = document.getElementById('login-form');
    signupForm.style.display = signupForm.style.display === "none" ? "block" : "none";
    loginForm.style.display = loginForm.style.display === "none" ? "block" : "none";
}

// ✅ Client-side validation before signup
function validateSignup() {
    const name = document.getElementById('name').value.trim().toLowerCase();
    const password = document.getElementById('password').value.trim().toLowerCase();

    if (password.includes(name) && name.length > 2) {
        alert("Password should not contain your name!");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters long!");
        return false;
    }

    return true;
}
</script>

</body>
</html>
