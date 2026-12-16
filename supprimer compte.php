
<?php
require __DIR__ . '/fonctions.php';
$user = utilisateur_connecte($db);
if ($user['est_admin']) exit('Le compte administrateur ne peut pas être supprimé ici.');
if ($user['role'] === 'enfant') {
    http_response_code(403);
    exit('Seul un parent peut supprimer un compte enfant.');
}
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_jeton();
    $mdp = isset($_POST['mdp']) && is_string($_POST['mdp']) ? $_POST['mdp'] : '';

    if (!password_verify($mdp, $user['mot_de_passe'])) {
        $erreur = 'Mot de passe incorrect.';
    } else {
        $dernier_parent = false;
        if ($user['role'] === 'parent') {
            $req = mysqli_prepare($db, "SELECT COUNT(*) AS n FROM utilisateurs WHERE famille_id = ? AND role = 'parent'");
            mysqli_stmt_bind_param($req, 'i', $user['famille_id']);
            mysqli_stmt_execute($req);
            $dernier_parent = mysqli_fetch_assoc(mysqli_stmt_get_result($req))['n'] == 1;
        }
        // Dernier parent : toute la famille est supprimée (cascade)
        $sql = $dernier_parent ? 'DELETE FROM familles WHERE id = ?' : 'DELETE FROM utilisateurs WHERE id = ?';
        $id = $dernier_parent ? $user['famille_id'] : $user['id'];
        $req = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($req, 'i', $id);

        if (mysqli_stmt_execute($req)) {
            $_SESSION = [];
            session_destroy();
            setcookie('email', '', 1);
            header('Location: inscription.php');
            exit;
        }
        $erreur = 'Suppression impossible.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer mon compte - FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Supprimer mon compte</h1>
<p><?= e($erreur) ?></p>
<p>Cette action est définitive. Si vous êtes le seul parent, toute la famille sera supprimée, y compris les comptes enfants.</p>
<form method="post">
    <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
    <p><label>Confirmez avec votre mot de passe <input type="password" name="mdp" required></label></p>
    <button>Supprimer définitivement</button>
</form>
<p><a href="index.php">Annuler</a></p>
</body>
</html>