<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Jeu extends Modele
{
    public function obtenirJeux(int $tournoi_id): array
    {
        try {
            $statement = $this->executer(
                'SELECT aj.jeu_id, aj.nom_jeu, aj.genre, aj.jeux_desc
            FROM tournaments_jeux tj
            INNER JOIN all_jeux aj ON tj.jeu_id = aj.jeu_id
            WHERE tj.tournament_id = :tournoi_id',
                ['tournoi_id' => $tournoi_id]
            );

            // Ensure we actually got a valid statement object back
            if (!$statement) {
                return [];
            }

            $result = $statement->fetchAll(PDO::FETCH_ASSOC);

            // Always guarantee an array is returned to satisfy strict_types
            return is_array($result) ? $result : [];
        } catch (PDOException $e) {
            // This will stop the script and tell you exactly what column or table is wrong
            exit('Database Error: ' . $e->getMessage());
        }
    }

    public function obtenirToutJeux(): array
    {
        return $this->executer(
            'SELECT jeu_id, nom_jeu, genre, jeux_desc
            FROM all_jeux'
        )->fetchAll();
    }

    public function ajouterJeu(
        string $nomJeu,
        string $desc,
        string $genre
    ): int {
        $this->executer(
            'INSERT INTO all_jeux (nom_jeu, genre, jeux_desc)
        VALUES (:nomJeu, :genre, :jeux_desc)',
            [
                'nomJeu' => $nomJeu,
                'genre' => $genre,
                'jeux_desc' => $desc
            ]
        )->fetch();

        return (int) $this->pdo->lastInsertId();
    }

    public function obtenirJeu(int $id): ?array
    {
        $jeu = $this->executer(
            'SELECT jeu_id, nom_jeu, genre, jeux_desc
        FROM all_jeux
        WHERE jeu_id = :jeu_id',
            ['jeu_id' => $id]
        )->fetch();


        return $jeu ?: null;
    }

    public function supprimerJeu(int $id): void
    {
        $this->executer(
            'DELETE FROM all_jeux WHERE jeu_id = :jeu_id',
            ['jeu_id' => $id]
        )->fetch();
    }
}
