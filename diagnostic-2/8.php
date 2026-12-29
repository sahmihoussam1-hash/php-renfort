<?php

declare(strict_types=1);

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=velo_nador;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

$sql = '
    SELECT
        l.client_nom,
        v.modele,
        l.prix_total
    FROM locations AS l
    INNER JOIN velos AS v ON v.id = l.velo_id
    ORDER BY l.id
';

$locations = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Diagnostic 2 - Test 8</title>
</head>

<body>
    <h1>Locations</h1>
    <ul>
        <?php foreach ($locations as $loc): ?>
            <li>
                <?= htmlspecialchars((string) $loc['client_nom'], ENT_QUOTES, 'UTF-8') ?>
                — <?= htmlspecialchars((string) $loc['modele'], ENT_QUOTES, 'UTF-8') ?>
                — <?= htmlspecialchars((string) $loc['prix_total'], ENT_QUOTES, 'UTF-8') ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
<!-- // -->
</html>