<?php
// GET  : admin/owner melihat semua pendaftaran; pelanggan hanya melihat miliknya sendiri.
// POST : {"aksi":"kirim", nama, alamat, telepon, paket}   -> pelanggan mengirim pendaftaran
//        {"aksi":"setujui","id":..} / {"aksi":"tolak","id":..} / {"aksi":"hapus","id":..} -> admin
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/pendaftaran.php';
require_once __DIR__ . '/../src/pembayaran.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    $user  = wajibRole('admin', 'owner', 'user');
    $semua = bacaPendaftaran();
    if ($user['role'] === 'user') {
        $semua = array_values(array_filter($semua, fn($r) => ($r['username'] ?? '') === $user['username']));
    }
    balasJson(['ok' => true, 'pendaftaran' => $semua]);
}

$body = terimaPostJson();
$aksi = (string) ($body['aksi'] ?? '');

try {
    if ($aksi === 'kirim') {
        $user = wajibRole('user');
        $data = bersihkanPendaftaran($body);

        ubahData('pendaftaran', function (array $list) use ($user, $data) {
            $list = array_values($list);
            // pendaftaran yang ditolak boleh diajukan lagi, tapi tidak boleh ada yang menunggu,
            // dan pelanggan yang sudah disetujui tidak boleh mendaftar lagi (bisa menimbulkan tagihan ganda)
            foreach ($list as $r) {
                if (($r['username'] ?? '') !== $user['username']) {
                    continue;
                }
                if ($r['status'] === STATUS_MENUNGGU) {
                    throw new LogicException('Pendaftaran Anda sebelumnya masih menunggu persetujuan admin.');
                }
                if ($r['status'] === STATUS_DISETUJUI) {
                    throw new LogicException('Anda sudah terdaftar sebagai pelanggan (paket ' . $r['paket'] . '). Untuk mengganti paket, hubungi admin.');
                }
            }
            $list[] = ['id' => idBaru($list), 'username' => $user['username']] + $data + [
                'status'  => STATUS_MENUNGGU,
                'tanggal' => tanggalSekarang(),
            ];
            return $list;
        });
        balasJson(['ok' => true, 'pesan' => 'Pendaftaran berhasil dikirim! Silakan tunggu persetujuan admin.']);
    }

    wajibRole('admin');
    $id = (int) ($body['id'] ?? 0);

    if ($aksi === 'setujui' || $aksi === 'tolak') {
        $baru = $aksi === 'setujui' ? STATUS_DISETUJUI : STATUS_DITOLAK;

        $alasan = trim((string) ($body['alasan'] ?? ''));
        if (preg_match('/^.{151}/us', $alasan)) {
            balasJson(['ok' => false, 'pesan' => 'Alasan maksimal 150 karakter.'], 422);
        }

        $daftar = ubahData('pendaftaran', function (array $list) use ($id, $baru, $aksi, $alasan) {
            $list = array_values($list);
            $ketemu = null;
            foreach ($list as &$r) {
                if ((int) $r['id'] === $id) {
                    if ($r['status'] !== STATUS_MENUNGGU) {
                        throw new LogicException('Pendaftaran ini sudah diproses.');
                    }
                    $r['status'] = $baru;
                    if ($aksi === 'tolak') {
                        $r['alasan'] = $alasan;
                    }
                    $ketemu = $r;
                }
            }
            unset($r);
            if (!$ketemu) {
                throw new DomainException('Data tidak ditemukan.');
            }
            if ($aksi === 'setujui') {
                upsertPelangganDariPendaftaran($ketemu); // masuk ke Data Pelanggan
            }
            return $list;
        });
        if ($aksi === 'setujui') {
            jalankanSinkron(); // tagihan pertama langsung terbit (setelah kunci pendaftaran dilepas)
        }
        balasJson(['ok' => true, 'pendaftaran' => $daftar, 'pelanggan' => bacaPelanggan()]);
    }

    if ($aksi === 'hapus') {
        $daftar = ubahData('pendaftaran', function (array $list) use ($id) {
            $sisa = array_values(array_filter($list, fn($r) => (int) $r['id'] !== $id));
            if (count($sisa) === count($list)) {
                throw new DomainException('Data tidak ditemukan.');
            }
            return $sisa;
        });
        balasJson(['ok' => true, 'pendaftaran' => $daftar]);
    }

    balasJson(['ok' => false, 'pesan' => 'Aksi tidak dikenal.'], 400);
} catch (DomainException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 422);
} catch (LogicException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 409);
}
