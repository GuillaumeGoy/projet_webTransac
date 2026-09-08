<?php

declare(strict_types=1);

function obtenirJeux(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT game_id, game_name, genre
         FROM games
         ORDER BY game_id DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}