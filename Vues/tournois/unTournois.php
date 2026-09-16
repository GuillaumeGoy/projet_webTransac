<?php ob_start(); ?>

<p><a href="index.php?action=tournois">Retour a la liste de tournois.</a></p>

<tournois>
    <h1><?= htmlspecialchars($tournoi['tour_name'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p><strong><?= htmlspecialchars($tournoi['location_name'], ENT_QUOTES, 'UTF-8') ?></strong></p>

</tournois>

<?php require __DIR__ . '/../jeux/liste.php'; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
