<?php

declare(strict_types=1);


try {
    require_once __DIR__ . '/config/db.php';
    require_once __DIR__ . '/Modeles/jeux_modele.php';
    require_once __DIR__ . '/Controleurs/jeu_controleur.php';
    require_once __DIR__ . '/Controleurs/topBar_controleur.php';
    require_once __DIR__ . '/Controleurs/tournois_controleur.php';

    afficherTopBar($pdo);
    afficherTournois($pdo);
} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les jeux.';
    $messageErreur = $exception->getMessage() . ' in ' . $exception->getFile() . ' on line ' . $exception->getLine();
    require __DIR__ . '/Vues/erreur.php';
}
