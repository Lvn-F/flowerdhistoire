<?php

namespace App\Libraries;

/**
 * Algoritma riwayat pesanan:
 *  1. Hash map (array asosiatif) untuk mengelompokkan log status per pesanan: O(m).
 *  2. Merge sort, stabil, O(n log n).
 *  3. Binary search untuk memotong rentang tanggal pada data terurut: O(log n).
 */
class OrderHistory
{
    /** Kelompokkan log: [order_id => [log, log, ...]] */
    public static function kelompokkan(array $logs): array
    {
        $peta = [];
        foreach ($logs as $log) {
            $peta[$log['order_id']][] = $log;
        }

        return $peta;
    }

    public static function mergeSort(array $data, string $kunci): array
    {
        if (count($data) <= 1) {
            return $data;
        }
        $tengah = intdiv(count($data), 2);
        $kiri   = self::mergeSort(array_slice($data, 0, $tengah), $kunci);
        $kanan  = self::mergeSort(array_slice($data, $tengah), $kunci);

        $hasil = [];
        $i = $j = 0;
        while ($i < count($kiri) && $j < count($kanan)) {
            // "<=" membuat urutan data yang nilainya sama tetap terjaga (stabil).
            $hasil[] = $kiri[$i][$kunci] <= $kanan[$j][$kunci] ? $kiri[$i++] : $kanan[$j++];
        }

        return array_merge($hasil, array_slice($kiri, $i), array_slice($kanan, $j));
    }

    /** Indeks pertama yang nilainya >= $batas, pada data yang sudah urut naik. */
    public static function batasBawah(array $data, string $kunci, string $batas): int
    {
        $lo = 0;
        $hi = count($data);
        while ($lo < $hi) {
            $mid = intdiv($lo + $hi, 2);
            if ($data[$mid][$kunci] < $batas) {
                $lo = $mid + 1;
            } else {
                $hi = $mid;
            }
        }

        return $lo;
    }

    /** $data harus urut naik menurut created_at. Tanggal berformat Y-m-d, inklusif. */
    public static function rentangTanggal(array $data, ?string $dari, ?string $sampai): array
    {
        $awal  = $dari ? self::batasBawah($data, 'created_at', $dari . ' 00:00:00') : 0;
        $akhir = $sampai ? self::batasBawah($data, 'created_at', date('Y-m-d', strtotime($sampai . ' +1 day')) . ' 00:00:00') : count($data);

        return array_slice($data, $awal, max(0, $akhir - $awal));
    }
}
