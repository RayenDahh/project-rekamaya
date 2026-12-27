<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends ApiController
{
    public function index()
    {
        return $this->ok(['users' => (new UserModel())->publik()]);
    }

    public function hapus()
    {
        if (($body = $this->body()) === null || ($body['aksi'] ?? '') !== 'hapus') {
            return $this->gagal('Permintaan tidak valid', 400);
        }
        $nama  = (string) ($body['username'] ?? '');
        $model = new UserModel();
        $role  = array_column($model->semua(), 'role', 'username')[$nama] ?? null;

        if ($role !== 'user') {
            return $this->gagal($role ? 'Akun admin/owner tidak dapat dihapus.' : 'User tidak ditemukan.');
        }
        $model->hapus('username', $nama);

        return $this->index();
    }
}
