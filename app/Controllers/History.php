<?php

namespace App\Controllers;

use App\Libraries\OrderHistory;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;

class History extends BaseController
{
    public function index(): string
    {
        $ambil = fn (string $k): string => is_string($v = $this->request->getGet($k)) ? $v : '';
        $tgl   = static fn (string $v): string => preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : '';

        $filter = [
            'dari'   => $tgl($ambil('dari')),
            'sampai' => $tgl($ambil('sampai')),
            'status' => array_key_exists($ambil('status'), OrderModel::TRANSISI) ? $ambil('status') : '',
            'urut'   => in_array($ambil('urut'), ['terbaru', 'terlama', 'termahal', 'termurah'], true) ? $ambil('urut') : 'terbaru',
        ];

        $model = (new OrderModel())->withRelasi();
        if (! adalah_admin()) {
            $model->where('orders.user_id', session('user_id'));
        }
        if ($filter['status']) {
            $model->where('orders.status', $filter['status']);
        }

        $data = OrderHistory::mergeSort($model->findAll(), 'created_at');
        $data = OrderHistory::rentangTanggal($data, $filter['dari'] ?: null, $filter['sampai'] ?: null);
        if (in_array($filter['urut'], ['termahal', 'termurah'], true)) {
            $data = array_map(static fn ($o) => ['total' => (int) $o['total']] + $o, $data);
            $data = OrderHistory::mergeSort($data, 'total');
        }
        if (in_array($filter['urut'], ['terbaru', 'termahal'], true)) {
            $data = array_reverse($data);
        }

        $ids  = array_column($data, 'id');
        $logs = $ids ? (new OrderStatusLogModel())->select('order_status_logs.*, users.nama')
            ->join('users', 'users.id = order_status_logs.user_id')
            ->whereIn('order_id', $ids)->orderBy('order_status_logs.id')->findAll() : [];

        return view('history/index', [
            'judul'   => 'Riwayat',
            'filter'  => $filter,
            'pesanan' => $data,
            'logs'    => OrderHistory::kelompokkan($logs),
        ]);
    }
}
