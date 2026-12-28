<?php
require_once __DIR__ . '/db.php';

$pdo = db();
$count = (int) $pdo->query('SELECT COUNT(*) FROM velos')->fetchColumn();
echo $count;
