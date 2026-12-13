<?php

namespace App\Libraries;

class WhatsappLink
{
    /** 08xx / +628xx menjadi 628xx (format yang diminta wa.me). */
    public static function normalisasi(string $nomor): string
    {
        $angka = preg_replace('/\D/', '', $nomor);

        return str_starts_with($angka, '0') ? '62' . substr($angka, 1) : $angka;
    }

    public static function konfirmasi(array $order, array $items): string
    {
        $baris = [
            "Halo {$order['pelanggan']}, ini konfirmasi pesanan dari flowerdhistoire.ktb.",
            '',
            "Kode: {$order['kode']}",
        ];
        foreach ($items as $i) {
            $baris[] = "- {$i['nama_produk']} x{$i['qty']} = " . rupiah($i['subtotal']);
        }
        $baris[] = 'Total: ' . rupiah($order['total']);
        $baris[] = "Status: {$order['status']}";
        $baris[] = '';
        $baris[] = 'Mohon balas pesan ini untuk konfirmasi. Terima kasih!';

        return 'https://wa.me/' . self::normalisasi($order['no_wa']) . '?text=' . rawurlencode(implode("\n", $baris));
    }
}
