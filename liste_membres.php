<?php

session_start();

if (!isset($_SESSION["famille_id"])) {
    header("Location: connexion.php");
    exit();
}

require_once 'config/connexion_bdd.php';

$famille_id = $_SESSION["famille_id"];

$sql = "SELECT * FROM membres
        WHERE famille_id = ?";

$requete = $pdo->prepare($sql);
$requete->execute([$famille_id]);

$membres = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des membres</title>
</head>

<body style="font-family:Segoe UI,sans-serif; margin:3em;">

    <h1>Liste des membres</h1>

    <h3>
        Famille <?php echo $_SESSION["nom_famille"]; ?>
    </h3>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Rôle</th>
        </tr>

        <?php foreach ($membres as $membre) { ?>

        <tr>
            <td><?php echo $membre["id"]; ?></td>
            <td><?php echo $membre["nom"]; ?></td>
            <td><?php echo $membre["prenom"]; ?></td>
            <td><?php echo $membre["role"]; ?></td>
        </tr>

        <?php } ?>

    </table>

    <br><br>

    <a href="ajouter_membre.php">
        Ajouter un membre
    </a>

    <br><br>

    <a href="accueil.php">
        Retour à l'accueil
    </a>
    <br><br>

   

</body>
</html>