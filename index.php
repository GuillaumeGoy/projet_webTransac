<?php

declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/Modeles/Utilisateur.php';
require_once __DIR__ . '/Modeles/Tournoi.php';
require_once __DIR__ . '/Modeles/Jeu.php';
require_once __DIR__ . '/Vues/Vue.php';
require_once __DIR__ . '/Controleurs/ControleurUtilisateur.php';
require_once __DIR__ . '/Controleurs/ControleurTournois.php';
require_once __DIR__ . '/Controleurs/ControleurErreur.php';
require_once __DIR__ . '/Controleurs/ControleurJeux.php';
require_once __DIR__ . '/Routage/Routeur.php';
require_once __DIR__ . '/Services/Authentification.php';


$tournoi = new Tournoi($pdo);
$jeu = new Jeu($pdo);
$authentification = new Authentification();
$vue = new Vue($authentification);
$utilisateurs = new Utilisateur($pdo);
$controleurUtilisateur = new ControleurUtilisateur(
    $utilisateurs,
    $authentification,
    $vue
);
$controleurErreur = new ControleurErreur($vue);
$controleurTornois = new ControleurTournois($tournoi, $jeu, $vue, $controleurErreur);
$controleurJeux = new ControleurJeux($tournoi, $jeu, $vue, $controleurErreur);
$routeur = new Routeur($controleurTornois, $controleurJeux, $controleurErreur, $controleurUtilisateur);



try {
    $routeur->router();
} catch (Throwable $exception) {
    $statut = in_array($exception->getCode(), [400, 403, 404, 405], true)
        ? $exception->getCode()
        : 500;
    $message = $statut === 500
        ? 'Une erreur empêche le traitement de la demande.'
        : $exception->getMessage();

    if ($statut === 500) {
        error_log($exception->getMessage());
    }

    $controleurErreur->afficher($message, $statut);
}
