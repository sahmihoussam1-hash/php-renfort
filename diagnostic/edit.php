<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    die('ID de vélo invalide.');
}

$dsn = 'mysql:host=127.0.0.1;dbname=velo_nador;charset=utf8mb4';

try {
    $pdo = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erreur PDO : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prix = trim($_POST['prix'] ?? '');
    $prixEntier = filter_var($prix, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($prixEntier === false) {
        $erreur = 'Entre un prix entier supérieur à 0.';
    } else {
        $stmt = $pdo->prepare('UPDATE velos SET prix_jour = :prix_jour WHERE id = :id');
        $stmt->execute([
            ':prix_jour' => $prixEntier,
            ':id'        => $id,
        ]);

        header('Location: 5.php');
        exit;
    }
}

$stmt = $pdo->prepare('SELECT id, modele, reference, prix_jour FROM velos WHERE id = :id');
$stmt->execute([':id' => $id]);
$velo = $stmt->fetch();

if (!$velo) {
    die('Vélo introuvable.');
}

$prixActuel = ($_SERVER['REQUEST_METHOD'] === 'POST')
    ? ($_POST['prix'] ?? $velo['prix_jour'])
    : $velo['prix_jour'];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Diagnostic 7 - Modifier le prix</title>
</head>

<body>
    <h1>Modifier le prix — <?= htmlspecialchars($velo['modele'], ENT_QUOTES, 'UTF-8') ?></h1>

    <?php if ($erreur !== ''): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div>
            <label for="prix">Prix (par jour) :</label>
            <input
                type="text"
                id="prix"
                name="prix"
                value="<?= htmlspecialchars((string) $prixActuel, ENT_QUOTES, 'UTF-8') ?>"
                required>
        </div>

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="5.php">Retour à la liste</a></p>
</body>

</html>