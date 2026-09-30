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


    public function creationCompte(string $username, string $passwordHache): void
    {
        $this->executer(
            'INSERT INTO user (username, password) 
             VALUES (:username, :password)',
            [
                'username' => $username,
                'password' => $passwordHache
            ]
        );
    }
}
