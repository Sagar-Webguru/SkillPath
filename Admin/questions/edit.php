<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Invalid question ID.</p>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM questions WHERE question_id = ?");
$stmt->execute([$id]);
$question = $stmt->fetch();

if (!$question) {
    echo "<p>Question not found.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_text = $_POST['question'];

    $stmt = $pdo->prepare("UPDATE questions SET text = ? WHERE question_id = ?");
    $stmt->execute([$question_text, $id]);

    header("Location: index.php");
    exit;
}
?>

<h2>Edit Question</h2>

<form method="post">
    <label>Question Text:</label><br>
    <textarea name="question" rows="4" cols="60" required><?= htmlspecialchars($question['text']) ?></textarea>
    <br><br>
    <button type="submit">Save Changes</button>
</form>

<p><a href="index.php">← Back to Questions</a></p>

<?php include '../includes/footer.php'; ?>
