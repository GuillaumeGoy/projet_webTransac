<?php

declare(strict=1);

function obtenirJeux(PDO $pdo, int $tournoi_id): array
{
    $requete = $pdo->prepare(
        'SELECT aj.jeu_id, aj.nom_jeu, aj.genre, aj.jeux_desc
        FROM tournaments_jeux tj
        INNER JOIN all_jeux aj ON tj.jeu_id = aj.jeu_id
        WHERE tj.tournament_id = :tournoi_id'
    );

    $requete->execute(['tournoi_id' => $tournoi_id]);
    return $requete->fetchAll();
}

function obtenirToutJeux(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT jeu_id, nom_jeu, genre, jeux_desc
        FROM all_jeux
        
        '
    );

    $requete->execute();
    return $requete->fetchAll();
}

function ajouterJeu(
    PDO $pdo,
    string $nomJeu,
    string $desc,
    string $genre
): int {
    $requete = $pdo->prepare(
        'INSERT INTO all_jeux (nom_jeu, genre, jeux_desc)
        VALUES (:nomJeu, :desc, :genre)'
    );
    $requete->execute([
        'nomJeu' => $nomJeu,
        'desc' => $desc,
        'genre' => $genre,
    ]);

    return (int) $pdo->lastInsertId();
}
