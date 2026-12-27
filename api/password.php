<?php
// Ganti password sendiri, atau admin mereset password pelanggan
require_once __DIR__ . '/../src/auth.php';

$body  = terimaPostJson();
wajibRole('admin', 'owner', 'user');
$reset = ($body['aksi'] ?? '') === 'reset';
if ($reset) {
    wajibRole('admin');
}
$baru = trim((string) ($body['baru'] ?? ''));
if (strlen($baru) < 6) {
    balasJson(['ok' => false, 'pesan' => 'Password minimal 6 karakter!'], 422);
}
$nama = $reset ? trim((string) ($body['username'] ?? '')) : userSekarang()['username'];
$user = cariUser(bacaData('users'), $nama);
if ($user === null || ($reset && $user['role'] !== 'user')) {
    balasJson(['ok' => false, 'pesan' => 'Pelanggan tidak ditemukan.'], 422);
}
if (!$reset && !password_verify(trim((string) ($body['lama'] ?? '')), $user['password'])) {
    balasJson(['ok' => false, 'pesan' => 'Password lama salah.'], 422);
}

ubahData('users', function (array $list) use ($user, $baru) {
    foreach ($list as $i => $u) {
        if ($u['username'] === $user['username']) {
            $list[$i]['password'] = password_hash($baru, PASSWORD_DEFAULT);
        }
    }

    return $list;
});
// buka kunci login akun ini
ubahData('percobaan', function (array $data) use ($user) {
    unset($data['u:' . strtolower($user['username'])]);

    return $data;
});

balasJson(['ok' => true, 'pesan' => 'Password berhasil diubah.']);
