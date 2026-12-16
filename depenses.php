<?php
require_once __DIR__ . '/fonctions.php';

$user = utilisateur_connecte($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifier_jeton();

    $description = champ('description');
    $montant = (float)$_POST['montant'];

    $req = mysqli_prepare(
        $db,
        "INSERT INTO depenses
        (famille_id, description, montant)
        VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $req,
        'isd',
        $user['famille_id'],
        $description,
        $montant
    );

    mysqli_stmt_execute($req);
}

$req = mysqli_prepare(
    $db,
    "SELECT *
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
    <title>Dépenses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>💰 Dépenses familiales</h1>

<form method="post">

    <input
        type="hidden"
        name="jeton"
        value="<?= e($_SESSION['jeton']) ?>">

    <input
        type="text"
        name="description"
        placeholder="Description"
        required>

    <input
        type="number"
        step="0.01"
        name="montant"
        placeholder="Montant"
        required>

    <button type="submit">
        Ajouter
    </button>

</form>

<table>

    <tr>
        <th>Description</th>
        <th>Montant</th>
    </tr>

<?php while ($depense = mysqli_fetch_assoc($depenses)): ?>

<tr>
    <td><?= e($depense['description']) ?></td>
    <td><?= number_format($depense['montant'], 2) ?> €</td>
</tr>

<?php
$total += $depense['montant'];
endwhile;
?>

</table>

<h2>Total dépensé : <?= number_format($total, 2) ?> €</h2>

<p>
    <a class="btn" href="menu.php">
        Retour au menu
    </a>
</p>

</body>
</html>