<?php
// Mengembalikan pengguna yang sedang login (dari session), dipakai halaman lain nanti.
require_once __DIR__ . '/../src/auth.php';

$user = userSekarang();
balasJson(['ok' => $user !== null, 'user' => $user]);
