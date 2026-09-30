<?php

declare(strict_types=1);

class ControleurTournois
{
    private $tournois;
    private $jeux;
    private $vue;
    private $erreurs;

    public function __construct(
        Tournoi $tournois,
        Jeu $jeux,
        Vue $vue,
        ControleurErreur $erreurs
    ) {
        $this->tournois = $tournois;
        $this->jeux = $jeux;
        $this->vue = $vue;
        $this->erreurs = $erreurs;
    }

    public function index(): void
    {
        $this->vue->afficher('tournois/tournois', [
            'tournois' => $this->tournois->obtenirTous(),
            'jeux' => $this->jeux->obtenirToutJeux(),
        ], 'Tournois');
    }

    public function afficher(int $id): void
    {
        $tournoi = $this->tournois->obtenirParId($id);

        if ($tournoi === null) {
            $this->erreurs->afficher('Tournoi introuvable.', 404);
            return;
        }

        $this->vue->afficher('tournois/tournoi', [
            'tournois' => $tournoi,
            'jeux' => $this->jeux->obtenirJeux($id),
        ], 'tournoi');
    }
}
