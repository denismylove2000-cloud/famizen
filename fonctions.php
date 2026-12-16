<?php
require __DIR__ . '/config.php';
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
mysqli_report(MYSQLI_REPORT_OFF);

$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$db) exit('Service indisponible.');
mysqli_set_charset($db, 'utf8mb4');

if (empty($_SESSION['jeton'])) $_SESSION['jeton'] = bin2hex(random_bytes(32));

function e($texte) {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function champ($nom) {
    return isset($_POST[$nom]) && is_string($_POST[$nom]) ? trim($_POST[$nom]) : '';
}

function verifier_jeton() {
    if (!hash_equals($_SESSION['jeton'], champ('jeton'))) exit('Requête refusée. Rechargez la page.');
}

function entete($titre) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($titre) . ' - FamiZen</title><link rel="stylesheet" href="style.css"></head><body><h1>' . e($titre) . '</h1>';
}

// Renvoie l'utilisateur connecté, sinon redirige vers la connexion
function utilisateur_connecte($db) {
    if (isset($_SESSION['id'])) {
        $req = mysqli_prepare($db, 'SELECT id, famille_id, prenom, role, est_admin, mot_de_passe FROM utilisateurs WHERE id = ?');
        mysqli_stmt_bind_param($req, 'i', $_SESSION['id']);
        mysqli_stmt_execute($req);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($req));
        if ($user) {
            // L'administrateur peut agir comme parent dans la famille de son choix
            if ((int) $user['est_admin'] === 1) {
                if (!empty($_SESSION['famille_choisie'])) $user['famille_id'] = (int) $_SESSION['famille_choisie'];
                $user['role'] = 'parent';
            }
            return $user;
        }
    }
    header('Location: connexion.php');
    exit;
}
