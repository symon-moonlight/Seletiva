<?php
require_once 'config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

header("Location: index.php");
exit;