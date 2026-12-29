<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$dsn = 'mysql:host=127.0.0.1;dbname=velo_nador;charset=utf8mb4';

try {
    $pdo = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->query('SELECT modele, prix_jour AS prix FROM velos');
    $velos = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Erreur PDO : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Diagnostic 5</title>
</head>

<body>
    <?php if (empty($velos)): ?>
        <p>Aucune ligne trouvée.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Modèle</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($velos as $velo): ?>
                    <tr>
                        <td><?= htmlspecialchars($velo['modele'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($velo['prix'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>

</html>