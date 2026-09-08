<?php

declare(strict_types=1);

require_once __DIR__ . '/../Modeles/jeux.php'; 

function afficherJeux(PDO $pdo) : void
{
    $jeux = obtenirJeux($pdo);
    $titrePage = "Jeux disponibles";

    require __DIR__ . '/../Vues/choix_jeux.php';
}