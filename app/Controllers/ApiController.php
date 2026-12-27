<?php

namespace App\Controllers;

// Induk controller JSON
abstract class ApiController extends BaseController
{
    protected function body(): ?array
    {
        if (stripos($this->request->getHeaderLine('Content-Type'), 'application/json') !== 0) {
            return null;
        }

        return json_decode((string) $this->request->getBody(), true) ?: null;
    }

    protected function ok(array $data = [])
    {
        return $this->response->setJSON(['ok' => true] + $data);
    }

    protected function gagal(string $pesan, int $kode = 422)
    {
        return $this->response->setStatusCode($kode)->setJSON(['ok' => false, 'pesan' => $pesan]);
    }

    protected function role(): string
    {
        return session()->get('user')['role'] ?? '';
    }

    // nomor WA: hanya angka, awalan 0 jadi 62. null kalau tidak valid
    protected function nomor(string $in): ?string
    {
        $n = preg_replace('/^0/', '62', preg_replace('/\D+/', '', $in));

        return $n === '' || preg_match('/^\d{9,15}$/', $n) ? $n : null;
    }

    protected function paketAda(string $nama): bool
    {
        $paket = (new \App\Libraries\JsonStore('paket'))->ubah(static fn (array $l) => $l);

        return in_array($nama, array_column($paket, 'nama'), true);
    }
}
