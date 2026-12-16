<?php
require __DIR__ . '/fonctions.php';

$user = null;
if (isset($_SESSION['id'])) {
    $req = mysqli_prepare($db, 'SELECT prenom, role, famille_id, est_admin FROM utilisateurs WHERE id = ?');
    mysqli_stmt_bind_param($req, 'i', $_SESSION['id']);
    mysqli_stmt_execute($req);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($req));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🏡 FamiZen</h1>
</header>

<div class="banniere">
    <img src="images/famille.jpeg" alt="Photo de famille">
</div>

<?php if ($user): ?>

    <div class="card">

        <h2>Bienvenue <?= e($user['prenom']) ?> 👋</h2>

        <p>
            Gérez les tâches et l'organisation de votre famille facilement.
        </p>

    </div>

    <div class="card">

        <h2>Espace Famille</h2>

        <p>
            Accédez aux fonctionnalités de FamiZen.
        </p>

        <a class="btn" href="menu.php">
            📂 Accéder au menu
        </a>

    </div>

    <div class="card">

        <h2>Tableau de bord</h2>

        <p>✅ Tâches familiales</p>
        <p>👨‍👩‍👧 Gestion des membres</p>
        <p>💰 Suivi des dépenses</p>
        <p>📅 Organisation familiale</p>

    </div>

    <form method="post" action="deconnexion.php">
        <input
            type="hidden"
            name="jeton"
            value="<?= e($_SESSION['jeton']) ?>">

        <button type="submit">
            Se déconnecter
        </button>
    </form>

<?php else: ?>

    <div class="card">

        <h2>Bienvenue sur FamiZen</h2>

        <p>
            Organisez votre famille simplement.
        </p>

        <div class="boutons-accueil">

            <a class="btn btn-connexion"
               href="connexion.php">
                🔑 Se connecter
            </a>

            <a class="btn btn-inscription"
               href="inscription.php">
                ✨ Créer un compte
            </a>

        </div>

    </div>

<?php endif; ?>

</body>
</html>