<?php

require __DIR__ . '/config.php';

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax'
]);

mysqli_report(MYSQLI_REPORT_OFF);

$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS);

if (!$db) {
    exit('Connexion à MySQL impossible : vérifiez config.php.');
}

mysqli_query(
    $db,
    'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4'
);

if (!mysqli_select_db($db, DB_NAME)) {
    exit('Impossible d\'ouvrir la base.');
}

mysqli_set_charset($db, 'utf8mb4');

$tables = [

'CREATE TABLE IF NOT EXISTS familles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB',

"CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    famille_id INT NULL,
    prenom VARCHAR(60) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('parent','enfant') NOT NULL,
    est_admin TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (famille_id)
    REFERENCES familles(id)
    ON DELETE CASCADE
) ENGINE=InnoDB",

"CREATE TABLE IF NOT EXISTS taches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    famille_id INT NOT NULL,
    titre VARCHAR(100) NOT NULL,
    type ENUM('tache','devoir') NOT NULL,
    echeance DATE NULL,
    FOREIGN KEY (famille_id)
    REFERENCES familles(id)
    ON DELETE CASCADE
) ENGINE=InnoDB",

'CREATE TABLE IF NOT EXISTS affectations (
    tache_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    faite TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (tache_id, utilisateur_id),
    FOREIGN KEY (tache_id)
    REFERENCES taches(id)
    ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id)
    REFERENCES utilisateurs(id)
    ON DELETE CASCADE
) ENGINE=InnoDB',

"CREATE TABLE IF NOT EXISTS depenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    famille_id INT NOT NULL,
    payeur_id INT NULL,
    montant_centimes INT NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    date_depense TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (famille_id)
    REFERENCES familles(id)
    ON DELETE CASCADE,
    FOREIGN KEY (payeur_id)
    REFERENCES utilisateurs(id)
    ON DELETE SET NULL
) ENGINE=InnoDB"

];

foreach ($tables as $sql) {

    if (!mysqli_query($db, $sql)) {

        exit(
            'Erreur création table : '
            . mysqli_error($db)
        );
    }
}

$res = mysqli_query(
    $db,
    'SELECT id FROM utilisateurs WHERE est_admin = 1'
);

if (!$res) {
    exit(
        'Une ancienne table est incompatible : changez DB_NAME dans config.php.'
    );
}

$installe = mysqli_num_rows($res) > 0;

$erreur = '';

if (empty($_SESSION['jeton'])) {
    $_SESSION['jeton'] = bin2hex(random_bytes(32));
}

if (
    !$installe &&
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {

    $jeton = $_POST['jeton'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if (!hash_equals($_SESSION['jeton'], $jeton)) {

        $erreur = 'Requête refusée.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($mdp) < 12
        || strlen($mdp) > 72
    ) {

        $erreur = 'E-mail ou mot de passe invalide.';

    } else {

        $hash = password_hash(
            $mdp,
            PASSWORD_DEFAULT
        );

        $req = mysqli_prepare(
            $db,
            "INSERT INTO utilisateurs
            (prenom, email, mot_de_passe, role, est_admin)
            VALUES ('Admin', ?, ?, 'parent', 1)"
        );

        mysqli_stmt_bind_param(
            $req,
            'ss',
            $email,
            $hash
        );

        if (mysqli_stmt_execute($req)) {

            $installe = true;

        } else {

            $erreur = 'Cette adresse existe déjà.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Installation FamiZen</h1>

<?php if ($installe): ?>

    <p>
        Installation terminée.
        <a href="index.php">
            Accéder au site
        </a>
    </p>

<?php else: ?>

    <p><?= htmlspecialchars($erreur) ?></p>

    <form method="post">

        <input
            type="hidden"
            name="jeton"
            value="<?= htmlspecialchars($_SESSION['jeton']) ?>">

        <p>
            <label>
                E-mail administrateur
                <input
                    type="email"
                    name="email"
                    required>
            </label>
        </p>

        <p>
            <label>
                Mot de passe (12 caractères minimum)
                <input
                    type="password"
                    name="mdp"
                    minlength="12"
                    required>
            </label>
        </p>

        <button type="submit">
            Installer
        </button>

    </form>

<?php endif; ?>

</body>
</html>