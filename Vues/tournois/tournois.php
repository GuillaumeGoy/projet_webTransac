<?php ob_start(); ?>
<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'utf-8') ?></h1>

<?php if ($tournois === []): ?>
    <p> Aucun tournois est disponible</p>
<?php else : ?>
    <?php foreach ($tournois as $tourn): ?>
        <tourn>
            <h2><?= htmlspecialchars($tourn['tour_name']) ?></h2>
            <p><?= htmlspecialchars($tourn['location_name']) ?></p>
            <p>Games in this tournament: <?= htmlspecialchars($tourn['nom_jeu']) ?> </p>
        </tourn>
    <?php endforeach; ?>
<?php endif; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
?>