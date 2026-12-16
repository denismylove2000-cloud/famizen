<?php
require_once __DIR__ . '/fonctions.php';

$user = utilisateur_connecte($db);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Menu - FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🏡 Menu FamiZen</h1>
</header>

<div class="card">

    <h2>Bienvenue <?= e($user['prenom']) ?></h2>

    <p>
        <a class="btn" href="taches.php">
            📋 Gestion des tâches
        </a>
    </p>

    <p>
        <a class="btn" href="enfants.php">
            👨‍👩‍👧 Gestion des membres
        </a>
    </p>

    <p>
        <a class="btn" href="depenses.php">
            💰 Gestion des dépenses
        </a>
    </p>

    <p>
        <a class="btn" href="facture.php">
            📄 Facture mensuelle
        </a>
    </p>

    <p>
        <a class="btn" href="index.php">
            🏠 Accueil
        </a>
    </p>

    <p>
        <a class="btn btn-danger" href="supprimer_compte.php">
            🗑 Supprimer mon compte
        </a>
    </p>

</div>
</body>
</html>