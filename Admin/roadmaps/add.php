<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

// Get careers for dropdown
$careers = $pdo->query("SELECT career_id, name FROM careers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $career_id = $_POST['career_id'];
    $step_number = $_POST['step_number'];
    $step_text = $_POST['step_text'];

    $stmt = $pdo->prepare("INSERT INTO roadmaps (career_id, step_number, step_text) VALUES (?, ?, ?)");
    $stmt->execute([$career_id, $step_number, $step_text]);

    header("Location: index.php");
    exit;
}
?>

<h2>Add Roadmap Step</h2>

<form method="post">
    <label>Career:</label><br>
    <select name="career_id" required>
        <option value="">-- Select Career --</option>
        <?php foreach ($careers as $c): ?>
            <option value="<?= $c['career_id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Step Number:</label><br>
    <input type="number" name="step_number" required><br><br>

    <label>Step Text:</label><br>
    <textarea name="step_text" rows="4" cols="60" required></textarea><br><br>

    <button type="submit">Add Step</button>
</form>

<p><a href="index.php">← Back to Roadmaps</a></p>

<?php include '../includes/footer.php'; ?>
