<?php

declare(strict_types=1);


try {

    require_once __DIR__ . '/Controleurs/recits_controleur.php';


    afficherRecits();
} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les jeux.';
    $messageErreur = $exception->getMessage() . ' in ' . $exception->getFile() . ' on line ' . $exception->getLine();
    require __DIR__ . '/Vues/erreur.php';
}
