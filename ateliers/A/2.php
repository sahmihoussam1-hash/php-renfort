<?php
$velos = [
    ['modele' => 'VTT Rockrider',  'prix_jour' => 8000],
    ['modele' => 'Vélo électrique', 'prix_jour' => 15000],
    ['modele' => 'Vélo de ville',   'prix_jour' => 6000],
    ['modele' => 'Vélo enfant',     'prix_jour' => 3000],
    ['modele' => 'VTT Trek',        'prix_jour' => 12000],
];

$plusCher = $velos[0];
foreach ($velos as $velo) {
    if ($velo['prix_jour'] > $plusCher['prix_jour']) {
        $plusCher = $velo;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Atelier A - 2</title>
</head>

<body>
    <p><?= htmlspecialchars($plusCher['modele'], ENT_QUOTES, 'UTF-8') ?></p>
</body>

</html>