<?php

namespace App\Libraries;

// Pengganti database: satu file JSON per jenis data di writable/data/
class JsonStore
{
    private string $file;

    public function __construct(string $nama)
    {
        $dir = WRITEPATH . 'data';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $this->file = $dir . DIRECTORY_SEPARATOR . $nama . '.json';
    }

    // Baca, ubah, tulis dalam satu kunci. $ubah menerima data lama, mengembalikan data baru.
    public function ubah(callable $ubah): array
    {
        $fp = fopen($this->file, 'c+');
        try {
            flock($fp, LOCK_EX);
            $data = json_decode((string) stream_get_contents($fp), true) ?: [];
            $baru = $ubah($data);
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($baru, JSON_PRETTY_PRINT));
            fflush($fp);

            return $baru;
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}
