<?php
require_once('config.php');

if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $connect->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: dashboard.php?success=Përdoruesi u fshi me sukses!");
exit;
?>
