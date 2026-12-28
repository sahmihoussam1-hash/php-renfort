<?php

$nom = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');

    if ($nom !== '') {
        $message = 'Bonjour ' . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Diagnostic 3</title>
</head>

<body>
    <form method="POST" action="">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Envoyer</button>
    </form>

    <?php if ($message !== ''): ?>
        <p><?= $message ?></p>
    <?php endif; ?>
</body>

</html>