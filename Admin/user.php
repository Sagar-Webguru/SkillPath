<?php
session_start();
include "db.php";

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Delete user
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $sql = "DELETE FROM users WHERE user_id = $delete_id";
    mysqli_query($conn, $sql);
    header("Location: user.php");
    exit;
}

// Fetch all users
$sql = "SELECT user_id, name, email, role FROM users ORDER BY user_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0; padding: 20px;
    }
    h2 {
        text-align: center;
    }
    table {
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    th {
        background: #1976D2;
        color: white;
    }
    a.btn {
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        margin: 2px;
        display: inline-block;
    }
    .edit {
        background: #28a745;
        color: white;
    }
    .delete {
        background: #dc3545;
        color: white;
    }
    .add {
        background: #007bff;
        color: white;
        float: right;
        margin-right: 5%;
        margin-bottom: 10px;
    }
</style>
</head>
<body>

<h2>Manage Users (Admin Panel)</h2>

<a href="add_user.php" class="btn add">+ Add User</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo ucfirst($row['role']); ?></td>
        <td>
            <a href="edit_user.php?id=<?php echo $row['user_id']; ?>" class="btn edit">Edit</a>
            <a href="user.php?delete=<?php echo $row['user_id']; ?>" class="btn delete" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
