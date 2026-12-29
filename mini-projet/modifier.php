<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    http_response_code(404);
    echo 'Accessoire introuvable';
    exit;
}

$pdo = db();
$stmt = $pdo->prepare('SELECT id, nom, prix_jour, stock FROM accessoires WHERE id = :id');
$stmt->execute([':id' => $id]);
$accessoire = $stmt->fetch();

if (!$accessoire) {
    http_response_code(404);
    echo 'Accessoire introuvable';
    exit;
}

$erreurs = [];
$valeurs = [
    'nom'       => (string) $accessoire['nom'],
    'prix_jour' => (string) $accessoire['prix_jour'],
    'stock'     => (string) $accessoire['stock'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs['nom']       = trim((string) ($_POST['nom'] ?? ''));
    $valeurs['prix_jour'] = trim((string) ($_POST['prix_jour'] ?? ''));
    $valeurs['stock']     = trim((string) ($_POST['stock'] ?? ''));

    $erreurs = validerAccessoire($valeurs);

    if (empty($erreurs)) {
        $update = $pdo->prepare(
            'UPDATE accessoires SET nom = :nom, prix_jour = :prix_jour, stock = :stock WHERE id = :id'
        );
        $update->execute([
            ':nom'       => $valeurs['nom'],
            ':prix_jour' => (int) $valeurs['prix_jour'],
            ':stock'     => (int) $valeurs['stock'],
            ':id'        => $id,
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier un accessoire</title>
</head>

<body>
    <h1>Modifier un accessoire</h1>
    <p><a href="index.php">Retour à la liste</a></p>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?= e($valeurs['nom']) ?>">
        </div>
        <div>
            <label for="prix_jour">Prix / jour (centimes) :</label>
            <input type="text" id="prix_jour" name="prix_jour" value="<?= e($valeurs['prix_jour']) ?>">
        </div>
        <div>
            <label for="stock">Stock :</label>
            <input type="text" id="stock" name="stock" value="<?= e($valeurs['stock']) ?>">
        </div>
        <button type="submit">Enregistrer</button>
    </form>
</body>

</html>