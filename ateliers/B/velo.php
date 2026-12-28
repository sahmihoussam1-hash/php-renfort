<?php

function validerVelo(array $data): array
{
    $erreurs = [];

    $modele = trim($data['modele'] ?? '');
    $reference = trim($data['reference'] ?? '');
    $prixRaw = trim($data['prix_jour'] ?? '');

    $longueurModele = mb_strlen($modele, 'UTF-8');
    if ($longueurModele < 2 || $longueurModele > 40) {
        $erreurs[] = 'Le modèle doit contenir entre 2 et 40 caractères.';
    }

    if (!preg_match('/^VEL-\d{3}$/', $reference)) {
        $erreurs[] = 'La référence doit respecter le format VEL-000 (3 chiffres).';
    }

    $prixValide = filter_var($prixRaw, FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 1000,
            'max_range' => 50000,
        ],
    ]);
    if ($prixValide === false) {
        $erreurs[] = 'Le prix journalier doit être un entier compris entre 1000 et 50000.';
    }

    return $erreurs;
}

$modele = '';
$reference = '';
$prixJour = '';
$erreurs = [];
$estValide = false;
$estEnvoye = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $estEnvoye = true;

    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $prixJour = trim($_POST['prix_jour'] ?? '');

    $erreurs = validerVelo($_POST);
    $estValide = count($erreurs) === 0;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Atelier B - Validation vélo</title>
</head>

<body>
    <h1>Atelier B : Formulaire vélo</h1>

    <?php if ($estEnvoye && !empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($estValide): ?>
        <p>Vélo valide</p>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="modele">Modèle :</label>
            <input
                type="text"
                id="modele"
                name="modele"
                value="<?= htmlspecialchars($modele, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div>
            <label for="reference">Référence :</label>
            <input
                type="text"
                id="reference"
                name="reference"
                value="<?= htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div>
            <label for="prix_jour">Prix par jour :</label>
            <input
                type="text"
                id="prix_jour"
                name="prix_jour"
                value="<?= htmlspecialchars($prixJour, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <button type="submit">Envoyer</button>
    </form>

    <?php if ($estEnvoye): ?>
        <h2>Valeurs envoyées</h2>
        <p>Modèle : <?= htmlspecialchars($modele, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Référence : <?= htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Prix jour : <?= htmlspecialchars($prixJour, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>

</html>