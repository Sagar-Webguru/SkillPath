<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="styles.css"> <!-- Your CSS file -->
</head>
<body>
    <header>
        <div class="logo">
            <a href="index.php">SkillPath</a> <!-- Logo linking to homepage -->
        </div>

        <nav>
            <ul>
                <!-- If the user is logged in, show the following options -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="quiz.php">Take Quiz</a></li>
                    <li><a href="results.php">My Results</a></li>
                    <li><a href="resources.php">Resources</a></li>
                    <li><a href="roadmap.php">Roadmap</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <!-- If the user is not logged in, show Login and Register options -->
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
