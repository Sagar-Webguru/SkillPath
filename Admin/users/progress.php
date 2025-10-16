<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("User ID not provided.");
}

// Fetch user info
$user_sql = "SELECT name, email FROM users WHERE user_id = ?";
$user_stmt = $conn->prepare($user_sql);
if (!$user_stmt) {
    die("User query failed: " . $conn->error);
}
$user_stmt->bind_param("i", $id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}

// Fetch progress
$sql = "
    SELECT 
        up.progress_id,
        up.step_number,
        up.status,
        up.updated_at,
        c.name AS career
    FROM progress up
    LEFT JOIN careers c ON up.career_id = c.career_id
    WHERE up.user_id = ?
    ORDER BY up.updated_at DESC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Progress query failed: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container">
    <h2>User Progress: <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Progress ID</th>
            <th>Career</th>
            <th>Step</th>
            <th>Status</th>
            <th>Last Updated</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['progress_id'] ?></td>
                    <td><?= htmlspecialchars($row['career'] ?? '-') ?></td>
                    <td><?= $row['step_number'] ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td><?= $row['updated_at'] ?></td>
                </tr>
            <?php } ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No progress recorded for this user.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
