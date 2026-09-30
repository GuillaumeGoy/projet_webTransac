<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Utilisateur extends Modele
{
    public function trouverParIdentifiant(string $username): ?array
    {
        $user = $this->executer(
            'SELECT user_id, username, password, nom
             FROM user
             WHERE username = :username',
            ['username' => $username]
        )->fetch();

        return $user ?: null;
    }
}
