<?php
require_once __DIR__ . '/db.php';

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

$pdo = db();
$velos = $pdo->query('SELECT id, modele, reference, prix_jour FROM velos ORDER BY id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des vélos - Atelier F</title>
</head>

<body>
    <h1>Liste des vélos</h1>
    <p><a href="recherche.php">Rechercher un vélo</a></p>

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
                    <td><?= e((string) $velo['modele']) ?></td>
                    <td><?= e((string) $velo['reference']) ?></td>
                    <td><?= e((string) $velo['prix_jour']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>