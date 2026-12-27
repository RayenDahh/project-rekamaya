<?php

namespace App\Controllers;

use App\Libraries\JsonStore;
use DomainException;

class Paket extends BaseController
{
    // GET: daftar paket, terbuka untuk semua
    public function index()
    {
        return $this->response->setJSON(['ok' => true, 'paket' => $this->semua()]);
    }

    // POST: simpan atau hapus paket, khusus admin
    public function ubah()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== 0) {
            return $this->gagal('Permintaan tidak valid', 415);
        }
        if ((session()->get('user')['role'] ?? '') !== 'admin') {
            return $this->gagal('Akses ditolak. Silakan login sebagai admin.', 403);
        }
        $body = json_decode((string) $this->request->getBody(), true);
        if (! is_array($body)) {
            return $this->gagal('Data tidak valid', 400);
        }

        $this->semua();
        $store = new JsonStore('paket');
        $aksi  = $body['aksi'] ?? '';

        try {
            if ($aksi === 'simpan') {
                $input = (array) ($body['paket'] ?? []);
                $baru  = $this->bersihkan($input);
                $id    = (int) ($input['id'] ?? 0);
                $hasil = $store->ubah(fn (array $list) => $this->simpan($list, $id, $baru));
            } elseif ($aksi === 'hapus') {
                $id    = (int) ($body['id'] ?? 0);
                $hasil = $store->ubah(static function (array $list) use ($id) {
                    $sisa = array_values(array_filter($list, static fn ($p) => (int) $p['id'] !== $id));
                    if (count($sisa) === count($list)) {
                        throw new DomainException('Paket tidak ditemukan.');
                    }

                    return $sisa;
                });
            } else {
                return $this->gagal('Aksi tidak dikenal.', 400);
            }
        } catch (DomainException $e) {
            return $this->gagal($e->getMessage(), 422);
        }

        return $this->response->setJSON(['ok' => true, 'paket' => $hasil]);
    }

    private function gagal(string $pesan, int $kode)
    {
        return $this->response->setStatusCode($kode)->setJSON(['ok' => false, 'pesan' => $pesan]);
    }

    private function simpan(array $list, int $id, array $baru): array
    {
        $ketemu = false;

        foreach ($list as $p) {
            if ((int) $p['id'] !== $id && mb_strtolower($p['nama']) === mb_strtolower($baru['nama'])) {
                throw new DomainException('Nama paket sudah dipakai.');
            }
        }

        foreach ($list as $i => $p) {
            if ($baru['populer']) {
                $list[$i]['populer'] = false; // hanya satu paket populer
            }
            if ((int) $p['id'] === $id) {
                $list[$i] = ['id' => $id] + $baru;
                $ketemu   = true;
            }
        }

        if ($id > 0 && ! $ketemu) {
            throw new DomainException('Paket tidak ditemukan.');
        }
        if ($id <= 0) {
            $list[] = ['id' => max([0, ...array_column($list, 'id')]) + 1] + $baru;
        }

        return $list;
    }

    private function bersihkan(array $in): array
    {
        $data = [];
        foreach (['nama' => 60, 'speed' => 30, 'harga' => 30, 'deskripsi' => 150] as $k => $maks) {
            $data[$k] = trim((string) ($in[$k] ?? ''));
            if (mb_strlen($data[$k]) > $maks) {
                throw new DomainException('Teks terlalu panjang.');
            }
        }
        if ($data['nama'] === '' || $data['speed'] === '' || $data['harga'] === '') {
            throw new DomainException('Nama, kecepatan, dan harga wajib diisi.');
        }
        if (! preg_match('/\d/', $data['harga'])) {
            throw new DomainException('Harga harus berisi angka, contoh: Rp 150.000');
        }

        $fitur = [];
        foreach ((array) ($in['fitur'] ?? []) as $f) {
            $f = trim((string) $f);
            if (mb_strlen($f) > 120) {
                throw new DomainException('Satu fitur maksimal 120 karakter.');
            }
            if ($f !== '') {
                $fitur[] = $f;
            }
        }
        if (count($fitur) > 10) {
            throw new DomainException('Fitur maksimal 10 baris.');
        }

        return $data + ['fitur' => $fitur, 'populer' => ! empty($in['populer'])];
    }

    // Semua paket; isi paket bawaan kalau masih kosong
    private function semua(): array
    {
        return (new JsonStore('paket'))->ubah(fn (array $list) => $list ?: $this->bawaan());
    }

    private function bawaan(): array
    {
        return [
            ['id' => 1, 'nama' => 'Lite 10 Mbps', 'speed' => '10 Mbps', 'harga' => 'Rp 100.000', 'populer' => true,
             'deskripsi' => 'Untuk kebutuhan dasar',
             'fitur' => ['Cocok untuk 1–5 perangkat', 'Browsing & media sosial lancar', 'IP Dinamis']],
            ['id' => 2, 'nama' => 'Home 15 Mbps', 'speed' => '15 Mbps', 'harga' => 'Rp 150.000', 'populer' => false,
             'deskripsi' => 'Untuk keluarga kecil',
             'fitur' => ['Cocok untuk 1–10 perangkat', 'Streaming HD & video call lancar', 'IP Dinamis']],
            ['id' => 3, 'nama' => 'Stream 20 Mbps', 'speed' => '20 Mbps', 'harga' => 'Rp 200.000', 'populer' => false,
             'deskripsi' => 'Untuk kebutuhan premium',
             'fitur' => ['Streaming 4K & gaming lancar', 'Cocok untuk 10–15 perangkat, WFH & online meeting', 'IP Dinamis']],
            ['id' => 4, 'nama' => 'Max 30 Mbps', 'speed' => '30 Mbps', 'harga' => 'Rp 280.000', 'populer' => false,
             'deskripsi' => 'Untuk kebutuhan intensif',
             'fitur' => ['Streaming 4K, gaming & upload lebih maksimal', 'Cocok untuk 1–20 perangkat & aktivitas online tanpa hambatan', 'IP Dinamis']],
        ];
    }
}
