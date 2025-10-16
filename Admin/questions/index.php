<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

$stmt = $pdo->query("SELECT * FROM questions");
$questions = $stmt->fetchAll();
?>

<h2>Questions</h2>
<a href="add.php" class="button">+ Add New Question</a>

<table>
    <tr>
        <th>ID</th>
        <th>Question Text</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($questions as $q): ?>
        <tr>
            <td><?= $q['question_id'] ?></td>
            <td><?= htmlspecialchars($q['text']) ?></td>
            <td>
                <a href="edit.php?id=<?= $q['question_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $q['question_id'] ?>" onclick="return confirm('Delete this question?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
