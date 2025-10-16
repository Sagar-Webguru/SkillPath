<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Invalid ID.</p>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM roadmaps WHERE roadmap_id = ?");
$stmt->execute([$id]);
$roadmap = $stmt->fetch();

if (!$roadmap) {
    echo "<p>Step not found.</p>";
    exit;
}

// Get careers
$careers = $pdo->query("SELECT career_id, name FROM careers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $career_id = $_POST['career_id'];
    $step_number = $_POST['step_number'];
    $step_text = $_POST['step_text'];

    $stmt = $pdo->prepare("UPDATE roadmaps SET career_id = ?, step_number = ?, step_text = ? WHERE roadmap_id = ?");
    $stmt->execute([$career_id, $step_number, $step_text, $id]);

    header("Location: index.php");
    exit;
}
?>

<h2>Edit Roadmap Step</h2>

<form method="post">
    <label>Career:</label><br>
    <select name="career_id" required>
        <?php foreach ($careers as $c): ?>
            <option value="<?= $c['career_id'] ?>" <?= $c['career_id'] == $roadmap['career_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Step Number:</label><br>
    <input type="number" name="step_number" value="<?= $roadmap['step_number'] ?>" required><br><br>

    <label>Step Text:</label><br>
    <textarea name="step_text" rows="4" cols="60" required><?= htmlspecialchars($roadmap['step_text']) ?></textarea><br><br>

    <button type="submit">Save Changes</button>
</form>

<p><a href="index.php">← Back to Roadmaps</a></p>

<?php include '../includes/footer.php'; ?>
