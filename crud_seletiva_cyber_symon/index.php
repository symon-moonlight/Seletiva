<?php
require_once 'config/db.php';

$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cyber Sec CRUD - Users List</title>
<style>
    table {
        width: 80%;
        table-layout: fixed;
        word-wrap: break-word;
    }

    th, td {
        padding: 10px;
        text-align: center;
    }
</style>
</head>
<body><center>
    <h1>Users List</h1>
    <a href="create.php">Add New User</a>
    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['id']); ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                <td>
                    <a href="update.php?id=<?php echo $user['id']; ?>">Update</a> | 
                    <a href="delete.php?id=<?php echo $user['id']; ?>" onclick="confirmDelete(event, <?php echo $user['id']; ?>)">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="js/main.js"></script>
</center><br></body>
<footer><center><p>Developed by Symon Morais - WorldSkills Taubaté 2026</p></center></footer>
</html>