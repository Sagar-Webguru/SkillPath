<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO careers (name, category, description) VALUES (?, ?, ?)");
    $stmt->execute([$name, $category, $description]);

    header("Location: index.php");
    exit;
}
?>

<h2>Add New Career</h2>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Category:</label><br>
    <input type="text" name="category"><br><br>

    <label>Description:</label><br>
    <textarea name="description" rows="5" cols="40"></textarea><br><br>

    <button type="submit">Add Career</button>
</form>

<p><a href="index.php">← Back to Careers</a></p>

<?php include '../includes/footer.php'; ?>
