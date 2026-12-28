<?php
require_once __DIR__ . '/db.php';

$pdo = db();
$velos = $pdo->query('SELECT id, modele, reference, prix_jour FROM velos ORDER BY id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des vélos - Atelier C</title>
</head>

<body>
    <h1>Liste des vélos</h1>
    <p><a href="ajouter.php">Ajouter un vélo</a></p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Modèle</th>
                <th>Référence</th>
                <th>Prix / jour</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($velos as $velo): ?>
                <tr>
                    <td><?= htmlspecialchars($velo['modele'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($velo['reference'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $velo['prix_jour'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>