<?php

namespace App\Models;

class UserModel extends JsonModel
{
    protected string $nama = 'users';

    // tanpa hash password
    public function publik(): array
    {
        return array_map(static fn ($u) => ['username' => $u['username'], 'role' => $u['role']], $this->semua());
    }
}
