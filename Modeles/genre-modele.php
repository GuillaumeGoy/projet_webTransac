<?php

declare(strict_types=1);

function obtenirGenre(PDO $pdo, int $genre_id): array
{
    $requete = $pdo->prepare(
        'SELECT genre_id, genre_name
        FROM genre
        WHERE genre_id = :genre_id
        '
    );
    $requete->execute(['genre_id' => $genre_id]);

    return $requete->fetchAll();
}
