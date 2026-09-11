<?php

declare(strict_types=1);

require_once __DIR__ . '/../Modeles/jeux_modele.php';
require_once __DIR__ . '/../Modeles/genre_modele.php';
function afficherJeux(PDO $pdo): void
{
    $jeux = obtenirJeux($pdo);
    $genres = obtenirGenres($pdo);
    $titrePage = "Jeux disponibles";

    require __DIR__ . '/../Vues/jeux/choix_jeux.php';
}
