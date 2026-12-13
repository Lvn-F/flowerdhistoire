<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;

class Export extends BaseController
{
    public function pesanan()
    {
        $baris = array_map(
            static fn ($o) => [$o['kode'], $o['created_at'], $o['pelanggan'], $o['no_wa'], $o['status'], $o['total'], $o['pembuat'], $o['catatan']],
            (new OrderModel())->withRelasi()->orderBy('orders.created_at')->findAll(),
        );

        return $this->csv('pesanan', ['Kode', 'Tanggal', 'Pelanggan', 'No WA', 'Status', 'Total', 'Dibuat oleh', 'Catatan'], $baris);
    }

    public function produk()
    {
        $baris = array_map(
            static fn ($p) => [$p['nama'], $p['deskripsi'], $p['harga'], $p['stok'], $p['aktif'] ? 'dijual' : 'disembunyikan'],
            (new ProductModel())->orderBy('nama')->findAll(),
        );

        return $this->csv('produk', ['Nama', 'Deskripsi', 'Harga', 'Stok', 'Status'], $baris);
    }

    private function csv(string $nama, array $judul, array $baris)
    {
        $f = fopen('php://temp', 'r+');
        fwrite($f, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
        foreach ([$judul, ...$baris] as $kolom) {
            // Cegah CSV/formula injection: sel berawalan = + - @ dijadikan teks.
            $aman = array_map(static fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : (string) $v, $kolom);
            fputcsv($f, $aman, ';', '"', '');
        }
        rewind($f);
        $isi = stream_get_contents($f);
        fclose($f);

        return $this->response->download($nama . '-' . date('Ymd') . '.csv', $isi)->setContentType('text/csv');
    }
}
