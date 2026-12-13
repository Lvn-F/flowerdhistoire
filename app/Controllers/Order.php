<?php

namespace App\Controllers;

use App\Libraries\WhatsappLink;
use App\Models\CustomerModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class Order extends BaseController
{
    public function index(): string
    {
        $model = (new OrderModel())->withRelasi();
        if (! adalah_admin()) {
            $model->where('orders.user_id', session('user_id'));
        }

        return view('orders/index', ['judul' => 'Pesanan', 'pesanan' => $model->orderBy('orders.created_at', 'DESC')->findAll()]);
    }

    public function detail(int $id): string
    {
        $order = $this->cari($id);

        $items = (new OrderItemModel())->where('order_id', $id)->findAll();

        return view('orders/detail', [
            'judul' => 'Pesanan ' . $order['kode'],
            'o'     => $order,
            'items' => $items,
            'linkWa' => WhatsappLink::konfirmasi($order, $items),
            'logs'  => (new OrderStatusLogModel())->select('order_status_logs.*, users.nama')
                ->join('users', 'users.id = order_status_logs.user_id')
                ->where('order_id', $id)->orderBy('order_status_logs.id')->findAll(),
        ]);
    }

    public function form(?int $id = null)
    {
        $order = $id ? $this->cari($id) : null;
        if ($order && $order['status'] !== 'baru') {
            return redirect()->to('/pesanan/' . $id)->with('error', 'Hanya pesanan berstatus "baru" yang bisa diubah.');
        }
        $items  = $id ? (new OrderItemModel())->where('order_id', $id)->findAll() : [];
        $produk = (new ProductModel())->withDeleted()->groupStart()
            ->where('aktif', 1)->where('deleted_at', null)->groupEnd();
        if ($items) {
            $produk->orWhereIn('id', array_column($items, 'product_id'));
        }

        return view('orders/form', [
            'judul'     => $id ? 'Ubah pesanan' : 'Buat pesanan',
            'o'         => $order,
            'items'     => $items,
            'produk'    => $produk->orderBy('nama')->findAll(),
            'pelanggan' => (new CustomerModel())->orderBy('nama')->findAll(),
        ]);
    }

    public function simpan(?int $id = null)
    {
        if ($id) {
            $this->cari($id);
        }
        if (! $this->validate(['customer_id' => 'required|is_natural_no_zero|is_not_unique[customers.id]', 'catatan' => 'permit_empty|max_length[300]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->validator->getValidated();

        try {
            $items = $this->bacaItem();
            $model = new OrderModel();
            if ($id) {
                $model->ubah($id, (int) $data['customer_id'], $items, $data['catatan'] ?? null);
            } else {
                $id = $model->buat((int) $data['customer_id'], (int) session('user_id'), $items, $data['catatan'] ?? null);
            }
        } catch (DomainException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to('/pesanan/' . $id)->with('sukses', 'Pesanan disimpan.');
    }

    public function status(int $id)
    {
        $this->cari($id);
        try {
            (new OrderModel())->ubahStatus($id, (string) $this->request->getPost('status'), (int) session('user_id'));
        } catch (DomainException $e) {
            return redirect()->to('/pesanan/' . $id)->with('error', $e->getMessage());
        }

        return redirect()->to('/pesanan/' . $id)->with('sukses', 'Status diperbarui.');
    }

    public function hapus(int $id)
    {
        $this->cari($id);
        (new OrderModel())->hapus($id);

        return redirect()->to('/pesanan')->with('sukses', 'Pesanan dihapus.');
    }

    /**
     * Ambil pesanan sambil memeriksa kepemilikan (anti manipulasi ID di URL).
     * Staf yang menebak ID orang lain mendapat 404, sama seperti ID yang tidak ada.
     */
    private function cari(int $id): array
    {
        $model = (new OrderModel())->withRelasi()->where('orders.id', $id);
        if (! adalah_admin()) {
            $model->where('orders.user_id', session('user_id'));
        }

        return $model->first() ?? throw PageNotFoundException::forPageNotFound();
    }

    /** @return array<int,int> [product_id => qty] */
    private function bacaItem(): array
    {
        $ids  = $this->request->getPost('product_id');
        $qtys = $this->request->getPost('qty');
        if (! is_array($ids) || ! is_array($qtys) || count($ids) > 50) {
            throw new DomainException('Pesanan minimal berisi satu produk.');
        }

        $items = [];
        foreach ($ids as $i => $productId) {
            if ($productId === '') {
                continue;
            }
            $qty = $qtys[$i] ?? null;
            if (! is_string($productId) || ! ctype_digit($productId) || ! is_string($qty) || ! ctype_digit($qty) || $qty < 1 || $qty > 999) {
                throw new DomainException('Jumlah item harus angka 1 sampai 999.');
            }
            $items[(int) $productId] = ($items[(int) $productId] ?? 0) + (int) $qty; // gabungkan produk kembar
        }

        return $items;
    }
}
