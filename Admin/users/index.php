<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

// Get filters from request
$search = $_GET['search'] ?? '';
$role   = $_GET['role'] ?? '';

// Base query
$sql = "SELECT user_id, name, email, role FROM users WHERE 1=1";

// Add search filter
if (!empty($search)) {
    $searchTerm = "%" . $conn->real_escape_string($search) . "%";
    $sql .= " AND (name LIKE '$searchTerm' OR email LIKE '$searchTerm')";
}

// Add role filter
if (!empty($role)) {
    $role = $conn->real_escape_string($role);
    $sql .= " AND role = '$role'";
}

$sql .= " ORDER BY user_id DESC";

$result = $conn->query($sql);
?>

<div class="container">
    <h2>Manage Users</h2>

    <!-- Search and Filter Form -->
    <form method="get" style="margin-bottom:20px;">
        <input type="text" name="search" placeholder="Search by name or email" 
               value="<?= htmlspecialchars($search) ?>">
        
        <select name="role">
            <option value="">-- Filter by Role --</option>
            <option value="admin" <?= $role=='admin'?'selected':'' ?>>Admin</option>
            <option value="user" <?= $role=='user'?'selected':'' ?>>User</option>
            <option value="moderator" <?= $role=='moderator'?'selected':'' ?>>Moderator</option>
        </select>
        
        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
    </form>

    <!-- User Table -->
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['user_id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['role']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['user_id'] ?>">Edit</a> | 
                        <a href="delete.php?id=<?= $row['user_id'] ?>" 
                           onclick="return confirm('Are you sure you want to delete this user?');">
                           Delete
                        </a> |
                        <a href="progress.php?id=<?= $row['user_id'] ?>">Progress</a>
                    </td>
                </tr>
            <?php } ?>
        <?php else: ?>
            <tr><td colspan="5">No users found.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
