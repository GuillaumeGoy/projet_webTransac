<?php

declare(strict_types=1);

class ControleurUtilisateur
{
    private $utilisateurs;
    private $authentification;
    private $vue;

    public function __construct(
        Utilisateur $utilisateurs,
        Authentification $authentification,
        Vue $vue
    ) {
        $this->utilisateurs = $utilisateurs;
        $this->authentification = $authentification;
        $this->vue = $vue;
    }

    public function connexion(?string $erreur = null, string $identifiant = ''): void
    {
        $this->vue->afficher(
            'users/connexion',
            compact('erreur', 'identifiant'),
            'Connexion'
        );
    }

    public function authentifier(array $donnees): void
    {
        $identifiant = trim((string) ($donnees['identifiant'] ?? ''));
        $password = (string) ($donnees['mot_de_passe'] ?? '');
        $utilisateur = $this->utilisateurs->trouverParIdentifiant($identifiant);

        $hachedPass = password_hash($password, PASSWORD_DEFAULT);

        if (
            $utilisateur === null
            || !password_verify($password, $utilisateur['password'])
        ) {
            $this->connexion('Identifiant ou mot de passe invalide.', $identifiant);
            return;
        }

        $this->authentification->connecter($utilisateur);
        header('Location: index.php?action=tournois');
        exit;
    }

    public function deconnecter(): void
    {
        $this->authentification->deconnecter();
        header('Location: index.php?action=tournois');
        exit;
    }

    public function creationCompte(?string $erreur = null): void
    {
        $this->vue->afficher(
            'users/creation',
            compact('erreur'),
            'Creation'
        );
    }


    public function ajouter(): void
    {

        $identifiant = trim((string) ($_POST['identifiant'] ?? ''));
        $password = (string) ($_POST['mot_de_passe'] ?? '');
        $password_conf = (string) ($_POST['confirmation_mot_de_passe'] ?? '');


        if ($identifiant === '' || $password === '') {
            $this->creationCompte('Tous les champs obligatoires doivent être remplis.');
            return;
        }

        if ($password !== $password_conf) {
            $this->creationCompte('Les deux mots de passe ne correspondent pas.');
            return;
        }

        if (strlen($password) < 8) {
            $this->creationCompte('Le mot de passe doit contenir au moins 8 caractères.');
            return;
        }


        if ($this->utilisateurs->trouverParIdentifiant($identifiant) !== null) {
            $this->creationCompte("L'identifiant est déjà utilisé.");
            return;
        }


        $passwordHache = password_hash($password, PASSWORD_DEFAULT);


        $this->utilisateurs->creationCompte($identifiant, $passwordHache);


        header('Location: index.php?action=connexion');
        exit;
    }
}
