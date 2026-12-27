<?php

namespace App\Controllers;

use App\Models\PembayaranModel as M;
use DomainException;
use LogicException;
use RuntimeException;

class Pembayaran extends ApiController
{
    public function index()
    {
        M::jalankanSinkron();

        return $this->daftar();
    }

    public function proses()
    {
        if (($body = $this->body()) === null) {
            return $this->gagal('Permintaan tidak valid', 415);
        }
        $aksi = $body['aksi'] ?? '';
        $id   = (string) ($body['id'] ?? '');

        try {
            if ($aksi === 'ajukan') {
                return $this->ajukan($id, $body);
            }
            if ($this->role() !== 'admin') {
                return $this->gagal('Akses ditolak.', 403);
            }
            if ($aksi === 'terbit') {
                $baru = M::jalankanSinkron();

                return $this->ok(['baru' => $baru, 'pembayaran' => (new M())->semua()]);
            }
            if (! in_array($aksi, ['lunas', 'tolak', 'batalkan'], true)) {
                return $this->gagal('Aksi tidak dikenal.', 400);
            }
            $alasan = trim((string) ($body['alasan'] ?? ''));
            if (mb_strlen($alasan) > 150) {
                return $this->gagal('Alasan maksimal 150 karakter.');
            }
            $this->ubahTagihan($id, static function (array $p) use ($aksi, $alasan) {
                if ($aksi === 'lunas') {
                    if (in_array($p['status'], [M::BAYAR_LUNAS, M::BAYAR_BATAL], true)) {
                        throw new LogicException('Tagihan tidak bisa diproses (' . $p['status'] . ').');
                    }

                    return ['status' => M::BAYAR_LUNAS, 'tanggalBayar' => M::hariIni(),
                        'metode' => $p['metode'] ?: 'Verifikasi Admin', 'catatan' => ''] + $p;
                }
                if ($aksi === 'tolak') {
                    if ($p['status'] !== M::BAYAR_MENUNGGU) {
                        throw new LogicException('Hanya pembayaran yang menunggu verifikasi yang bisa ditolak.');
                    }
                    M::hapusBukti($p['bukti']);
                    $p = ['catatan' => 'Ditolak admin' . ($alasan !== '' ? ': ' . $alasan : ''), 'bukti' => null,
                        'metode' => null, 'referensi' => '', 'status' => M::BAYAR_BELUM] + $p;
                    $p['status'] = M::hitungStatusBayar($p, M::hariIni());

                    return $p;
                }
                if ($p['status'] === M::BAYAR_LUNAS) {
                    throw new LogicException('Tagihan yang sudah lunas tidak bisa dibatalkan.');
                }

                return ['status' => M::BAYAR_BATAL] + $p;
            });
        } catch (DomainException $e) {
            return $this->gagal($e->getMessage());
        } catch (LogicException $e) {
            return $this->gagal($e->getMessage(), 409);
        } catch (RuntimeException $e) {
            return $this->gagal('Server gagal menyimpan file. Coba lagi.', 500);
        }

        return $this->daftar();
    }

    public function bukti()
    {
        $id      = (string) $this->request->getGet('id');
        $tagihan = array_column($this->milikSaya(), null, 'id')[$id] ?? null;
        $nama    = (string) ($tagihan['bukti'] ?? '');
        $file    = M::dirBukti() . '/' . $nama;

        if (! preg_match(M::BUKTI_POLA, $nama) || ! is_file($file)) {
            return $this->gagal('Bukti tidak ditemukan.', 404);
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($file))
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-cache')
            ->setBody((string) file_get_contents($file));
    }

    private function ajukan(string $id, array $body)
    {
        if ($this->role() !== 'user') {
            return $this->gagal('Akses ditolak.', 403);
        }
        $metode    = (string) ($body['metode'] ?? '');
        $referensi = trim((string) ($body['referensi'] ?? ''));
        if (! in_array($metode, M::METODE_BAYAR, true)) {
            return $this->gagal('Metode pembayaran tidak valid.');
        }
        if (mb_strlen($referensi) > 60) {
            return $this->gagal('Nomor referensi maksimal 60 karakter.');
        }
        [$biner, $ext] = M::periksaBukti((string) ($body['bukti'] ?? ''));
        $saya          = session()->get('user')['username'];

        $this->ubahTagihan($id, static function (array $p) use ($saya, $metode, $referensi, $biner, $ext) {
            if ($p['username'] !== $saya) {
                throw new DomainException('Tagihan tidak ditemukan.');
            }
            if (in_array($p['status'], [M::BAYAR_LUNAS, M::BAYAR_MENUNGGU, M::BAYAR_BATAL], true)) {
                throw new LogicException('Tagihan ini tidak bisa dibayar (' . $p['status'] . ').');
            }
            $baru = M::simpanBukti($p['id'], $biner, $ext);
            if ($p['bukti'] !== $baru) {
                M::hapusBukti($p['bukti']);
            }

            return ['metode' => $metode, 'referensi' => $referensi, 'bukti' => $baru,
                'catatan' => '', 'status' => M::BAYAR_MENUNGGU] + $p;
        });

        return $this->daftar();
    }

    private function ubahTagihan(string $id, callable $fn): void
    {
        (new M())->ubah(static function (array $list) use ($id, $fn) {
            foreach ($list as $i => $p) {
                if ($p['id'] === $id) {
                    $list[$i] = $fn($p);

                    return $list;
                }
            }

            throw new DomainException('Tagihan tidak ditemukan.');
        });
    }

    private function milikSaya(): array
    {
        return M::pembayaranUntuk(session()->get('user'));
    }

    private function daftar()
    {
        return $this->ok(['pembayaran' => $this->milikSaya()]);
    }
}
