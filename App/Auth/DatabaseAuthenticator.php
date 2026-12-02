<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class DatabaseAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $login, string $password): ?IIdentity
    {
        $users = User::getAll(
            whereClause: 'username = ? OR email = ?',
            whereParams: [$login, $login],
            limit: 1
        );
        $user = $users[0] ?? null;

        if ($user !== null && password_verify($password, $user->password_hash)) {
            $user->password_hash = '';
            return $user;
        }

        return null;
    }
}
