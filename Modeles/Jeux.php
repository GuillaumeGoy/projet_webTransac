$messages = [];
$messageErreur = null;

try{
    require __DIR__ . '/config/database.php';

    $requete = $pdo->prepare(
        'SELECT game_id, name, genre
        FROM games
        ORDER BY genre DESC, id DESC' 
    );
    $requete->execute();
    $messages = $requete -> fetchAll();
} catch(Throwable $exception){
    error_log($exception->getMessage());
    $messageErreur = 'Impossible de charger les messages.';
}

