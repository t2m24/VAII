<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

class User extends Model implements IIdentity
{
    protected static ?string $tableName = 'users';

    public ?int $id = null;
    public string $username = '';
    public string $email = '';
    public string $password_hash = '';
    public string $role = 'user';
    public ?string $created_at = null;

    public function getName(): string
    {
        return $this->username;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function jsonSerialize(): array
    {
        $data = parent::jsonSerialize();
        unset($data['password_hash']);
        return $data;
    }
}
