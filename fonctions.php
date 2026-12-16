
<?php

require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true
    ]);
}

mysqli_report(MYSQLI_REPORT_OFF);

$db = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$db) {
    exit('Service indisponible.');
}

mysqli_set_charset($db, 'utf8mb4');

if (empty($_SESSION['jeton'])) {
    $_SESSION['jeton'] = bin2hex(random_bytes(32));
}

if (!function_exists('e')) {
    function e($texte)
    {
        return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('champ')) {
    function champ($nom)
    {
        return isset($_POST[$nom]) && is_string($_POST[$nom])
            ? trim($_POST[$nom])
            : '';
    }
}

if (!function_exists('verifier_jeton')) {
    function verifier_jeton()
    {
        if (
            !isset($_POST['jeton']) ||
            !hash_equals($_SESSION['jeton'], champ('jeton'))
        ) {
            exit('Requête refusée. Rechargez la page.');
        }
    }
}

if (!function_exists('entete')) {
    function entete($titre)
    {
        echo '<!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>' . e($titre) . ' - FamiZen</title>
        </head>
        <body>';
    }
}

if (!function_exists('utilisateur_connecte')) {
    function utilisateur_connecte($db)
    {
        if (isset($_SESSION['id'])) {

            $req = mysqli_prepare(
                $db,
                'SELECT id, famille_id, prenom, role, est_admin, mot_de_passe
                 FROM utilisateurs
                 WHERE id = ?'
            );

            mysqli_stmt_bind_param(
                $req,
                'i',
                $_SESSION['id']
            );

            mysqli_stmt_execute($req);

            $user = mysqli_fetch_assoc(
                mysqli_stmt_get_result($req)
            );

            if ($user) {
                return $user;
            }
        }

        header('Location: connexion.php');
        exit;
    }
}