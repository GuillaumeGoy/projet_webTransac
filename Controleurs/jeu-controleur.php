<?php

declare(strict_types=1);

function afficherJeux(PDO $pdo) : void
{
    $jeux = obtenirJeux($pdo);
    $titrePage = "Jeux disponibles";

    require __DIR__ . '/../Vues/choix_jeux.php';
}