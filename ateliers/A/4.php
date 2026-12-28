<?php
$velos = [
    ['modele' => 'VTT Rockrider',  'prix_jour' => 8000],
    ['modele' => 'Vélo électrique', 'prix_jour' => 15000],
    ['modele' => 'Vélo de ville',   'prix_jour' => 6000],
    ['modele' => 'Vélo enfant',     'prix_jour' => 3000],
    ['modele' => 'VTT Trek',        'prix_jour' => 12000],
];

function formatPrix(int $centimes): string
{
    $mad = $centimes / 100;
    return number_format($mad, 2, ',', ' ') . ' MAD';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Atelier A - 4</title>
</head>

<body>
    <h1>Prix en MAD</h1>
    <ul>
        <?php foreach ($velos as $velo): ?>
            <li>
                <?= htmlspecialchars($velo['modele'], ENT_QUOTES, 'UTF-8') ?> :
                <?= htmlspecialchars(formatPrix((int) $velo['prix_jour']), ENT_QUOTES, 'UTF-8') ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>