<?php
require_once __DIR__ . '/db.php';

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $prixJour = (int) ($_POST['prix_jour'] ?? 0);

    $stmt = $pdo->prepare('
        INSERT INTO velos (modele, reference, prix_jour)
        VALUES (:modele, :reference, :prix_jour)
    ');
    $stmt->execute([
        ':modele'    => $modele,
        ':reference' => $reference,
        ':prix_jour' => $prixJour,
    ]);

    header('Location: liste.php');
    exit;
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

    <form method="post" action="">
        <div>
            <label for="modele">Modèle :</label>
            <input type="text" id="modele" name="modele">
        </div>
        <div>
            <label for="reference">Référence :</label>
            <input type="text" id="reference" name="reference">
        </div>
        <div>
            <label for="prix_jour">Prix / jour :</label>
            <input type="text" id="prix_jour" name="prix_jour">
        </div>
        <button type="submit">Enregistrer</button>
    </form>
</body>

</html>