<?php

namespace App\Controllers;

use App\Libraries\JsonStore;
use DateTime;
use DateTimeZone;

class Pendaftaran extends BaseController
{
    // admin/owner melihat semua, pelanggan hanya miliknya
    public function index()
    {
        $user = session()->get('user');
        $list = (new JsonStore('pendaftaran'))->ubah(static fn (array $l) => $l);
        if ($user['role'] === 'user') {
            $list = array_values(array_filter($list, static fn ($r) => $r['username'] === $user['username']));
        }

        return $this->response->setJSON(['ok' => true, 'pendaftaran' => $list]);
    }

    public function kirim()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== 0) {
            return $this->balas(false, 'Permintaan tidak valid', 415);
        }
        $body = json_decode((string) $this->request->getBody(), true) ?: [];
        if (($body['aksi'] ?? '') !== 'kirim') {
            return $this->balas(false, 'Aksi tidak dikenal.', 400);
        }

        $data = [];
        foreach (['nama', 'alamat', 'telepon', 'paket'] as $k) {
            $data[$k] = trim((string) ($body[$k] ?? ''));
            if ($data[$k] === '') {
                return $this->balas(false, 'Semua data wajib diisi!', 422);
            }
        }
        if (mb_strlen($data['nama']) > 80 || mb_strlen($data['alamat']) > 200) {
            return $this->balas(false, 'Teks terlalu panjang.', 422);
        }
        // nomor: hanya angka, awalan 0 diganti 62
        $data['telepon'] = preg_replace('/^0/', '62', preg_replace('/\D+/', '', $data['telepon']));
        if (! preg_match('/^\d{9,15}$/', $data['telepon'])) {
            return $this->balas(false, 'Nomor telepon tidak valid.', 422);
        }
        $paket = (new JsonStore('paket'))->ubah(static fn (array $l) => $l);
        if (! in_array($data['paket'], array_column($paket, 'nama'), true)) {
            return $this->balas(false, 'Paket tidak ditemukan.', 422);
        }

        $username = session()->get('user')['username'];
        $tolak    = '';
        (new JsonStore('pendaftaran'))->ubah(static function (array $list) use ($data, $username, &$tolak) {
            foreach ($list as $r) {
                if ($r['username'] !== $username) {
                    continue;
                }
                if ($r['status'] === 'Menunggu Approval') {
                    $tolak = 'Pendaftaran Anda sebelumnya masih menunggu persetujuan admin.';
                } elseif ($r['status'] === 'Disetujui') {
                    $tolak = 'Anda sudah terdaftar sebagai pelanggan. Untuk mengganti paket, hubungi admin.';
                }
            }
            if ($tolak === '') {
                $list[] = [
                    'id'       => (int) round(microtime(true) * 1000),
                    'username' => $username,
                ] + $data + [
                    'status'  => 'Menunggu Approval',
                    'tanggal' => (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('j/n/Y H.i.s'),
                ];
            }

            return $list;
        });

        return $tolak === ''
            ? $this->balas(true, 'Pendaftaran berhasil dikirim! Silakan tunggu persetujuan admin.')
            : $this->balas(false, $tolak, 409);
    }

    // khusus admin: setujui, tolak, hapus
    public function proses()
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== 0) {
            return $this->balas(false, 'Permintaan tidak valid', 415);
        }
        $body   = json_decode((string) $this->request->getBody(), true) ?: [];
        $id     = (int) ($body['id'] ?? 0);
        $aksi   = $body['aksi'] ?? '';
        $status = ['setujui' => 'Disetujui', 'tolak' => 'Ditolak', 'hapus' => null];
        if (! array_key_exists($aksi, $status)) {
            return $this->balas(false, 'Aksi tidak dikenal.', 400);
        }

        $pesan = 'Data tidak ditemukan.';
        $kode  = 422;
        (new JsonStore('pendaftaran'))->ubah(static function (array $list) use ($id, $aksi, $status, &$pesan, &$kode) {
            foreach ($list as $i => $r) {
                if ((int) $r['id'] !== $id) {
                    continue;
                }
                if ($aksi === 'hapus') {
                    unset($list[$i]);
                } elseif ($r['status'] === 'Menunggu Approval') {
                    $list[$i]['status'] = $status[$aksi];
                } else {
                    $pesan = 'Pendaftaran ini sudah diproses.';
                    $kode  = 409;
                    break;
                }
                $pesan = 'Berhasil.';
                $kode  = 200;
                break;
            }

            return array_values($list);
        });

        return $this->balas($kode === 200, $pesan, $kode);
    }

    private function balas(bool $ok, string $pesan, int $kode = 200)
    {
        return $this->response->setStatusCode($kode)->setJSON(['ok' => $ok, 'pesan' => $pesan]);
    }
}
