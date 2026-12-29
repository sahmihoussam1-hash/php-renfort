<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';

$pdo = db();
$accessoires = $pdo->query(
    'SELECT id, nom, prix_jour, stock FROM accessoires ORDER BY id ASC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accessoires - Mini-projet</title>
</head>

<body>
    <h1>Accessoires</h1>
    <p><a href="ajouter.php">Ajouter un accessoire</a></p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix / jour</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($accessoires as $item): ?>
                <tr>
                    <td><?= e((string) $item['nom']) ?></td>
                    <td><?= e(formaterPrixMad((int) $item['prix_jour'])) ?></td>
                    <td>
                        <?php if ((int) $item['stock'] === 0): ?>
                            Rupture
                        <?php else: ?>
                            <?= e((string) (int) $item['stock']) ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="modifier.php?id=<?= (int) $item['id'] ?>">Modifier</a>
                        <form method="post" action="supprimer.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>