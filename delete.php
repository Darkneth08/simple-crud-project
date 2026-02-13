<?php
require_once 'pdo.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    header("Location: view.php?deleted=1");
    exit;
} else {
    header("Location: view.php");
    exit;
}
?>