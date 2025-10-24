<?php
include '../includes/auth.php';
include '../includes/db.php';
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM destinations WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header('Location: dashboard.php');
exit;
?>