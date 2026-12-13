<?php

namespace App\Controllers;

use App\Libraries\FotoProduk;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class Product extends BaseController
{
    public function index(): string
    {
        return view('products/index', ['judul' => 'Produk', 'produk' => (new ProductModel())->orderBy('nama')->findAll()]);
    }

    public function form(?int $id = null): string
    {
        return view('products/form', ['judul' => $id ? 'Ubah produk' : 'Tambah produk', 'p' => $id ? $this->cari($id) : null]);
    }

    public function simpan(?int $id = null)
    {
        $lama   = $id ? $this->cari($id) : null;
        $aturan = [
            'nama'      => 'required|max_length[100]',
            'deskripsi' => 'permit_empty|max_length[500]',
            'harga'     => 'required|is_natural_no_zero|less_than_equal_to[100000000]',
            'stok'      => 'required|is_natural|less_than_equal_to[100000]',
        ];
        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->validator->getValidated() + ['aktif' => $this->request->getPost('aktif') ? 1 : 0];
        $file = $this->request->getFile('foto');

        try {
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                $data['foto'] = FotoProduk::simpan($file);
            }
        } catch (DomainException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $model = new ProductModel();
        $id ? $model->update($id, $data) : $model->insert($data);
        if (isset($data['foto'])) {
            FotoProduk::hapus($lama['foto'] ?? null);
        }

        return redirect()->to('/produk')->with('sukses', 'Produk disimpan.');
    }

    public function hapus(int $id)
    {
        $this->cari($id);
        (new ProductModel())->delete($id); // soft delete: pesanan lama tetap utuh

        return redirect()->to('/produk')->with('sukses', 'Produk dihapus.');
    }

    private function cari(int $id): array
    {
        return (new ProductModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
