<?php

declare(strict_types=1);

function afficherFormulaireJeu(
    PDO $pdo,
    array $erreurs = [],
    array $valeurs = []
): void {
    $titrePage = "Ajouter un Jeu";
    require __DIR__ . '/../Vues/jeux/ajouter.php';
}

function ajouterJeuAction(PDO $pdo): void
{
    $nom_jeu = trim((string) ($_POST['nom_jeu'] ?? ''));
    $desc = trim((string) ($_POST['desc'] ?? ''));
    $genre = trim((string) ($_POST['genre'] ?? ''));
    $erreurs = [];

    if (mb_strlen($nom_jeu) < 2 || mb_strlen($nom_jeu) > 100) {
        $erreurs['nom_jeu'] = 'Le nom doit contenir de 2 à 100 caractères.';
    }

    if (mb_strlen($desc) < 2 || mb_strlen($desc) > 100) {
        $erreurs['desc'] = 'Le nom doit contenir de 2 à 100 caractères.';
    }

    if ($erreurs !== []) {
        afficherFormulaireJeu($pdo, $erreurs, [
            'nom_jeu' => $nom_jeu,
            'desc' => $desc,
            'genre' => $genre,
        ]);
        return;
    }

    ajouterJeu($pdo, $nom_jeu, $desc, $genre);
    header('Location: index.php');
    exit;
}


function confirmerSuppressionJeu(PDO $pdo, int $id): void
{
    $jeu = obtenirJeu($pdo, $id);

    if ($jeu === null) {
        afficherErreur('Commentaire introuvable.', 404);
        return;
    }

    $titrePage = 'Confirmer la suppression';
    require __DIR__ . '/../Vues/commentaires/confirmer-suppression.php';
}

function supprimerJeuAction(PDO $pdo, int $id): void
{
    $jeu = obtenirJeu($pdo, $id);

    if ($jeu === null) {
        afficherErreur('Commentaire introuvable.', 404);
        return;
    }

    supprimerJeu($pdo, $id);

    header('Location: index.php?action=' . $jeu['jeu_id']);
    exit;
}
