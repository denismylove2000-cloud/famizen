
<?php
require __DIR__ . '/fonctions.php';
$user = utilisateur_connecte($db);
if ($user['role'] !== 'parent' || !$user['famille_id']) {
    http_response_code(403);
    exit('Accès réservé aux parents.');
}
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_jeton();
    if (champ('action') === 'supprimer') {
        $enfant_id = (int) champ('enfant_id');
        // Uniquement un enfant de la famille du parent connecté
        $req = mysqli_prepare($db, "DELETE FROM utilisateurs WHERE id = ? AND famille_id = ? AND role = 'enfant'");
        mysqli_stmt_bind_param($req, 'ii', $enfant_id, $user['famille_id']);
        $ok = mysqli_stmt_execute($req) && mysqli_stmt_affected_rows($req) === 1;
        $message = $ok ? 'Compte enfant supprimé.' : 'Suppression impossible.';
    } else {
    $prenom = champ('prenom');
    $email = champ('email');
    $mdp = isset($_POST['mdp']) && is_string($_POST['mdp']) ? $_POST['mdp'] : '';

    if ($prenom === '' || mb_strlen($prenom) > 60 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($mdp) < 12 || strlen($mdp) > 72) {
        $message = 'Vérifiez le prénom, l\'e-mail et le mot de passe (12 à 72 caractères).';
    } else {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $req = mysqli_prepare($db, "INSERT INTO utilisateurs (famille_id, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'enfant')");
        mysqli_stmt_bind_param($req, 'isss', $user['famille_id'], $prenom, $email, $hash);
        $message = mysqli_stmt_execute($req) ? 'Compte enfant créé.' : 'Création impossible. E-mail peut-être déjà utilisé.';
    }
    }
}

$req = mysqli_prepare($db, "SELECT id, prenom, email FROM utilisateurs WHERE famille_id = ? AND role = 'enfant' ORDER BY prenom");
mysqli_stmt_bind_param($req, 'i', $user['famille_id']);
mysqli_stmt_execute($req);
$enfants = mysqli_stmt_get_result($req);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes enfants - FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Mes enfants</h1>
<p><?= e($message) ?></p>
<ul>
<?php while ($enfant = mysqli_fetch_assoc($enfants)): ?>
    <li><?= e($enfant['prenom']) ?> (<?= e($enfant['email']) ?>)
        <form method="post">
            <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="enfant_id" value="<?= (int) $enfant['id'] ?>">
            <label><input type="checkbox" required> Je confirme</label>
            <button>Supprimer</button>
        </form>
    </li>
<?php endwhile; ?>
</ul>
<form method="post">
    <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
    <p><label>Prénom <input name="prenom" maxlength="60" required></label></p>
    <p><label>E-mail <input type="email" name="email" maxlength="190" required></label></p>
    <p><label>Mot de passe <input type="password" name="mdp" minlength="12" maxlength="72" required></label></p>
    <button>Ajouter l'enfant</button>
</form>
<p><a href="index.php">Retour</a></p>
</body>
</html>