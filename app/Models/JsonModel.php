<?php

namespace App\Models;

use App\Libraries\JsonStore;

// Induk semua model: data disimpan sebagai JSON, bukan tabel database
abstract class JsonModel
{
    protected string $nama;

    public function semua(): array
    {
        return array_values($this->ubah(static fn (array $l) => $l));
    }

    public function ubah(callable $fn): array
    {
        return (new JsonStore($this->nama))->ubah($fn);
    }

    public function hapus(string $kunci, int|string $nilai): bool
    {
        $ada = false;
        $this->ubah(static function (array $list) use ($kunci, $nilai, &$ada) {
            $sisa = array_values(array_filter($list, static fn ($r) => $r[$kunci] !== $nilai));
            $ada  = count($sisa) !== count($list);

            return $sisa;
        });

        return $ada;
    }

    protected function idBaru(): int
    {
        return (int) round(microtime(true) * 1000);
    }
}
