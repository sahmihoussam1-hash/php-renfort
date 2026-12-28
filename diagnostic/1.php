<?php

$prix = [8000, 5000, 15000, 3000, 12000];
$total = 0;
$sup7000 = 0;

foreach ($prix as $p) {
    $total += $p;

    if ($p > 7000) {
        $sup7000++;
    }
}

echo $total . "<br>";
echo $sup7000;
