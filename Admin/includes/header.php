<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - SkillPath</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 10%;
            width: 100%;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #222;
            color: white;
            padding: 15px 20px;
        }

        nav {
            margin-top: 10px;
        }

        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            flex: 1; /* fill available height */
            padding: 20px;
            background: #f9f9f9;
        }

        

        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        a.button {
            padding: 6px 12px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        a.button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <header>
        <h1>SkillPath Admin Panel</h1>
        <nav>
            <a href="/SkillPath/Admin/admin_dashboard.php">Dashboard</a>
            <a href="/SkillPath/Admin/careers/">Careers</a>
            <a href="/SkillPath/Admin/resources/">Resources</a>
            <a href="/SkillPath/Admin/questions/">Questions</a>
            <a href="/SkillPath/Admin/choices/">Choices</a>
            <a href=" /SkillPath/Admin/roadmaps/">Roadmaps</a>
            <a href="/SkillPath/Admin/users/">Users</a>
            <a href="/SkillPath/Admin/logout.php" style="float:right;">Logout</a>
        </nav>
    </header>
    <main>
        <!-- Your page content goes here -->
    </main>
    
</body>
</html>
