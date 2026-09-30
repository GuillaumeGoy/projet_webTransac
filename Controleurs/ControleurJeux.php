<?php

declare(strict_types=1);

class ControleurJeux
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

    public function afficherFormulaireJeu(array $erreurs = [], array $valeurs = []): void
    {
        $this->vue->afficher('jeux/ajouter', [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs
        ], 'Ajouter un Jeu');
    }

    public function ajouter(): void
    {
        $nom_jeu = trim((string) ($_POST['nom_jeu'] ?? ''));
        $desc = trim((string) ($_POST['desc'] ?? ''));
        $genre = trim((string) ($_POST['genre'] ?? ''));
        $erreurs = [];

        if (mb_strlen($nom_jeu) < 2 || mb_strlen($nom_jeu) > 100) {
            $erreurs['nom_jeu'] = 'Le nom doit contenir de 2 à 100 caractères.';
        }


        if (mb_strlen($desc) < 2 || mb_strlen($desc) > 100) {
            $erreurs['desc'] = 'La description doit contenir de 2 à 100 caractères.';
        }

        if ($erreurs !== []) {

            $this->afficherFormulaireJeu($erreurs, [
                'nom_jeu' => $nom_jeu,
                'desc' => $desc,
                'genre' => $genre,
            ]);
            return;
        }


        $this->jeux->ajouterJeu($nom_jeu, $desc, $genre);

        header('Location: index.php');
        exit;
    }


    public function confirmerSuppressionJeu(int $id): void
    {

        $jeu = $this->jeux->obtenirJeu($id);

        if ($jeu === null) {

            $this->erreurs->afficher('Jeu introuvable.', 404);
            return;
        }


        $this->vue->afficher('jeux/confirmer-suppression', ['jeu' => $jeu], 'Confirmer la suppression');
    }

    public function supprimerJeuAction(int $id): void
    {

        $jeu = $this->jeux->obtenirJeu($id);

        if ($jeu === null) {
            $this->erreurs->afficher('Jeu introuvable.', 404);
            return;
        }


        $this->jeux->supprimerJeu($id);

        header('Location: index.php');
        exit;
    }
}
