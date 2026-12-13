<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        // Staf hanya melihat angka dari pesanan buatannya sendiri.
        $query = static function () {
            $m = new OrderModel();

            return adalah_admin() ? $m : $m->where('orders.user_id', session('user_id'));
        };

        return view('dashboard/index', [
            'alur'           => array_combine(
                $tahap = ['baru', 'diproses', 'dikirim', 'selesai'],
                array_map(static fn ($s) => $query()->where('status', $s)->countAllResults(), $tahap),
            ),
            'omzet'          => (int) ($query()->selectSum('total')->where('status', 'selesai')->first()['total'] ?? 0),
            'stokMenipis'    => (new ProductModel())->where('aktif', 1)->where('stok <=', 10)->orderBy('stok')->findAll(),
            'terbaru'        => $query()->withRelasi()->orderBy('orders.created_at', 'DESC')->findAll(5),
        ]);
    }
}
