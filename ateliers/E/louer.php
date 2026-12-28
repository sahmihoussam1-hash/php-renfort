<?php
require_once __DIR__ . '/db.php';

$velos = $pdo->query('SELECT id, modele, prix_jour FROM velos ORDER BY modele ASC')->fetchAll(PDO::FETCH_ASSOC);

$erreurs = [];
$client = '';
$veloId = '';
$dateDebut = '';
$dateFin = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client = trim($_POST['client'] ?? '');
    $veloId = $_POST['velo_id'] ?? '';
    $dateDebut = trim($_POST['date_debut'] ?? '');
    $dateFin = trim($_POST['date_fin'] ?? '');

    if ($client === '') {
        $erreurs[] = 'Le client est obligatoire.';
    }

    $stmtVelo = $pdo->prepare('SELECT id, prix_jour FROM velos WHERE id = :id');
    $stmtVelo->execute([':id' => $veloId]);
    $velo = $stmtVelo->fetch(PDO::FETCH_ASSOC);
    if (!$velo) {
        $erreurs[] = 'Vélo invalide.';
    }

    $dDebut = DateTimeImmutable::createFromFormat('Y-m-d', $dateDebut);
    $dFin = DateTimeImmutable::createFromFormat('Y-m-d', $dateFin);

    if (!$dDebut || $dDebut->format('Y-m-d') !== $dateDebut || !$dFin || $dFin->format('Y-m-d') !== $dateFin) {
        $erreurs[] = 'Dates invalides (format attendu AAAA-MM-JJ).';
    } elseif ($dFin < $dDebut) {
        $erreurs[] = 'La date de fin doit être égale ou postérieure à la date de début.';
    }

    if (empty($erreurs) && $velo && $dDebut && $dFin) {
        $jours = (int) $dDebut->diff($dFin)->days + 1;
        $prixTotal = $jours * (int) $velo['prix_jour'];

        $insert = $pdo->prepare('
            INSERT INTO locations (client, velo_id, date_debut, date_fin, prix_total)
            VALUES (:client, :velo_id, :date_debut, :date_fin, :prix_total)
        ');
        $insert->execute([
            ':client' => $client,
            ':velo_id' => (int) $velo['id'],
            ':date_debut' => $dDebut->format('Y-m-d'),
            ':date_fin' => $dFin->format('Y-m-d'),
            ':prix_total' => $prixTotal,
        ]);

        header('Location: locations.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Nouvelle location - Atelier E</title>
</head>

<body>
    <h1>Créer une location</h1>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="client">Client :</label>
            <input type="text" id="client" name="client" value="<?= htmlspecialchars($client, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div>
            <label for="velo_id">Vélo :</label>
            <select id="velo_id" name="velo_id">
                <?php foreach ($velos as $v): ?>
                    <option value="<?= (int) $v['id'] ?>" <?= ((string) $v['id'] === (string) $veloId) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($v['modele'], ENT_QUOTES, 'UTF-8') ?> (<?= (int) $v['prix_jour'] ?>/j)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="date_debut">Date de début :</label>
            <input type="date" id="date_debut" name="date_debut" value="<?= htmlspecialchars($dateDebut, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div>
            <label for="date_fin">Date de fin :</label>
            <input type="date" id="date_fin" name="date_fin" value="<?= htmlspecialchars($dateFin, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <button type="submit">Enregistrer</button>
    </form>
</body>

</html>