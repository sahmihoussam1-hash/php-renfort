<?php
function db(): PDO
{
    $dsn = 'mysql:host=127.0.0.1;dbname=velo_nador;charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, 'root', '', $options);
    } catch (PDOException $e) {
        error_log('Erreur connexion PDO : ' . $e->getMessage());
        http_response_code(503);
        echo 'Service indisponible';
        exit;
    }
}
