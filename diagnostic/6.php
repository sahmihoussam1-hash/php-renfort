<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$erreur = '';
$modele = '';
$reference = '';
$prix = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modele = trim($_POST['modele'] ?? '');
    $reference = strtoupper(trim($_POST['reference'] ?? ''));
    $prix = trim($_POST['prix'] ?? '');

    $prixEntier = filter_var($prix, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($modele === '' || $reference === '' || $prixEntier === false) {
        $erreur = 'Remplis modèle, référence et un prix entier supérieur à 0.';
    } else {
        $dsn = 'mysql:host=127.0.0.1;dbname=velo_nador;charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, 'root', '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            $sql = 'INSERT INTO velos (modele, reference, prix_jour) VALUES (:modele, :reference, :prix_jour)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':modele'    => $modele,
                ':reference' => $reference,
                ':prix_jour' => $prixEntier,
            ]);

            header('Location: 5.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $erreur = 'Cette référence existe déjà (ex. VEL-006).';
            } else {
                $erreur = 'Erreur PDO : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Diagnostic 6 - Ajouter un vélo</title>
</head>

<body>
    <h1>Ajouter un vélo</h1>

    <?php if ($erreur !== ''): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div>
            <label for="modele">Modèle :</label>
            <input type="text" id="modele" name="modele" value="<?= htmlspecialchars($modele, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div>
            <label for="reference">Référence :</label>
            <input type="text" id="reference" name="reference" value="<?= htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div>
            <label for="prix">Prix (par jour) :</label>
            <input type="text" id="prix" name="prix" value="<?= htmlspecialchars($prix, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <button type="submit">Ajouter</button>
    </form>

    <p><a href="5.php">Retour à la liste</a></p>
</body>

</html>