<?php

declare(strict_types=1);

try{
    require_once __DIR__ . '/config/databse.php';
    require_once __DIR__ . '/Modeles/Jeux.php';
    require_once __DIR__ . '/Controleurs/jeu-controleur.php';

    afficherJeux($pdo);

} catch (Throwable $exception) {
    error_log($exception->getMessage());
    
    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les articles.';
    require __DIR__ . '/Vues/erreur.php';
}