<?php

declare(strict_types=1);

require_once __DIR__ . '/../Modeles/tournois_modele.php';

function afficherTournois(PDO $pdo): void
{
    $tournois = obtenirTournois($pdo);

    $titrePage = "Listes des tournois";

    $jeux = obtenirToutJeux($pdo);
    require __DIR__ . '/../Vues/tournois/tournois.php';
}
