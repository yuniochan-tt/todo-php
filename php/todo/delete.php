<?php
require_once __DIR__ . '/../db/db.php';

$id = $_POST['id'] ?? null;

if ($id !== null && is_numeric($id)) {
    $stmt = $pdo->prepare("DELETE FROM todos WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

}

header('Location: /');
exit;
