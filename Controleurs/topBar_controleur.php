<?php

declare(strict_types=1);


function afficherTopBar(PDO $pdo): void
{

    $websiteName = "Esport Manager";

    require __DIR__ . '/../Vues/topBar.php';
}
