<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<p>Invalid resource ID.</p>";
    exit;
}

// Get current resource
$stmt = $pdo->prepare("SELECT * FROM resources WHERE resource_id = ?");
$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    echo "<p>Resource not found.</p>";
    exit;
}

// Fetch careers for dropdown
$careers = $pdo->query("SELECT career_id, name FROM careers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $career_id = $_POST['career_id'];
    $title = $_POST['title'];
    $url = $_POST['url'];
    $type = $_POST['type'];

    $stmt = $pdo->prepare("UPDATE resources SET career_id = ?, title = ?, url = ?, type = ? WHERE resource_id = ?");
    $stmt->execute([$career_id, $title, $url, $type, $id]);

    header("Location: index.php");
    exit;
}
?>

<h2>Edit Resource</h2>

<form method="post">
    <label>Career:</label><br>
    <select name="career_id" required>
        <?php foreach ($careers as $c): ?>
            <option value="<?= $c['career_id'] ?>" <?= $c['career_id'] == $resource['career_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Title:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($resource['title']) ?>" required><br><br>

    <label>URL:</label><br>
    <input type="url" name="url" value="<?= htmlspecialchars($resource['url']) ?>" required><br><br>

    <label>Type:</label><br>
    <input type="text" name="type" value="<?= htmlspecialchars($resource['type']) ?>"><br><br>

    <button type="submit">Save Changes</button>
</form>

<p><a href="index.php">← Back to Resources</a></p>

<?php include '../includes/footer.php'; ?>
