<?php

declare(strict_types=1);

function obtenirTournois(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT t.tournament_id,
        t.tour_name,
        t.location_name,
        aj.jeu_id,
        aj.nom_jeu
        FROM tournaments t
        LEFT JOIN tournaments_jeux tj ON t.tournament_id = tj.tournament_id
        LEFT JOIN all_jeux aj ON tj.jeu_id = aj.jeu_id
        ORDER BY t.tournament_id DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}

function obtenirTournoi(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        'SELECT tournament_id, tour_name, location_name
        FROM tournaments
        WHERE tournament_id = :id'
    );

    $requete->execute(['id' => $id]);

    $tournoi = $requete->fetch();

    return $tournoi ?: null;
}
