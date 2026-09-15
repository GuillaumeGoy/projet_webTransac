<?php ob_start(); ?>
<?php $premierChampErreur = array_key_first($erreurs); ?>

<h1>Ajouter un jeu</h1>

<?php if ($erreurs !== []): ?>
    <div id="resume-erreurs" role="alert">
        <h2>Le formulaire contient des erreurs</h2>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="index.php?action=jeu-ajouter" method="post">
    <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="nom_jeu">Nom du jeu</label>
    <input type="text" id="nom_jeu" name="nom_jeu" required maxlength="100"
        <?= isset($erreurs['nom_jeu']) ? 'aria-invalid="true" aria-describedby="erreur-nom-jeu"' : '' ?>
        <?= $premierChampErreur === 'nom_jeu' ? 'autofocus' : '' ?>
        value="<?= htmlspecialchars($valeurs['nom_jeu'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <?php if (isset($erreurs['nom_jeu'])): ?>
        <p id="erreur-nom-jeu"><?= htmlspecialchars($erreurs['nom_jeu'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="desc">Description</label>
    <textarea id="desc" name="desc" required maxlength="1000"
        <?= isset($erreurs['desc']) ? 'aria-invalid="true" aria-describedby="erreur-desc"' : '' ?>
        <?= $premierChampErreur === 'desc' ? 'autofocus' : '' ?>><?= htmlspecialchars($valeurs['desc'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    <?php if (isset($erreurs['desc'])): ?>
        <p id="erreur-desc"><?= htmlspecialchars($erreurs['desc'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label for="genre">Genre</label>
    <input type="text" id="genre" name="genre" required maxlength="100"
        <?= isset($erreurs['genre']) ? 'aria-invalid="true" aria-describedby="erreur-genre"' : '' ?>
        <?= $premierChampErreur === 'genre' ? 'autofocus' : '' ?>
        value="<?= htmlspecialchars($valeurs['genre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <?php if (isset($erreurs['genre'])): ?>
        <p id="erreur-genre"><?= htmlspecialchars($erreurs['genre'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <button type="submit">Ajouter</button>
    <a href="index.php">Annuler</a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
