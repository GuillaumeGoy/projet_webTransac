<?php

declare(strict_types=1);

class Routeur
{
    private $controleurTournois;
    private $controleurJeux;
    private $controleurErreur;
    private $controleurUtilisateur;

    public function __construct(
        ControleurTournois $controleurTournois,
        ControleurJeux $controleurJeux,
        ControleurErreur $controleurErreur,
        ControleurUtilisateur $controleurUtilisateur,
    ) {
        $this->controleurTournois = $controleurTournois;
        $this->controleurJeux = $controleurJeux;
        $this->controleurErreur = $controleurErreur;
        $this->controleurUtilisateur = $controleurUtilisateur;
    }

    public function router(): void
    {
        $action = $_GET['action'] ?? 'tournois';

        switch ($action) {
            case 'tournois':
                $this->controleurTournois->index();
                break;

            case 'tournoi':
                $this->controleurTournois->afficher($this->lireIdGet());
                break;

            case 'jeu-ajouter':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurJeux->ajouter($_POST);
                break;

            case 'jeu-delete':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurJeux->supprimerJeuAction($this->lireIdGet());
                break;

            case 'connexion':
                $this->controleurUtilisateur->connexion();
                break;

            case 'authentifier':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->authentifier($_POST);
                break;

            case 'deconnexion':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->deconnecter();
                break;

            case 'creationPage':
                $this->controleurUtilisateur->creationCompte();
                break;

            case 'inscription-enregistrer':
                $this->controleurUtilisateur->ajouter();
                break;

            default:
                $this->controleurErreur->afficher('Page introuvable', 404);
        }
    }


    private function lireIdGet(): int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide', 400);
        }

        return $id;
    }

    private function exigerEcriture($jeton): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new RuntimeException('Méthode non permise.', 405);
        }

        if (!verifierJetonCsrf($jeton)) {
            throw new RuntimeException('Requete refusee.', 403);
        }
    }
}
