<?php
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function formaterPrixMad(int $centimes): string
{
    return number_format($centimes / 100, 2, ',', ' ') . ' MAD';
}

function validerAccessoire(array $data): array
{
    $erreurs = [];

    $nom = trim((string) ($data['nom'] ?? ''));
    $longueur = function_exists('mb_strlen') ? mb_strlen($nom, 'UTF-8') : strlen($nom);
    if ($longueur < 2 || $longueur > 40) {
        $erreurs[] = 'Le nom doit contenir entre 2 et 40 caractères.';
    }

    $prix = filter_var($data['prix_jour'] ?? null, FILTER_VALIDATE_INT);
    if ($prix === false || $prix < 500 || $prix > 10000) {
        $erreurs[] = 'Le prix doit être un entier entre 500 et 10000.';
    }

    $stock = filter_var($data['stock'] ?? null, FILTER_VALIDATE_INT);
    if ($stock === false || $stock < 0) {
        $erreurs[] = 'Le stock doit être un entier supérieur ou égal à 0.';
    }

    return $erreurs;
}
