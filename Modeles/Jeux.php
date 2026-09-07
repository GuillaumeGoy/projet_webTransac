<?php

declare(strict_types=1);

function obtenirJeux(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT game_id, game, genre
         FROM games
         ORDER BY date_publie DESC, id DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}