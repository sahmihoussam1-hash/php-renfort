<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$message = '';

if ($id) {
    $pdo = db();

    $check = $pdo->prepare('SELECT COUNT(*) FROM locations WHERE velo_id = :id');
    $check->execute([':id' => $id]);
    $nbLocations = (int) $check->fetchColumn();

    if ($nbLocations > 0) {
        $message = 'Ce vélo a des locations';
    } else {
        $stmt = $pdo->prepare('DELETE FROM velos WHERE id = :id');
        $stmt->execute([':id' => $id]);
        header('Location: liste.php');
        exit;
    }
} else {
    header('Location: liste.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Suppression impossible - Atelier D</title>
</head>

<body>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="liste.php">Retour à la liste</a></p>
</body>

</html>