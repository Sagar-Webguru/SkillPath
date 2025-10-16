<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

// Fetch careers for dropdown
$careers = $pdo->query("SELECT career_id, name FROM careers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $career_id = $_POST['career_id'];
    $title = $_POST['title'];
    $url = $_POST['url'];
    $type = $_POST['type'];

    $stmt = $pdo->prepare("INSERT INTO resources (career_id, title, url, type) VALUES (?, ?, ?, ?)");
    $stmt->execute([$career_id, $title, $url, $type]);

    header("Location: index.php");
    exit;
}
?>

<h2>Add New Resource</h2>

<form method="post">
    <label>Career:</label><br>
    <select name="career_id" required>
        <option value="">-- Select Career --</option>
        <?php foreach ($careers as $c): ?>
            <option value="<?= $c['career_id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>URL:</label><br>
    <input type="url" name="url" required><br><br>

    <label>Type:</label><br>
    <input type="text" name="type"><br><br>

    <button type="submit">Add Resource</button>
</form>

<p><a href="index.php">← Back to Resources</a></p>

<?php include '../includes/footer.php'; ?>
