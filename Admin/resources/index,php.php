<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

// Join to get career name
$stmt = $pdo->query("
    SELECT r.resource_id, r.title, r.url, r.type, c.name AS career_name 
    FROM resources r
    LEFT JOIN careers c ON r.career_id = c.career_id
");
$resources = $stmt->fetchAll();
?>

<h2>Resources</h2>
<a href="add.php" class="button">+ Add New Resource</a>
<table>
    <tr>
        <th>ID</th>
        <th>Career</th>
        <th>Title</th>
        <th>URL</th>
        <th>Type</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($resources as $res): ?>
        <tr>
            <td><?= $res['resource_id'] ?></td>
            <td><?= htmlspecialchars($res['career_name']) ?></td>
            <td><?= htmlspecialchars($res['title']) ?></td>
            <td><a href="<?= htmlspecialchars($res['url']) ?>" target="_blank">Visit</a></td>
            <td><?= htmlspecialchars($res['type']) ?></td>
            <td>
                <a href="edit.php?id=<?= $res['resource_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $res['resource_id'] ?>" onclick="return confirm('Delete this resource?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
