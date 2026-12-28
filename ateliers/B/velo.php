<?php
$modele = '';
$reference = '';
$prixJour = '';
$estEnvoye = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $estEnvoye = true;
    $modele = $_POST['modele'] ?? '';
    $reference = $_POST['reference'] ?? '';
    $prixJour = $_POST['prix_jour'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier B - Étape 1</title>
</head>
<body>
    <h1>Atelier B : Formulaire vélo</h1>

    <form method="post" action="">
        <input type="text" name="modele" placeholder="Modèle">
        <input type="text" name="reference" placeholder="Référence">
        <input type="text" name="prix_jour" placeholder="Prix jour">
        <button type="submit">Envoyer</button>
    </form>

    <?php if ($estEnvoye): ?>
        <p>Modèle : <?= htmlspecialchars($modele, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Référence : <?= htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Prix jour : <?= htmlspecialchars($prixJour, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>