<?php
require '../config/db.php';

include '../includes/header.php';

$stmt = $pdo->query("SELECT * FROM careers");
$careers = $stmt->fetchAll();
?>

<h2>Careers</h2>
<a href="add.php">+ Add New Career</a>
<table border="1" cellpadding="5" cellspacing="0">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Description</th>
    <th>Actions</th>
  </tr>
  <?php foreach ($careers as $career): ?>
    <tr>
      <td><?= $career['career_id'] ?></td>
      <td><?= htmlspecialchars($career['name']) ?></td>
      <td><?= htmlspecialchars($career['category']) ?></td>
      <td><?= htmlspecialchars($career['description']) ?></td>
      <td>
        <a href="edit.php?id=<?= $career['career_id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $career['career_id'] ?>" onclick="return confirm('Delete this career?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
