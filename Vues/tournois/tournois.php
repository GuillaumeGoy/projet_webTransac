<?php ob_start(); ?>
<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'utf-8') ?></h1>


<p>
    <a href="index.php?action=jeu-formulaire">
        Ajouter un jeu
    </a>
</p>

<?php if ($tournois === []): ?>
    <p> Aucun tournois est disponible</p>
<?php else : ?>
    <?php foreach ($tournois as $tourn): ?>
        <tourn>
            <h2>
                <a href="index.php?action=unTournois&id=<?= (int) $tourn['tournament_id'] ?>">
                    <?= htmlspecialchars($tourn['tour_name']) ?>
                </a>
            </h2>
            <p><?= htmlspecialchars($tourn['location_name']) ?></p>
            <p>Jeux du tournois: <?= htmlspecialchars($tourn['nom_jeu']) ?> </p>
        </tourn>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/../jeux/liste.php'; ?>


<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
?>