<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/'; ?>
    <base href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
</head>

<body>
    <main>
        <?php if ($utilisateurCourant !== null): ?>
            <span><?= htmlspecialchars($utilisateurCourant['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            <form action="index.php?action=deconnexion" method="post">
                <input type="hidden" name="jeton_csrf"
                    value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <a href="index.php?action=connexion">Connexion</a>
            <a href="index.php?action=creationPage">Creation de compte</a>
        <?php endif; ?>

        <?= $contenu ?>
    </main>
</body>

</html>