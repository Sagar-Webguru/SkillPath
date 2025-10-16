<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("User ID not provided.");
}

// Fetch user details
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role'];

    $update = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE user_id=?");
    $update->bind_param("sssi", $name, $email, $role, $id);
    
    if ($update->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating user: " . $conn->error;
    }
}
?>

<div class="container">
    <h2>Edit User</h2>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select><br><br>

        <button type="submit">Update</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
