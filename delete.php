<?php
require 'config.php';
requireLogin();

$id = $_GET['id'] ?? null;

if ($id) {
    if ($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
    }
}
header("Location: index.php");
exit;
?>