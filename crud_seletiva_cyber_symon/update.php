<?php
require_once 'config/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (!empty($name) && !empty($email)) {
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([$name, $email, $id]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
} else {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cyber Sec CRUD - Update User</title>
</head>
<body><center>
    <h1>Update User</h1>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" maxlength="100" title="O limite máximo é de 100 caracteres" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" maxlength="254" title="O limite máximo é de 254 caracteres" required><br><br>
        
        <button type="submit">Update</button>
        <a href="index.php">Cancel</a>
    </form>
</center><br>
<footer><center><p>Developed by Symon Morais - WorldSkills Taubaté 2026</p></center></footer>
</body>
</html>