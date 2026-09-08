<?php 

declare(strict_types=1);

function lireVariable(string $nom): string
{
    $valeur = $_SERVER[$nom] ?? getenv($nom);

    if($valeur === false ){
        throw new RuntimeException(
            "Variable d'environnement manquante: {$nom}"

        );
    }
    return $valeur;
}

$hote = lireVariable('DB_HOST');
$port = lireVariable('DB_PORT');
$nomBD = lireVariable("DB_DATABASE");
$utilisateur = lireVariable('DB_USERNAME');
$motDePasse = lireVariable('DB_PASSWORD');


$dsn = "mysql:host={$hote};port={$port};dbname={$nomBD};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // Helpful error catching for local XAMPP debugging
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}