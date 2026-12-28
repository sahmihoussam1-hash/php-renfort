<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

function validerVelo(array $data): array
{
    $erreurs = [];

    $modele = trim($data['modele'] ?? '');
    $reference = trim($data['reference'] ?? '');
    $prixRaw = trim($data['prix_jour'] ?? '');

    $longueur = mb_strlen($modele, 'UTF-8');
    if ($longueur < 2 || $longueur > 40) {
        $erreurs[] = 'Le modèle doit contenir entre 2 et 40 caractères.';
    }

    if (!preg_match('/^VEL-\d{3}$/', $reference)) {
        $erreurs[] = 'La référence doit suivre le format VEL-000.';
    }

    $prix = filter_var($prixRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1000, 'max_range' => 50000],
    ]);
    if ($prix === false) {
        $erreurs[] = 'Le prix doit être un entier entre 1000 et 50000.';
    }

    return $erreurs;
}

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
    <title>Atelier B - Étape 2</title>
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