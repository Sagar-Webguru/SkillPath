<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

// Fetch questions for dropdown
$questions = $pdo->query("SELECT question_id, text FROM questions")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_id = $_POST['question_id'];
    $choice_text = $_POST['choice_text'];
    $score_it = $_POST['score_it'] ?? 0;
    $score_commerce = $_POST['score_commerce'] ?? 0;
    $score_arts = $_POST['score_arts'] ?? 0;

    $stmt = $pdo->prepare("INSERT INTO choices (question_id, choice_text, score_it, score_commerce, score_arts) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$question_id, $choice_text, $score_it, $score_commerce, $score_arts]);

    header("Location: index.php");
    exit;
}
?>

<h2>Add New Choice</h2>

<form method="post">
    <label>Question:</label><br>
    <select name="question_id" required>
        <option value="">-- Select Question --</option>
        <?php foreach ($questions as $q): ?>
            <option value="<?= $q['question_id'] ?>"><?= htmlspecialchars($q['text']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Choice Text:</label><br>
    <textarea name="choice_text" rows="3" cols="50" required></textarea><br><br>

    <label>Score IT:</label><br>
    <input type="number" name="score_it" value="0"><br><br>

    <label>Score Commerce:</label><br>
    <input type="number" name="score_commerce" value="0"><br><br>

    <label>Score Arts:</label><br>
    <input type="number" name="score_arts" value="0"><br><br>

    <button type="submit">Add Choice</button>
</form>

<p><a href="index.php">← Back to Choices</a></p>

<?php include '../includes/footer.php'; ?>
