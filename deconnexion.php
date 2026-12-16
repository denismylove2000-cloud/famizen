<?php
require __DIR__ . '/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_jeton();
    $_SESSION = [];
    setcookie(session_name(), '', 1, '/');
    session_destroy();
}
header('Location: connexion.php');
exit;