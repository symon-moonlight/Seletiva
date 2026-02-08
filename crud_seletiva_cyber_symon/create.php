<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (!empty($name) && !empty($email)) {
        $sql = "INSERT INTO users (name, email) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([$name, $email]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cyber Sec CRUD - Create User</title>
</head>
<body><center>
    <h1>Add New User</h1>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" maxlength="100" title="O limite máximo é de 100 caracteres" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" maxlength="254" title="O limite máximo é de 254 caracteres" required><br><br>
        
        <button type="submit">Save</button>
        <a href="index.php">Cancel</a>
    </form>
</center><br>
<footer><center><p>Developed by Symon Morais - WorldSkills Taubaté 2026</p></center></footer>
</body>
</html>