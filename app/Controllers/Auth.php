<?php

namespace App\Controllers;

use App\Libraries\JsonStore;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        $body = $this->bodyJson();
        if ($body === null) {
            return $this->balas(['ok' => false, 'pesan' => 'Permintaan tidak valid'], 415);
        }
        $username = trim((string) ($body['username'] ?? ''));
        $password = trim((string) ($body['password'] ?? ''));
        if ($username === '' || $password === '') {
            return $this->balas(['ok' => false, 'pesan' => 'Username dan Password wajib diisi!'], 422);
        }

        // maksimal 5 percobaan per akun, lalu dikunci 5 menit
        $kunci   = 'u:' . strtolower($username);
        $dikunci = false;
        $percobaan = new JsonStore('percobaan');
        $percobaan->ubah(function (array $data) use ($kunci, &$dikunci) {
            // catatan lebih tua dari 5 menit dibuang
            $data = array_filter($data, static fn ($c) => $c['waktu'] > time() - 300);
            $n    = $data[$kunci]['n'] ?? 0;
            if ($n >= 5) {
                $dikunci = true;
            } else {
                $data[$kunci] = ['n' => $n + 1, 'waktu' => time()];
            }

            return $data;
        });
        if ($dikunci) {
            return $this->balas(['ok' => false, 'pesan' => 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.'], 429);
        }

        $user = (new UserModel())->cari($username);
        if ($user === null || ! password_verify($password, $user['password'])) {
            usleep(300000);

            return $this->balas(['ok' => false, 'pesan' => 'Username atau password salah!'], 401);
        }

        $percobaan->ubah(static function (array $data) use ($kunci) {
            unset($data[$kunci]);

            return $data;
        });

        session()->regenerate(true);
        session()->set('user', ['username' => $user['username'], 'role' => $user['role']]);

        return $this->balas([
            'ok'       => true,
            'username' => $user['username'],
            'role'     => $user['role'],
            'redirect' => $this->tujuan($user['role'], (string) ($body['next'] ?? '')),
        ]);
    }

    public function register()
    {
        $body = $this->bodyJson();
        if ($body === null) {
            return $this->balas(['ok' => false, 'pesan' => 'Permintaan tidak valid'], 415);
        }
        $data = [];
        foreach (['username', 'password', 'confirmPassword'] as $k) {
            $data[$k] = trim((string) ($body[$k] ?? ''));
        }

        $valid = $this->validateData($data, [
            'username'        => 'required|regex_match[/^[A-Za-z0-9_.]{3,30}$/]',
            'password'        => 'required|min_length[6]',
            'confirmPassword' => 'required|matches[password]',
        ], [
            'username'        => ['required' => 'Username wajib diisi!', 'regex_match' => 'Username 3-30 karakter, hanya huruf, angka, titik, dan underscore.'],
            'password'        => ['required' => 'Password wajib diisi!', 'min_length' => 'Password minimal 6 karakter!'],
            'confirmPassword' => ['required' => 'Konfirmasi Password wajib diisi!', 'matches' => 'Konfirmasi password tidak sama!'],
        ]);
        if (! $valid) {
            $errors = $this->validator->getErrors();

            return $this->balas(['ok' => false, 'pesan' => reset($errors)], 422);
        }
        if (in_array(strtolower($data['username']), ['admin', 'owner'], true)) {
            return $this->balas(['ok' => false, 'pesan' => 'Username tersebut tidak diperbolehkan!'], 422);
        }

        if (! (new UserModel())->daftar($data['username'], $data['password'])) {
            return $this->balas(['ok' => false, 'pesan' => 'Username sudah digunakan!'], 409);
        }

        return $this->balas(['ok' => true, 'pesan' => 'Registrasi berhasil! Silakan login.']);
    }

    public function logout()
    {
        if ($this->bodyJson() === null) {
            return $this->balas(['ok' => false, 'pesan' => 'Permintaan tidak valid'], 415);
        }
        session()->destroy();

        return $this->balas(['ok' => true]);
    }

    public function me()
    {
        $user = session()->get('user');

        return $this->balas(['ok' => $user !== null, 'user' => $user]);
    }

    // Hanya terima JSON (perlindungan dasar CSRF, sama seperti versi native)
    private function bodyJson(): ?array
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== 0) {
            return null;
        }
        $body = json_decode((string) $this->request->getBody(), true);

        return is_array($body) ? $body : null;
    }

    private function balas(array $data, int $kode = 200)
    {
        return $this->response->setStatusCode($kode)->setHeader('Cache-Control', 'no-store')->setJSON($data);
    }

    private function tujuan(string $role, string $next): string
    {
        if ($role === 'admin' || $role === 'owner') {
            return $role . '.html';
        }

        return preg_match('/^[a-z0-9_-]+\.html(\?[a-z0-9_%.=&+-]*)?$/i', $next) ? $next : 'index.html';
    }
}
