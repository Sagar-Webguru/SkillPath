<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Invalid choice ID.</p>";
    exit;
}

// Fetch current choice
$stmt = $pdo->prepare("SELECT * FROM choices WHERE choice_id = ?");
$stmt->execute([$id]);
$choice = $stmt->fetch();

if (!$choice) {
    echo "<p>Choice not found.</p>";
    exit;
}

// Fetch all questions
$questions = $pdo->query("SELECT question_id, question_id FROM questions")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_id = $_POST['question_id'];
    $choice_text = $_POST['choice_text'];
    $score_it = $_POST['score_it'] ?? 0;
    $score_commerce = $_POST['score_commerce'] ?? 0;
    $score_arts = $_POST['score_arts'] ?? 0;

    $stmt = $pdo->prepare("UPDATE choices SET question_id = ?, choice_text = ?, score_it = ?, score_commerce = ?, score_arts = ? WHERE choice_id = ?");
    $stmt->execute([$question_id, $choice_text, $score_it, $score_commerce, $score_arts, $id]);

    header("Location: index.php");
    exit;
}
?>

<h2>Edit Choice</h2>

<form method="post">
    <label>Question:</label><br>
    <select name="question_id" required>
        <?php foreach ($questions as $q): ?>
            <option value="<?= $q['question_id'] ?>" <?= $q['question_id'] == $choice['question_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($q['question_id']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Choice Text:</label><br>
    <textarea name="choice_text" rows="3" cols="50" required><?= htmlspecialchars($choice['choice_text']) ?></textarea><br><br>

    <label>Score IT:</label><br>
    <input type="number" name="score_it" value="<?= $choice['score_it'] ?>"><br><br>

    <label>Score Commerce:</label><br>
    <input type="number" name="score_commerce" value="<?= $choice['score_commerce'] ?>"><br><br>

    <label>Score Arts:</label><br>
    <input type="number" name="score_arts" value="<?= $choice['score_arts'] ?>"><br><br>

    <button type="submit">Save Changes</button>
</form>

<p><a href="index.php">← Back to Choices</a></p>

<?php include '../includes/footer.php'; ?>
