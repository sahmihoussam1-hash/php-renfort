<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id) {
    $pdo = db();
    $stmt = $pdo->prepare('DELETE FROM velos WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: liste.php');
exit;
