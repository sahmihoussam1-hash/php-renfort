<?php
require_once __DIR__ . '/db.php';

$pdo = db();
$erreur = '';
$modele = '';
$reference = '';
$prixJour = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $prixJour = trim($_POST['prix_jour'] ?? '');

    $check = $pdo->prepare('SELECT COUNT(*) FROM velos WHERE reference = :reference');
    $check->execute([':reference' => $reference]);
    $existe = (int) $check->fetchColumn() > 0;

    if ($existe) {
        $erreur = 'Cette référence existe déjà';
    } else {
        $stmt = $pdo->prepare('
            INSERT INTO velos (modele, reference, prix_jour)
            VALUES (:modele, :reference, :prix_jour)
        ');
        $stmt->execute([
            ':modele'    => $modele,
            ':reference' => $reference,
            ':prix_jour' => (int) $prixJour,
        ]);

        header('Location: liste.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un vélo - Atelier C</title>
</head>

<body>
    <h1>Ajouter un vélo</h1>

    <?php if ($erreur !== ''): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="modele">Modèle :</label>
            <input type="text" id="modele" name="modele" value="<?= htmlspecialchars($modele, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label for="reference">Référence :</label>
            <input type="text" id="reference" name="reference" value="<?= htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div>
            <label for="prix_jour">Prix / jour :</label>
            <input type="text" id="prix_jour" name="prix_jour" value="<?= htmlspecialchars($prixJour, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button type="submit">Enregistrer</button>
    </form>
</body>

</html>