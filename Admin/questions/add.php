<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_text = $_POST['text'];

    $stmt = $pdo->prepare("INSERT INTO questions (text) VALUES (?)");
    $stmt->execute([$question_text]);

    header("Location: index.php");
    exit;
}
?>
<h2>Add New Question</h2>

<form method="post">
    <label>Question Text:</label><br>
    <textarea name="text" rows="4" cols="60" required></textarea><br><br>
    <button type="submit">Add Question</button>
</form>

<p><a href="index.php">← Back to Questions</a></p>

<?php include '../includes/footer.php'; ?>
