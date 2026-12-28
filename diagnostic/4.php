<?php

$prix = '';
$message = '';
$estValide = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prix = trim($_POST['prix'] ?? '');

    $options =   [
        'options' => [
            'min_range' => 1000,
            'max_range' => 50000,
        ],
    ];

    $valeurEntiere = filter_var($prix, FILTER_VALIDATE_INT, $options);

    if ($valeurEntiere === false) {
        $message = 'Erreur : entrez un nombre entier compris entre 1000 et 50000.';
    } else {
        $estValide = true;
        $message = 'Prix accepté : ' . $valeurEntiere;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Diagnostic</title>
</head>

<body>
    <form method="POST" action="">
        <label for="prix">Prix :</label>
        <input type="text" id="prix" name="prix" value="<?= htmlspecialchars($prix, ENT_QUOTES, 'UTF-8') ?>">
    </form>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

</body>

</html>