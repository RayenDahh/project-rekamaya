<?php
// Dipakai bersama server bawaan PHP:   php -S localhost:8000 router.php
// Server bawaan PHP tidak membaca .htaccess, jadi folder rahasia dan halaman yang dilindungi
// dijaga di sini. Setiap permintaan dinormalkan dulu supaya trik penulisan URL tidak bisa lolos.

// 1. Normalkan path. Jangan pakai parse_url(): "//data/users.json" dianggap nama host oleh parse_url.
$uri  = (string) ($_SERVER['REQUEST_URI'] ?? '/');
$path = rawurldecode((string) strtok($uri, '?#'));
$path = preg_replace('#/+#', '/', str_replace('\\', '/', $path)); // //data/x  ->  /data/x
if ($path === '' || $path[0] !== '/') {
    $path = '/' . $path;
}

// 2. Blokir folder rahasia, file tersembunyi, dan router itu sendiri.
$terlarang = str_contains($path, '..')
    || str_contains($path, "\0")
    || preg_match('#(^|/)(data|src)(/|$)#i', $path)  // data JSON, bukti, dan kode internal
    || preg_match('#(^|/)\.#', $path)                // .git, .github, .htaccess, dst
    || preg_match('#^/router\.php#i', $path);

// 3. Periksa juga lokasi file yang sebenarnya (menangani huruf besar/kecil, titik di akhir nama
//    di Windows, dan sebagainya), bukan hanya tulisan URL-nya.
if (!$terlarang) {
    $nyata = realpath(__DIR__ . $path);
    if ($nyata !== false) {
        $rel = str_replace('\\', '/', substr($nyata, strlen(realpath(__DIR__)) + 1));
        $terlarang = (bool) preg_match('#^(data|src|\.git|\.github)(/|$)#i', $rel)
            || (bool) preg_match('#(^|/)\.#', $rel)
            || strcasecmp($rel, 'router.php') === 0;
    }
}

if ($terlarang) {
    http_response_code(404);
    echo '404 Not Found';
    return true;
}

// 4. Halaman yang dilindungi harus lewat penjaga (cek session di server).
//    Pencocokan sengaja longgar: server bawaan PHP tetap menyajikan file aslinya untuk
//    URL seperti /admin.html/ atau /ADMIN.HTML.
require_once __DIR__ . '/src/halaman.php';
if (preg_match('#^/(admin|owner|pembayaran|daftar)\.html#i', $path, $m)) {
    $nama = strtolower($m[1]) . '.html';
    $_GET['h'] = $nama;
    sajikanHalamanDilindungi($nama);
}

return false; // sisanya dilayani seperti biasa
