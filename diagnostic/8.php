<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$dsn = 'mysql:host=127.0.0.1;dbname=velo_nador;charset=utf8mb4';

try {
    $pdo = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $sql = '
        SELECT
            l.client AS client,
            v.modele AS modele,
            l.prix_total AS prix_total
        FROM locations l
        JOIN velos v ON l.velo_id = v.id
    ';

    $stmt = $pdo->query($sql);
    $locations = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Erreur PDO : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Diagnostic 8 - Locations</title>
</head>
<body>
    <h1>Locations</h1>

    <?php if (empty($locations)): ?>
        <p>Aucune location trouvée.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Modèle</th>
                    <th>Prix total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($locations as $loc): ?>
                    <tr>
                        <td><?= htmlspecialchars($loc['client'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($loc['modele'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $loc['prix_total'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>