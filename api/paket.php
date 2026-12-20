<?php
// GET  : daftar paket (terbuka untuk semua pengunjung).
// POST : ubah paket, hanya untuk admin yang login.
//        {"aksi":"simpan","paket":{...,"id":3}}  (tanpa id = paket baru)
//        {"aksi":"hapus","id":3}
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/paket.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    balasJson(['ok' => true, 'paket' => bacaPaket()]);
}

$body = terimaPostJson();

$user = userSekarang();
if (!$user || $user['role'] !== 'admin') {
    balasJson(['ok' => false, 'pesan' => 'Akses ditolak. Silakan login sebagai admin.'], 403);
}

bacaPaket(); // pastikan paket.json sudah ada
$aksi = (string) ($body['aksi'] ?? '');

try {
    if ($aksi === 'simpan') {
        $baru = bersihkanPaket((array) ($body['paket'] ?? []));
        $id   = isset($body['paket']['id']) ? (int) $body['paket']['id'] : 0;

        $hasil = ubahData('paket', function (array $list) use ($baru, $id) {
            $list = array_values($list);

            // nama paket dipakai sebagai kunci di data pendaftaran/tagihan, jadi harus unik
            foreach ($list as $p) {
                if ((int) $p['id'] !== $id && strtolower($p['nama']) === strtolower($baru['nama'])) {
                    throw new DomainException('Nama paket sudah dipakai.');
                }
            }

            // hanya satu paket yang boleh populer
            if ($baru['populer']) {
                foreach ($list as &$p) {
                    $p['populer'] = false;
                }
                unset($p);
            }

            if ($id > 0) {
                $ketemu = false;
                foreach ($list as &$p) {
                    if ((int) $p['id'] === $id) {
                        $p = ['id' => $id] + $baru;
                        $ketemu = true;
                    }
                }
                unset($p);
                if (!$ketemu) {
                    throw new DomainException('Paket tidak ditemukan.');
                }
            } else {
                $maks = $list ? max(array_map(fn($p) => (int) $p['id'], $list)) : 0;
                $list[] = ['id' => $maks + 1] + $baru;
            }
            return $list;
        });
    } elseif ($aksi === 'hapus') {
        $id = (int) ($body['id'] ?? 0);
        $hasil = ubahData('paket', function (array $list) use ($id) {
            $sisa = array_values(array_filter($list, fn($p) => (int) $p['id'] !== $id));
            if (count($sisa) === count($list)) {
                throw new DomainException('Paket tidak ditemukan.');
            }
            return $sisa;
        });
    } else {
        balasJson(['ok' => false, 'pesan' => 'Aksi tidak dikenal.'], 400);
    }
} catch (DomainException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 422);
}

balasJson(['ok' => true, 'paket' => array_values($hasil)]);
