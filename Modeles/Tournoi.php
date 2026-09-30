<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Tournoi extends Modele
{
    public function obtenirTous(): array
    {
        return $this->executer(
            'SELECT t.tournament_id,
        t.tour_name,
        t.location_name,
        aj.jeu_id,
        aj.nom_jeu
        FROM tournaments t
        LEFT JOIN tournaments_jeux tj ON t.tournament_id = tj.tournament_id
        LEFT JOIN all_jeux aj ON tj.jeu_id = aj.jeu_id
        ORDER BY t.tournament_id DESC'
        )->fetchAll();
    }

    public function obtenirParId(int $id): ?array
    {
        $tournoi = $this->executer(
            'SELECT tournament_id, tour_name, location_name
            FROM tournaments
            WHERE tournament_id = :id',
            ['id' => $id]
        )->fetch();

        return $tournoi ?: null;
    }
}
