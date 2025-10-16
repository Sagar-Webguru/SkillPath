<?php
require 'config/db.php';
require 'includes/auth.php';
include 'includes/header.php';
?>

<style>
    <style>
    .dashboard {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        text-align: center;
    }

    .dashboard h2 {
        font-size: 36px;
        margin-bottom: 40px;
    }

    .dashboard-cards {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: space-around;
    }

    .dashboard-card {
        width: 250px;
        background-color: #f4f4f4;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .dashboard-card h3 {
        font-size: 24px;
        margin-bottom: 10px;
    }

    .dashboard-card p {
        font-size: 14px;
        margin-bottom: 20px;
    }

    .dashboard-card a {
        display: inline-block;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
    }

    .dashboard-card a:hover {
        background-color: #0056b3;
    }
</style>

</style>
<div class="dashboard">
    <h2>Welcome to the SkillPath Admin Panel</h2>
    
    <div class="dashboard-cards">
        <!-- Careers Section -->
        <div class="dashboard-card">
            <h3>Careers</h3>
            <p>Manage careers available for users to explore.</p>
            <a href="careers/index.php" class="button">Go to Careers</a>
        </div>

        <!-- Resources Section -->
        <div class="dashboard-card">
            <h3>Resources</h3>
            <p>Manage resources for each career.</p>
            <a href="resources/index.php" class="button">Go to Resources</a>
        </div>

        <!-- Questions Section -->
        <div class="dashboard-card">
            <h3>Questions</h3>
            <p>Manage questions for quizzes or career suggestions.</p>
            <a href="questions/index.php" class="button">Go to Questions</a>
        </div>

        <!-- Choices Section -->
        <div class="dashboard-card">
            <h3>Choices</h3>
            <p>Manage multiple-choice answers linked to questions.</p>
            <a href="choices/index.php" class="button">Go to Choices</a>
        </div>

        <!-- Roadmaps Section -->
        <div class="dashboard-card">
            <h3>Roadmaps</h3>
            <p>Manage career roadmaps and steps to success.</p>
            <a href="roadmaps/index.php" class="button">Go to Roadmaps</a>
        </div>

        <!-- Users Section -->
        <div class="dashboard-card">
            <h3>Users</h3>
            <p>Manage users who are using the system.</p>
            <a href="users/user.php" class="button">Go to Users</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
