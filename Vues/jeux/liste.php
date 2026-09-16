<section>
    <h2>Jeux dans le tournois.</h2>

    <?php if ($jeux === []): ?>
        <p>Aucun jeux ajouter.</p>
    <?php else: ?>
        <?php foreach ($jeux as $jeu): ?>
            <jeu>
                <p><?= nl2br(htmlspecialchars($jeu['nom_jeu'], ENT_QUOTES, 'UTF-8')) ?></p>
                <p><?= nl2br(htmlspecialchars($jeu['genre'], ENT_QUOTES, 'UTF-8')) ?></p>
                <p><?= nl2br(htmlspecialchars($jeu['jeux_desc'], ENT_QUOTES, 'UTF-8')) ?></p>

                <a href="index.php?action=confirmer-suppression&id=<?= (int)$jeu['jeu_id'] ?>">
                    Supprimer le jeu
                </a>
            </jeu>

        <?php endforeach; ?>
    <?php endif; ?>
</section>