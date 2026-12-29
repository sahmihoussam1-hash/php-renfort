<?php

declare(strict_types=1);

$nom = '';
// 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) ($_POST['nom'] ?? ''));
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Diagnostic 2 - Test 3</title>
</head>

<body>
    <form method="post" action="">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Envoyer</button>
    </form>

    <?php if ($nom !== ''): ?>
        <p>Bonjour <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>

</html>