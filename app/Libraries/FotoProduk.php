<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use DomainException;

/** Simpan foto produk dengan aman. */
class FotoProduk
{
    private const DIR = FCPATH . 'uploads/produk/';

    public static function simpan(UploadedFile $file): string
    {
        // Jenis file ditentukan dari ISI file, bukan dari nama/ekstensinya.
        $info = $file->isValid() ? @getimagesize($file->getTempName()) : false;
        $ext  = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;

        if (! $ext || $file->getSize() > 2 * 1024 * 1024 || $info[0] > 4000 || $info[1] > 4000) {
            throw new DomainException('Foto harus JPG/PNG/WEBP, maksimal 2 MB dan 4000×4000 piksel.');
        }

        // Gambar ditulis ulang: data/skrip yang diselipkan di file asli ikut terbuang.
        $gambar = imagecreatefromstring((string) file_get_contents($file->getTempName()));
        if ($gambar === false) {
            throw new DomainException('File gambar rusak.');
        }
        imagesavealpha($gambar, true);

        $nama = bin2hex(random_bytes(16)) . '.' . $ext; // nama acak, nama asli tidak dipakai
        $ok   = match ($ext) {
            'jpg'  => imagejpeg($gambar, self::DIR . $nama, 85),
            'png'  => imagepng($gambar, self::DIR . $nama),
            'webp' => imagewebp($gambar, self::DIR . $nama, 85),
        };
        if (! $ok) {
            throw new DomainException('Foto gagal disimpan.');
        }

        return $nama;
    }

    public static function hapus(?string $nama): void
    {
        if ($nama && is_file(self::DIR . basename($nama))) {
            unlink(self::DIR . basename($nama));
        }
    }
}
