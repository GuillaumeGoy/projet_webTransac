php
<h1>Créer un compte</h1>

<?php if ($erreur !== null): ?>
    <p role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="index.php?action=inscription-enregistrer" method="post">
    <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="identifiant">Identifiant (Nom d'utilisateur)</label>
    <input type="text" id="identifiant" name="identifiant" required maxlength="50" autocomplete="username"
        value="<?= htmlspecialchars($valeurs['identifiant'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" autocomplete="new-password">

    <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
    <input type="password" id="confirmation_mot_de_passe" name="confirmation_mot_de_passe" required autocomplete="new-password">

    <button type="submit">Créer mon compte</button>
    <a href="index.php">Annuler</a>
</form>