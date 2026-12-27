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

    // ganti password sendiri, atau admin mereset password pelanggan
    public function password()
    {
        if (($body = $this->body()) === null) {
            return $this->gagal('Permintaan tidak valid', 415);
        }
        $reset = ($body['aksi'] ?? '') === 'reset';
        if ($reset && $this->role() !== 'admin') {
            return $this->gagal('Akses ditolak.', 403);
        }
        $baru = trim((string) ($body['baru'] ?? ''));
        if (strlen($baru) < 6) {
            return $this->gagal('Password minimal 6 karakter!');
        }
        $model = new UserModel();
        $user  = $model->cari($reset ? trim((string) ($body['username'] ?? '')) : session()->get('user')['username']);
        if ($user === null || ($reset && $user['role'] !== 'user')) {
            return $this->gagal('Pelanggan tidak ditemukan.');
        }
        if (! $reset && ! password_verify(trim((string) ($body['lama'] ?? '')), $user['password'])) {
            return $this->gagal('Password lama salah.');
        }
        $model->ubah(static function (array $list) use ($user, $baru) {
            foreach ($list as $i => $u) {
                if ($u['username'] === $user['username']) {
                    $list[$i]['password'] = password_hash($baru, PASSWORD_DEFAULT);
                }
            }

            return $list;
        });
        // buka kunci login akun ini
        (new \App\Libraries\JsonStore('percobaan'))->ubah(static function (array $data) use ($user) {
            unset($data['u:' . strtolower($user['username'])]);

            return $data;
        });

        return $this->ok(['pesan' => 'Password berhasil diubah.']);
    }
}
