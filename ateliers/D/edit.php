<?php
require_once __DIR__ . '/db.php';

$pdo = db();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$velo = null;
if ($id !== false && $id !== null) {
    $stmt = $pdo->prepare('SELECT id, modele, reference, prix_jour FROM velos WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $velo = $stmt->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier un vélo - Atelier D</title>
</head>

<body>
    <h1>Modifier un vélo</h1>

    <?php if (!$velo): ?>
        <p>Vélo introuvable</p>
    <?php else: ?>
        <form method="post">
            <div>
                <label for="modele">Modèle :</label>
                <input type="text" id="modele" name="modele" value="<?= htmlspecialchars($velo['modele'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
                <label for="reference">Référence :</label>
                <input type="text" id="reference" name="reference" value="<?= htmlspecialchars($velo['reference'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
                <label for="prix_jour">Prix / jour :</label>
                <input type="text" id="prix_jour" name="prix_jour" value="<?= (int) $velo['prix_jour'] ?>">
            </div>
            <button type="submit">Enregistrer</button>
        </form>
    <?php endif; ?>
</body>

</html>