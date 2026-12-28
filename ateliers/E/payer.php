<?php
require_once __DIR__ . '/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('Location invalide.');
}

$stmtLoc = $pdo->prepare('SELECT id, client, prix_total FROM locations WHERE id = :id');
$stmtLoc->execute([':id' => $id]);
$location = $stmtLoc->fetch(PDO::FETCH_ASSOC);
if (!$location) {
    http_response_code(404);
    exit('Location introuvable.');
}

$stmtPaye = $pdo->prepare('SELECT COALESCE(SUM(montant), 0) AS total_paye FROM paiements WHERE location_id = :id');
$stmtPaye->execute([':id' => $id]);
$totalPaye = (int) $stmtPaye->fetchColumn();
$reste = (int) $location['prix_total'] - $totalPaye;

$erreurs = [];
$montantSaisi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montantSaisi = trim($_POST['montant'] ?? '');
    $montant = filter_var($montantSaisi, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($montant === false) {
        $erreurs[] = 'Le montant doit être un entier positif.';
    } elseif ($montant > $reste) {
        $erreurs[] = 'Le montant dépasse le reste à payer.';
    } else {
        $insert = $pdo->prepare('
            INSERT INTO paiements (location_id, montant, date_paiement)
            VALUES (:location_id, :montant, CURDATE())
        ');
        $insert->execute([
            ':location_id' => $id,
            ':montant' => $montant,
        ]);

        header('Location: payer.php?id=' . $id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Paiement - Atelier E</title>
</head>

<body>
    <h1>Paiement — Location #<?= (int) $location['id'] ?> (<?= htmlspecialchars($location['client'], ENT_QUOTES, 'UTF-8') ?>)</h1>

    <p>Prix total : <?= (int) $location['prix_total'] ?></p>
    <p>Déjà payé : <?= $totalPaye ?></p>
    <p>Reste à payer : <?= $reste ?></p>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <label for="montant">Montant :</label>
        <input type="text" id="montant" name="montant" value="<?= htmlspecialchars($montantSaisi, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="locations.php">Retour aux locations</a></p>
</body>

</html>