<?php
$velos = [
    ['modele' => 'VTT Rockrider',  'prix_jour' => 8000],
    ['modele' => 'Vélo électrique', 'prix_jour' => 15000],
    ['modele' => 'Vélo de ville',   'prix_jour' => 6000],
    ['modele' => 'Vélo enfant',     'prix_jour' => 3000],
    ['modele' => 'VTT Trek',        'prix_jour' => 12000],
];

function filtrerParPrixMax(array $velos, int $max): array
{
    $resultat = [];
    foreach ($velos as $velo) {
        if ($velo['prix_jour'] <= $max) {
            $resultat[] = $velo;
        }
    }
    return $resultat;
}

$filtres = filtrerParPrixMax($velos, 8000);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Atelier A - 3</title>
</head>

<body>
    <h1>Vélos ≤ 8000</h1>
    <ul>
        <?php foreach ($filtres as $velo): ?>
            <li><?= htmlspecialchars($velo['modele'], ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
</body>

</html>