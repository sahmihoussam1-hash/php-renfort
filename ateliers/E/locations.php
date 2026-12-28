<?php
require_once __DIR__ . '/db.php';

$sql = '
    SELECT
        l.id,
        l.client,
        v.modele,
        l.date_debut,
        l.date_fin,
        l.prix_total
    FROM locations AS l
    INNER JOIN velos AS v ON l.velo_id = v.id
    ORDER BY l.id ASC
';
$locations = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Locations - Atelier E</title>
</head>

<body>
    <h1>Locations</h1>
    <p><a href="louer.php">Nouvelle location</a></p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Client</th>
                <th>Modèle</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Prix total</th>
                <th>Paiement</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($locations as $loc): ?>
                <tr>
                    <td><?= htmlspecialchars($loc['client'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($loc['modele'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($loc['date_debut'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($loc['date_fin'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $loc['prix_total'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><a href="payer.php?id=<?= (int) $loc['id'] ?>">Payer</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>