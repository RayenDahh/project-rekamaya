<?php

namespace App\Controllers;

use DomainException;
use LogicException;

class Api extends BaseController
{
    public function pendaftaran()
    {
        require_once APPPATH . 'Native/auth.php';
        require_once APPPATH . 'Native/pendaftaran.php';
        require_once APPPATH . 'Native/pembayaran.php';
        try {

// GET  : admin/owner melihat semua pendaftaran; pelanggan hanya melihat miliknya sendiri.
// POST : {"aksi":"kirim", nama, alamat, telepon, paket}   -> pelanggan mengirim pendaftaran
//        {"aksi":"setujui","id":..} / {"aksi":"tolak","id":..} / {"aksi":"hapus","id":..} -> admin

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

        $daftar = ubahData('pendaftaran', function (array $list) use ($id, $baru, $aksi) {
            $list = array_values($list);
            $ketemu = null;
            foreach ($list as &$r) {
                if ((int) $r['id'] === $id) {
                    if ($r['status'] !== STATUS_MENUNGGU) {
                        throw new LogicException('Pendaftaran ini sudah diproses.');
                    }
                    $r['status'] = $baru;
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

        } catch (\Balasan $b) {
            return $this->response->setStatusCode($b->kode)->setHeader('Cache-Control', 'no-store')->setJSON($b->data);
        }
    }

    public function pelanggan()
    {
        require_once APPPATH . 'Native/auth.php';
        require_once APPPATH . 'Native/pelanggan.php';
        try {

// GET  : admin dan owner melihat daftar pelanggan.
// POST : khusus admin.
//        {"aksi":"simpan","pelanggan":{nama,alamat,wa,paket,status,"id":..}}  (tanpa id = baru)
//        {"aksi":"hapus","id":..}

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

        } catch (\Balasan $b) {
            return $this->response->setStatusCode($b->kode)->setHeader('Cache-Control', 'no-store')->setJSON($b->data);
        }
    }

    public function users()
    {
        require_once APPPATH . 'Native/auth.php';
        try {

// Manajemen user untuk admin. Hash password tidak pernah dikirim ke browser.
//   GET                                -> daftar user (username, role)
//   POST {"aksi":"hapus","username":..} -> hapus akun pelanggan (admin/owner tidak bisa dihapus)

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

        } catch (\Balasan $b) {
            return $this->response->setStatusCode($b->kode)->setHeader('Cache-Control', 'no-store')->setJSON($b->data);
        }
    }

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
