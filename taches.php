<?php

require_once __DIR__ . '/fonctions.php';

$user = utilisateur_connecte($db);

if ($user['role'] !== 'parent' || !$user['famille_id']) {
    http_response_code(403);
    exit('Accès réservé aux parents.');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$titre = '';
$type = 'tache';
$echeance = '';
$coches = [];
$anciens = [];
$erreur = '';

/* =========================
   CHARGEMENT D'UNE TÂCHE
   ========================= */

if ($id > 0) {

    $req = mysqli_prepare(
        $db,
        'SELECT titre, type, echeance
         FROM taches
         WHERE id = ?
         AND famille_id = ?'
    );

    mysqli_stmt_bind_param(
        $req,
        'ii',
        $id,
        $user['famille_id']
    );

    mysqli_stmt_execute($req);

    $tache = mysqli_fetch_assoc(
        mysqli_stmt_get_result($req)
    );

    if (!$tache) {
        http_response_code(404);
        exit('Tâche introuvable.');
    }

    $titre = $tache['titre'];
    $type = $tache['type'];
    $echeance = $tache['echeance'];

    $req = mysqli_prepare(
        $db,
        'SELECT utilisateur_id
         FROM affectations
         WHERE tache_id = ?'
    );

    mysqli_stmt_bind_param(
        $req,
        'i',
        $id
    );

    mysqli_stmt_execute($req);

    $res = mysqli_stmt_get_result($req);

    while ($ligne = mysqli_fetch_assoc($res)) {
        $coches[] = $ligne['utilisateur_id'];
    }

    $anciens = $coches;
}

/* =========================
   LISTE DES ENFANTS
   ========================= */

$req = mysqli_prepare(
    $db,
    "SELECT id, prenom
     FROM utilisateurs
     WHERE famille_id = ?
     AND role = 'enfant'
     ORDER BY prenom"
);

mysqli_stmt_bind_param(
    $req,
    'i',
    $user['famille_id']
);

mysqli_stmt_execute($req);

$enfants = mysqli_fetch_all(
    mysqli_stmt_get_result($req),
    MYSQLI_ASSOC
);

/* =========================
   TRAITEMENT FORMULAIRE
   ========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifier_jeton();

    $titre = champ('titre');
    $type = champ('type');
    $echeance = champ('echeance');

    $envoyes = isset($_POST['enfants'])
        ? $_POST['enfants']
        : [];

    $coches = [];

    foreach ($enfants as $enfant) {

        if (
            in_array(
                (string)$enfant['id'],
                $envoyes,
                true
            )
        ) {
            $coches[] = $enfant['id'];
        }
    }

    if ($titre === '') {

        $erreur = 'Le titre est obligatoire.';

    } elseif (!$coches) {

        $erreur = 'Choisissez au moins un enfant.';

    } else {

        if ($id) {

            $req = mysqli_prepare(
                $db,
                'UPDATE taches
                 SET titre = ?, type = ?, echeance = ?
                 WHERE id = ?
                 AND famille_id = ?'
            );

            mysqli_stmt_bind_param(
                $req,
                'sssii',
                $titre,
                $type,
                $echeance,
                $id,
                $user['famille_id']
            );

            mysqli_stmt_execute($req);

        } else {

            $req = mysqli_prepare(
                $db,
                'INSERT INTO taches
                 (titre, type, echeance, famille_id)
                 VALUES (?, ?, ?, ?)'
            );

            mysqli_stmt_bind_param(
                $req,
                'sssi',
                $titre,
                $type,
                $echeance,
                $user['famille_id']
            );

            mysqli_stmt_execute($req);

            $id = mysqli_insert_id($db);
        }

        foreach (array_diff($anciens, $coches) as $enfant_id) {

            $req = mysqli_prepare(
                $db,
                'DELETE FROM affectations
                 WHERE tache_id = ?
                 AND utilisateur_id = ?'
            );

            mysqli_stmt_bind_param(
                $req,
                'ii',
                $id,
                $enfant_id
            );

            mysqli_stmt_execute($req);
        }

        foreach (array_diff($coches, $anciens) as $enfant_id) {

            $req = mysqli_prepare(
                $db,
                'INSERT INTO affectations
                 (tache_id, utilisateur_id)
                 VALUES (?, ?)'
            );

            mysqli_stmt_bind_param(
                $req,
                'ii',
                $id,
                $enfant_id
            );

            mysqli_stmt_execute($req);
        }

        header('Location: taches.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $id ? 'Modifier une tâche' : 'Nouvelle tâche' ?>
    </title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>
        <?= $id ? '✏️ Modifier une tâche' : '📋 Nouvelle tâche' ?>
    </h1>
</header>

<div class="card">

    <?php if ($erreur): ?>
        <p class="erreur">
            <?= e($erreur) ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <input
            type="hidden"
            name="jeton"
            value="<?= e($_SESSION['jeton']) ?>"
        >

        <label for="titre">
            Titre de la tâche
        </label>

        <input
            type="text"
            id="titre"
            name="titre"
            value="<?= e($titre) ?>"
            maxlength="100"
            required
        >

        <label for="type">
            Type
        </label>

        <select
            id="type"
            name="type"
        >
            <option
                value="tache"
                <?= $type === 'tache' ? 'selected' : '' ?>
            >
                Tâche
            </option>

            <option
                value="devoir"
                <?= $type === 'devoir' ? 'selected' : '' ?>
            >
                Devoir
            </option>
        </select>

        <label for="echeance">
            Date limite
        </label>

        <input
            type="date"
            id="echeance"
            name="echeance"
            value="<?= e($echeance) ?>"
        >

        <h3>
            👨‍👩‍👧‍👦 Enfants concernés
        </h3>

        <div class="liste-enfants">

            <?php foreach ($enfants as $enfant): ?>

                <label class="case-enfant">

                    <input
                        type="checkbox"
                        name="enfants[]"
                        value="<?= (int)$enfant['id'] ?>"
                        <?= in_array($enfant['id'], $coches) ? 'checked' : '' ?>
                    >

                    <?= e($enfant['prenom']) ?>

                </label>

            <?php endforeach; ?>

        </div>

        <div class="actions-formulaire">

        <button type="submit">
            ✅ Enregistrer la tâche
        </button>

        <a class="btn-annuler" href="menu.php">
            ❌ Annuler
        </a>

    </div>


    <br>

    <a class="btn" href="menu.php">
        📂 Retour au menu
    </a>

</div>

</body>
</html>