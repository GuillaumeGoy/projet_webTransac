<?php ob_start(); ?>
    <h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8')?></h1>

    <?php if ($jeux === []): ?>
        <p> Aucun jeux n'est disponible.</p>
    <?php else : ?>
        <?php foreach ($jeux as $jeu): ?>
            <jeu>
                <h2><?= htmlspecialchars($jeu['game_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                <h2><?= htmlspecialchars($jeu['genre'],ENT_QUOTES,'UTF-8')?></h2>
                <p> Le id est : <?= htmlspecialchars($jeu['game_id'],ENT_QUOTES,'UTF-8')?></p>
            </jeu>
        <?php endforeach; ?>
        <?php endif; ?>

        <?php
        $contenu = ob_get_clean();
        require __DIR__ . '/gabarit.php';
?>
