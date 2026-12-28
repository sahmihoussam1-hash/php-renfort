<?php
require_once __DIR__ . '/db.php';

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

$pdo = db();
$q = trim($_GET['q'] ?? '');
$resultats = [];

if ($q !== '') {
    $stmt = $pdo->prepare('SELECT id, modele, reference, prix_jour FROM velos WHERE modele LIKE :q ORDER BY id ASC');
    $stmt->execute([':q' => '%' . $q . '%']);
    $resultats = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Recherche - Atelier F</title>
</head>

<body>
    <h1>Rechercher un vélo</h1>

    <form method="get" action="">
        <label for="q">Modèle :</label>
        <input type="text" id="q" name="q" value="<?= e($q) ?>">
        <button type="submit">Chercher</button>
    </form>

    <?php if ($q !== ''): ?>
        <?php if (empty($resultats)): ?>
            <p>Aucun vélo trouvé</p>
        <?php else: ?>
            <table border="1" cellpadding="6">
                <thead>
                    <tr>
                        <th>Modèle</th>
                        <th>Référence</th>
                        <th>Prix / jour</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultats as $velo): ?>
                        <tr>
                            <td><?= e((string) $velo['modele']) ?></td>
                            <td><?= e((string) $velo['reference']) ?></td>
                            <td><?= e((string) $velo['prix_jour']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</body>

</html>