<?php
require_once __DIR__ . '/fonctions.php';

$user = utilisateur_connecte($db);

$req = mysqli_prepare(
    $db,
    "SELECT categorie, montant_centimes, date_depense
     FROM depenses
     WHERE famille_id = ?"
);

mysqli_stmt_bind_param(
    $req,
    'i',
    $user['famille_id']
);

mysqli_stmt_execute($req);

$depenses = mysqli_stmt_get_result($req);

$total = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture mensuelle - FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📄 Facture mensuelle</h1>
</header>

<div class="card">

    <h2>Historique des dépenses</h2>

    <table>

        <tr>
            <th>Catégorie</th>
            <th>Montant</th>
            <th>Date</th>
        </tr>

        <?php while ($depense = mysqli_fetch_assoc($depenses)): ?>

        <tr>
            <td><?= e($depense['categorie']) ?></td>
            <td><?= number_format($depense['montant_centimes'] / 100, 2) ?> €</td>
            <td><?= e($depense['date_depense']) ?></td>
        </tr>

        <?php
        $total += ($depense['montant_centimes'] / 100);
        endwhile;
        ?>

    </table>

    <h3>
        💰 Total dépensé : <?= number_format($total, 2) ?> €
    </h3>

    <p>
        <a class="btn" href="menu.php">
            📂 Retour au menu
        </a>
    </p>

</div>

</body>
</html>