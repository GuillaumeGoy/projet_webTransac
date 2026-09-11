<?php

declare(strict_types=1);

require_once __DIR__ . '/../Modeles/tournois_modele.php';

function afficherTournois(PDO $pdo): void
{
    $jeux = obtenirTournois($pdo);

    $titrePage = "Listes des tournois";

    require __DIR__ . '/../Vues/jeux/choix_jeux.php';
}
