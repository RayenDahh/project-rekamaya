<?php
// Manajemen user untuk admin. Hash password tidak pernah dikirim ke browser.
//   GET                                -> daftar user (username, role)
//   POST {"aksi":"hapus","username":..} -> hapus akun pelanggan (admin/owner tidak bisa dihapus)
require_once __DIR__ . '/../src/auth.php';

wajibRole('admin');
pastikanUsers();

$publik = fn(array $u) => ['username' => $u['username'], 'role' => $u['role'] ?? 'user'];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    balasJson(['ok' => true, 'users' => array_map($publik, bacaData('users'))]);
}

$body = terimaPostJson();
if (($body['aksi'] ?? '') !== 'hapus') {
    balasJson(['ok' => false, 'pesan' => 'Aksi tidak dikenal.'], 400);
}
$username = (string) ($body['username'] ?? '');

try {
    $hasil = ubahData('users', function (array $users) use ($username) {
        $users = array_values($users);
        $sisa  = [];
        $ketemu = false;
        foreach ($users as $u) {
            if ($u['username'] === $username) {
                if (($u['role'] ?? 'user') !== 'user') {
                    throw new DomainException('Akun admin/owner tidak dapat dihapus.');
                }
                $ketemu = true;
                continue;
            }
            $sisa[] = $u;
        }
        if (!$ketemu) {
            throw new DomainException('User tidak ditemukan.');
        }
        return $sisa;
    });
} catch (DomainException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 422);
}

balasJson(['ok' => true, 'users' => array_map($publik, $hasil)]);
