<?php
require '../config/db.php';
require '../includes/auth.php';
include '../includes/header.php';

// Fetch choices and join with question
$stmt = $pdo->query("
    SELECT ch.*, q.text 
    FROM choices ch
    LEFT JOIN questions q ON ch.question_id = q.question_id
    ORDER BY ch.choice_id ASC
");
$choices = $stmt->fetchAll();
?>

<h2>Choices</h2>
<a href="add.php" class="button">+ Add New Choice</a>

<table>
    <tr>
        <th>ID</th>
        <th>Question</th>
        <th>Choice Text</th>
        <th>IT</th>
        <th>Commerce</th>
        <th>Arts</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($choices as $choice): ?>
        <tr>
            <td><?= $choice['choice_id'] ?></td>
            <td><?= htmlspecialchars($choice['text']) ?></td>
            <td><?= htmlspecialchars($choice['choice_text']) ?></td>
            <td><?= $choice['score_it'] ?></td>
            <td><?= $choice['score_commerce'] ?></td>
            <td><?= $choice['score_arts'] ?></td>
            <td>
                <a href="edit.php?id=<?= $choice['choice_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $choice['choice_id'] ?>" onclick="return confirm('Delete this choice?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
