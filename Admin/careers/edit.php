<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Invalid career ID.</p>";
    exit;
}

// Get existing career
$stmt = $pdo->prepare("SELECT * FROM careers WHERE career_id = ?");
$stmt->execute([$id]);
$career = $stmt->fetch();

if (!$career) {
    echo "<p>Career not found.</p>";
    exit;
}

// Update if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare("UPDATE careers SET name = ?, category = ?, description = ? WHERE career_id = ?");
    $stmt->execute([$name, $category, $description, $id]);

    header("Location: index.php");
    exit;
}
?>

<h2>Edit Career</h2>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($career['name']) ?>" required><br><br>

    <label>Category:</label><br>
    <input type="text" name="category" value="<?= htmlspecialchars($career['category']) ?>"><br><br>

    <label>Description:</label><br>
    <textarea name="description" rows="5" cols="40"><?= htmlspecialchars($career['description']) ?></textarea><br><br>

    <button type="submit">Save Changes</button>
</form>

<p><a href="index.php">← Back to Careers</a></p>

<?php include '../includes/footer.php'; ?>
