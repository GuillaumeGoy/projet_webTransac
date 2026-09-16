<?php ob_start(); ?>

<h1>Confirmer la suppression</h1>

<p>
    Voulez-vous supprimer le jeu:
    <strong><?= htmlspecialchars($jeu['jeu_nom'], ENT_QUOTES, 'UTF-8') ?></strong>?
</p>

<blockquote>
    <?= nl2br(htmlspecialchars($jeu['jeu_desc'], ENT_QUOTES, 'UTF-8')) ?>
</blockquote>

<form action="index.php?action=supprimer-jeu" method="post">
    <input type="hidden" name="jeton_csrf"
        value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" value="<?= (int) $jeu['jeu_id'] ?>">
    <button type="submit">Confirmer la suppression</button>
    <a href="index.php">Annuler</a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
