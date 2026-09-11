<?php

declare(strict_types=1);

function obtenirTournois(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT tournament_id, tour_name, location_name
        FROM tournaments
        ORDER BY tournament_id DESC'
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
