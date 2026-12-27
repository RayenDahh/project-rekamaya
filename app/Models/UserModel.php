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

    // akun demo dibuat kalau data masih kosong
    public function semua(): array
    {
        return $this->ubah(fn (array $u) => $u ?: [
            $this->akun('admin', 'admin123', 'admin'),
            $this->akun('owner', 'owner123', 'owner'),
        ]);
    }

    public function cari(string $username): ?array
    {
        foreach ($this->semua() as $u) {
            if (strcasecmp($u['username'], $username) === 0) {
                return $u;
            }
        }

        return null;
    }

    // false kalau username sudah dipakai
    public function daftar(string $username, string $password): bool
    {
        $this->semua();
        $ok = true;
        $this->ubah(function (array $list) use ($username, $password, &$ok) {
            foreach ($list as $u) {
                if (strcasecmp($u['username'], $username) === 0) {
                    $ok = false;

                    return $list;
                }
            }
            $list[] = $this->akun($username, $password, 'user');

            return $list;
        });

        return $ok;
    }

    private function akun(string $username, string $password, string $role): array
    {
        return ['username' => $username, 'password' => password_hash($password, PASSWORD_DEFAULT), 'role' => $role];
    }
}
