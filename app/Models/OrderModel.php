<?php

namespace App\Models;

use CodeIgniter\Model;
use DomainException;
use Throwable;

/**
 * Semua perubahan pesanan lewat model ini, di dalam transaksi database,
 * supaya total, stok, dan log status selalu konsisten.
 */
class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'customer_id', 'user_id', 'status', 'total', 'catatan', 'created_at'];
    protected $useTimestamps = true;

    /** Alur status yang diizinkan. */
    public const TRANSISI = [
        'baru'     => ['diproses', 'batal'],
        'diproses' => ['dikirim', 'batal'],
        'dikirim'  => ['selesai', 'batal'],
        'selesai'  => [],
        'batal'    => [],
    ];

    /** Query pesanan beserta nama pelanggan dan pembuatnya. */
    public function withRelasi(): self
    {
        return $this->select('orders.*, customers.nama AS pelanggan, customers.no_wa, customers.alamat, users.nama AS pembuat')
            ->join('customers', 'customers.id = orders.customer_id')
            ->join('users', 'users.id = orders.user_id');
    }

    /**
     * @param array<int,int> $items [product_id => qty]
     */
    public function buat(int $customerId, int $userId, array $items, ?string $catatan, ?string $waktu = null): int
    {
        return $this->transaksi(function () use ($customerId, $userId, $items, $catatan, $waktu) {
            $waktu ??= date('Y-m-d H:i:s');
            $data = [
                'kode'        => 'FDK-' . date('ymd', strtotime($waktu)) . '-' . strtoupper(bin2hex(random_bytes(3))),
                'customer_id' => $customerId,
                'user_id'     => $userId,
                'status'      => 'baru',
                'catatan'     => $catatan,
                'created_at'  => $waktu,
            ];
            $orderId = (int) $this->insert($data, true);
            $total   = $this->simpanItem($orderId, $items);
            $this->update($orderId, ['total' => $total]);
            $this->catat($orderId, null, 'baru', $userId, $waktu);

            return $orderId;
        });
    }

    /** Ubah isi pesanan. Hanya untuk pesanan berstatus "baru". */
    public function ubah(int $orderId, int $customerId, array $items, ?string $catatan): void
    {
        $this->transaksi(function () use ($orderId, $customerId, $items, $catatan) {
            // Kunci baris pesanan agar tidak diubah bersamaan.
            $order = $this->db->query('SELECT status FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            if (($order['status'] ?? null) !== 'baru') {
                throw new DomainException('Hanya pesanan berstatus "baru" yang bisa diubah.');
            }

            $itemModel = new OrderItemModel();
            $hargaLama = array_column($itemModel->where('order_id', $orderId)->findAll(), null, 'product_id');
            $this->kembalikanStok($orderId);
            $itemModel->where('order_id', $orderId)->delete();

            $total = $this->simpanItem($orderId, $items, $hargaLama);
            $this->update($orderId, ['customer_id' => $customerId, 'catatan' => $catatan, 'total' => $total]);
        });
    }

    public function ubahStatus(int $orderId, string $statusBaru, int $userId): void
    {
        $this->transaksi(function () use ($orderId, $statusBaru, $userId) {
            $order = $this->db->query('SELECT status FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            $lama  = $order['status'] ?? '';
            if (! in_array($statusBaru, self::TRANSISI[$lama] ?? [], true)) {
                throw new DomainException('Perubahan status tidak diizinkan.');
            }
            if ($statusBaru === 'batal') {
                $this->kembalikanStok($orderId);
            }
            $this->update($orderId, ['status' => $statusBaru]);
            $this->catat($orderId, $lama, $statusBaru, $userId);
        });
    }

    public function hapus(int $orderId): void
    {
        $this->transaksi(function () use ($orderId) {
            $order = $this->db->query('SELECT status FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
            // Stok hanya dikembalikan jika barang belum keluar.
            if (in_array($order['status'] ?? '', ['baru', 'diproses'], true)) {
                $this->kembalikanStok($orderId);
            }
            $this->delete($orderId); // item & log ikut terhapus (ON DELETE CASCADE)
        });
    }

    /** Harga SELALU diambil dari database, bukan dari form. */
    private function simpanItem(int $orderId, array $items, array $hargaLama = []): int
    {
        if ($items === []) {
            throw new DomainException('Pesanan minimal berisi satu produk.');
        }

        $total = 0;
        foreach ($items as $productId => $qty) {
            $produk = $this->db->query('SELECT * FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();
            $lama   = $hargaLama[$productId] ?? null;
            $dijual = $produk && $produk['deleted_at'] === null && (int) $produk['aktif'] === 1;

            if (! $produk || (! $dijual && ! $lama)) {
                throw new DomainException('Produk tidak tersedia.');
            }
            if ((int) $produk['stok'] < $qty) {
                throw new DomainException("Stok {$produk['nama']} tidak cukup (sisa {$produk['stok']}).");
            }

            // Produk yang sudah ada di pesanan tetap memakai harga saat pertama dipesan.
            $harga    = (int) ($lama['harga_satuan'] ?? $produk['harga']);
            $subtotal = $harga * $qty;
            $total += $subtotal;

            (new OrderItemModel())->insert([
                'order_id'     => $orderId,
                'product_id'   => $productId,
                'nama_produk'  => $lama['nama_produk'] ?? $produk['nama'],
                'harga_satuan' => $harga,
                'qty'          => $qty,
                'subtotal'     => $subtotal,
            ]);
            $this->db->query('UPDATE products SET stok = stok - ? WHERE id = ?', [$qty, $productId]);
        }

        return $total;
    }

    private function kembalikanStok(int $orderId): void
    {
        $this->db->query(
            'UPDATE products p JOIN order_items i ON i.product_id = p.id SET p.stok = p.stok + i.qty WHERE i.order_id = ?',
            [$orderId],
        );
    }

    private function catat(int $orderId, ?string $lama, string $baru, int $userId, ?string $waktu = null): void
    {
        (new OrderStatusLogModel())->insert([
            'order_id'    => $orderId,
            'status_lama' => $lama,
            'status_baru' => $baru,
            'user_id'     => $userId,
            'created_at'  => $waktu ?? date('Y-m-d H:i:s'),
        ]);
    }

    private function transaksi(callable $kerja): mixed
    {
        $this->db->transBegin();
        try {
            $hasil = $kerja();
            if ($this->db->transStatus() === false) {
                throw new DomainException('Gagal menyimpan pesanan.');
            }
            $this->db->transCommit();

            return $hasil;
        } catch (Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }
}
