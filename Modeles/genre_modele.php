<?php

declare(strict_types=1);

function obtenirGenres(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT genre_id, genre_name
        FROM genre
        '
    );
    $requete->execute();

    return $requete->fetchAll();
}
