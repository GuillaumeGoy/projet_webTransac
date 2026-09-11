<?php

declare(strict_types=1);

function obtenirTournois(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT tournament_id, tour_name, team_link, game_link, genre_link, host_link, location_name
        FROM tournaments
        ORDER BY tournament_id DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}
