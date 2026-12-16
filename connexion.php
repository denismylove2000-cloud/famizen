<?php
require __DIR__ . '/fonctions.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifier_jeton();

    $email = champ('email');
    $mdp = isset($_POST['mdp']) && is_string($_POST['mdp']) ? $_POST['mdp'] : '';

    $req = mysqli_prepare(
        $db,
        'SELECT id, mot_de_passe FROM utilisateurs WHERE email = ?'
    );

    mysqli_stmt_bind_param($req, 's', $email);
    mysqli_stmt_execute($req);

    $user = mysqli_fetch_assoc(
        mysqli_stmt_get_result($req)
    );

    if ($user && password_verify($mdp, $user['mot_de_passe'])) {

        session_regenerate_id(true);

        $_SESSION['id'] = (int)$user['id'];

        setcookie(
            'email',
            isset($_POST['memoriser']) ? $email : '',
            [
                'expires' => isset($_POST['memoriser'])
                    ? time() + (30 * 86400)
                    : 1,
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );

        header('Location: index.php');
        exit;
    }

    $erreur = 'E-mail ou mot de passe incorrect.';
}

$memo = isset($_COOKIE['email']) ? $_COOKIE['email'] : '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="login-container">

    <img src="images/famile2.jpeg" alt="FamiZen">

    <h2>🏡 Connexion FamiZen</h2>

    <p class="texte-login">
        Accédez à votre espace familial
    </p>

    <?php if (!empty($erreur)) : ?>
        <p class="erreur">
            <?php echo e($erreur); ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <input
            type="hidden"
            name="jeton"
            value="<?php echo e($_SESSION['jeton']); ?>">

        <input
            type="email"
            name="email"
            placeholder="📧 Adresse e-mail"
            value="<?php echo e($memo); ?>"
            required>

        <input
            type="password"
            name="mdp"
            placeholder="🔒 Mot de passe"
            required>

        <label class="checkbox">
            <input
                type="checkbox"
                name="memoriser"
                <?php echo $memo !== '' ? 'checked' : ''; ?>>
            Mémoriser mon e-mail
        </label>

        <button type="submit">
            Se connecter
        </button>

    </form>

    <p class="inscription">
        Pas encore de compte ?
        <a href="inscription.php">
            Créer un compte
        </a>
    </p>

</div>

</body>
</html>