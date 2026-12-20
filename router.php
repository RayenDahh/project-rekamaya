<?php
// Dipakai bersama server bawaan PHP:   php -S localhost:8000 router.php
// Server bawaan PHP tidak membaca .htaccess, jadi folder rahasia diblokir di sini.

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

$terlarang = str_contains($path, '..')
    || preg_match('#(^|/)(data|src)(/|$)#', $path)   // data JSON dan kode internal
    || preg_match('#(^|/)\.#', $path)                // .git, .github, .htaccess, dst
    || $path === '/router.php';

if ($terlarang) {
    http_response_code(404);
    echo '404 Not Found';
    return true;
}

return false; // sisanya dilayani seperti biasa
