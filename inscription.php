


<form method="post">
    <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
    <p><label>Nom de famille <input name="famille" value="<?= e(champ('famille')) ?>" maxlength="100" required></label></p>
    <p><label>Prénom <input name="prenom" value="<?= e(champ('prenom')) ?>" maxlength="60" required></label></p>
    <p><label>E-mail <input type="email" name="email" value="<?= e(champ('email')) ?>" maxlength="190" required></label></p>
    <p><label>Mot de passe (12 caractères min.) <input type="password" name="mdp" minlength="12" maxlength="72" required></label></p>
    <button>Créer mon compte</button>
</form>