<?php
// Penjaga halaman: server yang memutuskan siapa boleh membuka halaman tertentu,
// sebelum isi halamannya dikirim. (Cek role di JavaScript hanya untuk tampilan.)

require_once __DIR__ . '/auth.php';

// halaman => role yang boleh membukanya
const HALAMAN_DILINDUNGI = [
    'admin.html'      => ['admin'],
    'owner.html'      => ['owner'],
    'pembayaran.html' => ['user'],
    'daftar.html'     => ['user'],
];

function halamanUtama(string $role): string
{
    return ['admin' => 'admin.html', 'owner' => 'owner.html'][$role] ?? 'index.html';
}

function sajikanHalamanDilindungi(string $nama): never
{
    $nama = strtolower($nama);
    $aturan = HALAMAN_DILINDUNGI[$nama] ?? null;
    if ($aturan === null || !is_file(dirname(__DIR__) . '/' . $nama)) {
        http_response_code(404);
        exit('404 Not Found');
    }

    // jangan disimpan di cache, supaya tombol "kembali" setelah logout tidak menampilkan halaman lama
    header('Cache-Control: no-store');

    $user = userSekarang();
    if (!$user) {
        $tujuan = 'login.html';
        if ($aturan === ['user']) { // halaman pelanggan: setelah login kembali ke halaman ini
            $query = $_GET;
            unset($query['h']);
            $next = $nama . ($query ? '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986) : '');
            $tujuan .= '?next=' . rawurlencode($next);
        }
        header('Location: ' . $tujuan);
        exit;
    }
    if (!in_array($user['role'], $aturan, true)) {
        header('Location: ' . halamanUtama($user['role'])); // salah role: kembalikan ke halamannya sendiri
        exit;
    }

    // samakan localStorage (dipakai tampilan) dengan session yang sah, sebelum skrip halaman berjalan
    $opsi = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    $role = json_encode($user['role'], $opsi);
    $nama_user = json_encode($user['username'], $opsi);
    $info = json_encode(['username' => $user['username'], 'role' => $user['role']], $opsi);
    $sisip = "<script>try{localStorage.setItem('role',$role);localStorage.setItem('username',$nama_user);"
           . "localStorage.setItem('currentUser',JSON.stringify($info));}catch(e){}</script>";

    $html = (string) file_get_contents(dirname(__DIR__) . '/' . $nama);
    $html = preg_replace_callback('/<head[^>]*>/i', fn($m) => $m[0] . $sisip, $html, 1);

    header('Content-Type: text/html; charset=utf-8');
    echo $html;
    exit;
}
