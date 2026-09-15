<?php

declare(strict_types=1);



require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/Modeles/tournois_modele.php';
require_once __DIR__ . '/Modeles/jeux_modele.php';
require_once __DIR__ . '/Controleurs/topBar_controleur.php';
require_once __DIR__ . '/Controleurs/tournois_controleur.php';
require_once __DIR__ . '/Controleurs/unTournois_controleur.php';
require_once __DIR__ . '/Controleurs/erreur_controleur.php';


demarrerSession();
$action = $_GET['action'] ?? 'tournois';

try {
    require_once __DIR__ . '/config/db.php';

    switch ($action) {
        case 'unTournois':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide', 400);
                break;
            }

            afficherUnTournois($pdo, $id);
            break;

        case "tournois":
            afficherTournois($pdo);
            break;

        default:
            afficherErreur('Page introuvable', 404);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    afficherErreur('Une erreur empêche le traitment de la demande.');
}
