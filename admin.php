
<?php
require_once __DIR__ . '/fonctions.php';
$user = utilisateur_connecte($db);

// Protection : seul l'administrateur du site peut continuer
if ((int) $user['est_admin'] !== 1) {
    http_response_code(403);
    exit('Accès réservé à l\'administrateur.');
}

function lancer($db, $sql, $types = '', ...$valeurs) {
    $req = mysqli_prepare($db, $sql);
    if (!$req || ($types !== '' && !mysqli_stmt_bind_param($req, $types, ...$valeurs)) || !mysqli_stmt_execute($req)) {
        error_log(mysqli_error($db));
        exit('Opération impossible.');
    }
    return $req;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_jeton();
    $action = champ('action');
    $id = (int) champ('id');
    $texte = champ('texte');
    $valide = $texte !== '' && mb_strlen($texte) <= 100;

    if ($action === 'choisir_famille') {
        $req = lancer($db, 'SELECT id FROM familles WHERE id = ?', 'i', $id);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($req))) {
            $_SESSION['famille_choisie'] = $id;
            header('Location: parents.php');
            exit;
        }
    } elseif ($action === 'ajouter_famille' && $valide) {
        lancer($db, 'INSERT INTO familles (nom) VALUES (?)', 's', $texte);
    } elseif ($action === 'modifier_famille' && $valide) {
        lancer($db, 'UPDATE familles SET nom = ? WHERE id = ?', 'si', $texte, $id);
    } elseif ($action === 'supprimer_famille') {
        lancer($db, 'DELETE FROM familles WHERE id = ?', 'i', $id);
    } elseif ($action === 'ajouter_tache' && $valide) {
        $famille_id = (int) champ('famille_id');
        lancer($db, "INSERT INTO taches (famille_id, titre, type) SELECT id, ?, 'tache' FROM familles WHERE id = ?", 'si', $texte, $famille_id);
    } elseif ($action === 'modifier_tache' && $valide) {
        lancer($db, 'UPDATE taches SET titre = ? WHERE id = ?', 'si', $texte, $id);
    } elseif ($action === 'supprimer_tache') {
        lancer($db, 'DELETE FROM taches WHERE id = ?', 'i', $id);
    }
    header('Location: admin.php');
    exit;
}

$familles = mysqli_fetch_all(mysqli_stmt_get_result(lancer($db, 'SELECT id, nom FROM familles ORDER BY nom')), MYSQLI_ASSOC);
$taches = mysqli_fetch_all(mysqli_stmt_get_result(lancer($db, 'SELECT t.id, t.titre, f.nom FROM taches t JOIN familles f ON f.id = t.famille_id ORDER BY f.nom, t.titre')), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration - FamiZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Administration</h1></header>

<div class="card">
    <h2>Familles</h2>
    <form method="post">
        <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
        <input type="text" name="texte" placeholder="Nom de la famille" maxlength="100" required>
        <button class="btn" name="action" value="ajouter_famille">Ajouter</button>
    </form>
    <?php foreach ($familles as $f): ?>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
            <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
            <input type="text" name="texte" value="<?= e($f['nom']) ?>" maxlength="100" required>
            <button class="btn" name="action" value="modifier_famille">Modifier</button>
            <button class="btn" name="action" value="choisir_famille">Ouvrir cette famille</button>
            <button class="btn-annuler" name="action" value="supprimer_famille">Supprimer (et ses données)</button>
        </form>
    <?php endforeach; ?>
</div>

<div class="card">
    <h2>Tâches</h2>
    <form method="post">
        <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
        <select name="famille_id" required>
            <?php foreach ($familles as $f): ?>
                <option value="<?= (int) $f['id'] ?>"><?= e($f['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="texte" placeholder="Titre de la tâche" maxlength="100" required>
        <button class="btn" name="action" value="ajouter_tache">Ajouter</button>
    </form>
    <?php foreach ($taches as $t): ?>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
            <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
            <label>Famille <?= e($t['nom']) ?></label>
            <input type="text" name="texte" value="<?= e($t['titre']) ?>" maxlength="100" required>
            <button class="btn" name="action" value="modifier_tache">Modifier</button>
            <button class="btn-annuler" name="action" value="supprimer_tache">Supprimer</button>
        </form>
    <?php endforeach; ?>
</div>

<p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>