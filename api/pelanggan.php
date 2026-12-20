<?php
// GET  : admin dan owner melihat daftar pelanggan.
// POST : khusus admin.
//        {"aksi":"simpan","pelanggan":{nama,alamat,wa,paket,status,"id":..}}  (tanpa id = baru)
//        {"aksi":"hapus","id":..}
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/pelanggan.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    wajibRole('admin', 'owner');
    balasJson(['ok' => true, 'pelanggan' => bacaPelanggan()]);
}

$body = terimaPostJson();
wajibRole('admin');
$aksi = (string) ($body['aksi'] ?? '');

try {
    if ($aksi === 'simpan') {
        $baru = bersihkanPelanggan((array) ($body['pelanggan'] ?? []));
        $id   = (int) ($body['pelanggan']['id'] ?? 0);

        $hasil = ubahData('pelanggan', function (array $list) use ($baru, $id) {
            $list = array_values($list);
            if ($id > 0) {
                $ketemu = false;
                foreach ($list as &$p) {
                    if ((int) $p['id'] === $id) {
                        $p = array_merge($p, $baru); // username (kalau ada) tetap dipertahankan
                        $ketemu = true;
                    }
                }
                unset($p);
                if (!$ketemu) {
                    throw new DomainException('Pelanggan tidak ditemukan.');
                }
            } else {
                $list[] = ['id' => idBaru($list)] + $baru;
            }
            return $list;
        });
    } elseif ($aksi === 'hapus') {
        $id = (int) ($body['id'] ?? 0);
        $hasil = ubahData('pelanggan', function (array $list) use ($id) {
            $sisa = array_values(array_filter($list, fn($p) => (int) $p['id'] !== $id));
            if (count($sisa) === count($list)) {
                throw new DomainException('Pelanggan tidak ditemukan.');
            }
            return $sisa;
        });
    } else {
        balasJson(['ok' => false, 'pesan' => 'Aksi tidak dikenal.'], 400);
    }
} catch (DomainException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 422);
}

balasJson(['ok' => true, 'pelanggan' => array_values($hasil)]);
