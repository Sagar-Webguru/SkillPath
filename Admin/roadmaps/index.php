<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

// Fetch all roadmaps with career name
$stmt = $pdo->query("
    SELECT r.*, c.name AS career_name 
    FROM roadmap r
    LEFT JOIN careers c ON r.career_id = c.career_id
    ORDER BY c.name ASC, r.step_number ASC
");
$roadmaps = $stmt->fetchAll();
?>

<h2>Career Roadmaps</h2>
<a href="add.php" class="button">+ Add Roadmap Step</a>

<table>
    <tr>
        <th>ID</th>
        <th>Career</th>
        <th>Step #</th>
        <th>Step Text</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($roadmaps as $r): ?>
        <tr>
            <td><?= $r['roadmap_id'] ?></td>
            <td><?= htmlspecialchars($r['career_name']) ?></td>
            <td><?= $r['step_number'] ?></td>
            <td><?= htmlspecialchars($r['step_text']) ?></td>
            <td>
                <a href="edit.php?id=<?= $r['roadmap_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $r['roadmap_id'] ?>" onclick="return confirm('Delete this step?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
