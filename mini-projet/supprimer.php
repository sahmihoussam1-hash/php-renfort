<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id && $id > 0) {
    $pdo = db();
    $stmt = $pdo->prepare('DELETE FROM accessoires WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: index.php');
exit;
