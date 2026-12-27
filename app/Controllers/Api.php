<?php

namespace App\Controllers;

use DomainException;
use LogicException;

class Api extends BaseController
{
    public function pembayaran()
    {
        require_once APPPATH . 'Native/auth.php';
        require_once APPPATH . 'Native/pembayaran.php';
        try {

// GET  : daftar tagihan (pelanggan: miliknya; admin/owner: semua). Tagihan bulanan diterbitkan
//        dan status terlambat diperbarui oleh server setiap kali dibuka.
// POST : {"aksi":"ajukan","id":"PAY-0001","metode":"DANA","referensi":"..","bukti":"<base64>"} -> pelanggan
//        {"aksi":"lunas","id":..} / {"aksi":"tolak","id":..,"alasan":..} /
//        {"aksi":"batalkan","id":..} / {"aksi":"terbit"}                       -> admin

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    $user = wajibRole('admin', 'owner', 'user');
    jalankanSinkron();
    balasJson(['ok' => true, 'pembayaran' => pembayaranUntuk($user)]);
}

$body = terimaPostJson();
$aksi = (string) ($body['aksi'] ?? '');
$id   = (string) ($body['id'] ?? '');

// cari tagihan di dalam $data (sudah terkunci) dan kembalikan referensinya
function &cariTagihan(array &$data, string $id): array
{
    foreach ($data as &$p) {
        if ($p['id'] === $id) {
            return $p;
        }
    }
    throw new DomainException('Tagihan tidak ditemukan.');
}

try {
    if ($aksi === 'ajukan') {
        $user      = wajibRole('user');
        $metode    = (string) ($body['metode'] ?? '');
        $referensi = trim((string) ($body['referensi'] ?? ''));
        if (!in_array($metode, METODE_BAYAR, true)) {
            throw new DomainException('Metode pembayaran tidak valid.');
        }
        if (panjang($referensi) > 60) {
            throw new DomainException('Nomor referensi maksimal 60 karakter.');
        }
        [$biner, $ekstensi] = periksaBukti((string) ($body['bukti'] ?? '')); // bukti wajib

        ubahData('pembayaran', function (array $data) use ($id, $user, $metode, $referensi, $biner, $ekstensi) {
            $data = array_values($data);
            $p = &cariTagihan($data, $id);
            if (($p['username'] ?? '') !== $user['username']) {
                throw new DomainException('Tagihan tidak ditemukan.'); // tagihan orang lain: pura-pura tidak ada
            }
            if (in_array($p['status'], [BAYAR_LUNAS, BAYAR_MENUNGGU, BAYAR_BATAL], true)) {
                throw new LogicException('Tagihan ini tidak bisa dibayar (' . $p['status'] . ').');
            }
            // file disimpan terakhir, setelah semua pengecekan lolos; bukti lama (kalau ada) diganti
            $lama = $p['bukti'] ?? null;
            $baru = simpanBukti($id, $biner, $ekstensi);
            if ($lama && $lama !== $baru) {
                hapusBukti($lama);
            }
            $p['metode']    = $metode;
            $p['referensi'] = $referensi;
            $p['bukti']     = $baru;
            $p['catatan']   = '';
            $p['status']    = BAYAR_MENUNGGU;
            return $data;
        });
        balasJson(['ok' => true, 'pembayaran' => pembayaranUntuk($user)]);
    }

    wajibRole('admin');
    $hariIni = date('Y-m-d');

    if ($aksi === 'terbit') {
        $baru = jalankanSinkron();
        balasJson(['ok' => true, 'baru' => $baru, 'pembayaran' => array_values(bacaData('pembayaran'))]);
    }

    if (!in_array($aksi, ['lunas', 'tolak', 'batalkan'], true)) {
        balasJson(['ok' => false, 'pesan' => 'Aksi tidak dikenal.'], 400);
    }
    $alasan = trim((string) ($body['alasan'] ?? ''));
    if (panjang($alasan) > 150) {
        throw new DomainException('Alasan maksimal 150 karakter.');
    }

    $hasil = ubahData('pembayaran', function (array $data) use ($aksi, $id, $alasan, $hariIni) {
        $data = array_values($data);
        $p = &cariTagihan($data, $id);

        if ($aksi === 'lunas') {
            if (in_array($p['status'], [BAYAR_LUNAS, BAYAR_BATAL], true)) {
                throw new LogicException('Tagihan tidak bisa diproses (' . $p['status'] . ').');
            }
            $p['status']       = BAYAR_LUNAS;
            $p['tanggalBayar'] = $hariIni;
            $p['metode']       = $p['metode'] ?: 'Verifikasi Admin';
            $p['catatan']      = '';
        } elseif ($aksi === 'tolak') {
            if ($p['status'] !== BAYAR_MENUNGGU) {
                throw new LogicException('Hanya pembayaran yang menunggu verifikasi yang bisa ditolak.');
            }
            $p['catatan']   = 'Ditolak admin' . ($alasan !== '' ? ': ' . $alasan : '');
            hapusBukti($p['bukti'] ?? null); // pelanggan harus mengunggah bukti yang baru
            $p['bukti']     = null;
            $p['metode']    = null;
            $p['referensi'] = '';
            $p['status']    = hitungStatusBayar(['status' => BAYAR_BELUM] + $p, $hariIni);
        } else { // batalkan
            if ($p['status'] === BAYAR_LUNAS) {
                throw new LogicException('Tagihan yang sudah lunas tidak bisa dibatalkan.');
            }
            $p['status'] = BAYAR_BATAL;
        }
        return $data;
    });
    balasJson(['ok' => true, 'pembayaran' => $hasil]);
} catch (DomainException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 422);
} catch (LogicException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 409);
} catch (RuntimeException $e) {
    balasJson(['ok' => false, 'pesan' => 'Server gagal menyimpan file. Coba lagi.'], 500);
}

        } catch (\Balasan $b) {
            return $this->response->setStatusCode($b->kode)->setHeader('Cache-Control', 'no-store')->setJSON($b->data);
        }
    }

    public function bukti()
    {
        require_once APPPATH . 'Native/auth.php';
        require_once APPPATH . 'Native/pembayaran.php';
        try {

// Menampilkan gambar bukti pembayaran:  api/bukti.php?id=PAY-0001
// Boleh dibuka oleh admin, owner (hanya melihat), dan pelanggan pemilik tagihan itu.

$user = wajibRole('admin', 'owner', 'user');
$id   = (string) ($_GET['id'] ?? '');

$tagihan = null;
foreach (bacaData('pembayaran') as $p) {
    if ($p['id'] === $id) {
        $tagihan = $p;
        break;
    }
}
// tagihan orang lain diperlakukan seperti tidak ada
if (!$tagihan || ($user['role'] === 'user' && ($tagihan['username'] ?? '') !== $user['username'])) {
    http_response_code(404);
    exit('Bukti tidak ditemukan.');
}

$nama = (string) ($tagihan['bukti'] ?? '');
$file = dirBukti() . '/' . $nama;
if (!preg_match(BUKTI_POLA, $nama) || !is_file($file)) {
    http_response_code(404);
    exit('Bukti tidak ditemukan.');
}

$tipe = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][pathinfo($nama, PATHINFO_EXTENSION)];
return $this->response->setHeader('Content-Type', $tipe)
    ->setHeader('X-Content-Type-Options', 'nosniff')
    ->setHeader('Cache-Control', 'private, no-cache')
    ->setBody((string) file_get_contents($file));

        } catch (\Balasan $b) {
            return $this->response->setStatusCode($b->kode)->setHeader('Cache-Control', 'no-store')->setJSON($b->data);
        }
    }
}
