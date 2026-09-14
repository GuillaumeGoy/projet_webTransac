<?php

declare(strict_types=1);

require_once __DIR__ . '/../Modeles/tournois_modele.php';

function afficherTournois(PDO $pdo): void
{
    $tournois = obtenirTournois($pdo);

    $titrePage = "Listes des tournois";

    require __DIR__ . '/../Vues/tournois/tournois.php';
}

function afficherUnTournois(PDO $pdo, int $id): void
{
    $tournoi = obtenirTournoi($pdo, $id);

    if ($tournoi === null) {
        afficherErreur('Article introuvable.', 404);
        return;
    }
    $jeux = obtenirJeux($pdo, $id);
    $titrePage = $tournoi['tourn_name'];

    require __DIR__ . '/../Vues/tournois/unTournois.php';
}
