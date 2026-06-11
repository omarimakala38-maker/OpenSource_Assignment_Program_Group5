<?php
require_once 'config.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $sql = "DELETE FROM projects WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}

header("Location: index.php");
exit();
?>