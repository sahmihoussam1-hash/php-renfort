<?php
$sqlExemple = "\$stmt = \$pdo->prepare('SELECT * FROM velos WHERE id = :id'); \$stmt->execute([':id' => \$id]);";
$xssExemple = "echo htmlspecialchars(\$texte, ENT_QUOTES, 'UTF-8');";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Diagnostic 9 - Sécurité</title>
</head>
<body>
    <h1>Sécurité PHP</h1>

    <p>
        1. Injection SQL : c'est quand un utilisateur glisse du code SQL dans une entrée pour lire ou modifier la base à ta place, et on s'en protège avec <code><?= htmlspecialchars($sqlExemple, ENT_QUOTES, 'UTF-8') ?></code>.
    </p>

    <p>
        2. Faille XSS : c'est quand un attaquant injecte du JavaScript dans une page affichée aux visiteurs, et on s'en protège avec <code><?= htmlspecialchars($xssExemple, ENT_QUOTES, 'UTF-8') ?></code>.
    </p>

    <p>
        3. En résumé : la requête préparée sépare les données du SQL (anti-SQLi), et <code>htmlspecialchars</code> transforme les balises en texte brut à l'affichage (anti-XSS).
    </p>
</body>
</html>