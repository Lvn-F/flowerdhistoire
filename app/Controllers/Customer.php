<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Customer extends BaseController
{
    public function index(): string
    {
        return view('customers/index', ['judul' => 'Pelanggan', 'pelanggan' => (new CustomerModel())->orderBy('nama')->findAll()]);
    }

    public function form(?int $id = null): string
    {
        return view('customers/form', ['judul' => $id ? 'Ubah pelanggan' : 'Tambah pelanggan', 'c' => $id ? $this->cari($id) : null]);
    }

    public function simpan(?int $id = null)
    {
        if ($id) {
            $this->cari($id);
        }
        $aturan = [
            'nama'   => 'required|max_length[100]',
            'no_wa'  => 'required|regex_match[/^(\+?62|0)8[0-9]{7,12}$/]',
            'alamat' => 'permit_empty|max_length[300]',
        ];
        if (! $this->validate($aturan, ['no_wa' => ['regex_match' => 'Nomor WA harus format 08xx atau 628xx, tanpa spasi.']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new CustomerModel();
        $data  = $this->validator->getValidated();
        $id ? $model->update($id, $data) : $model->insert($data);

        return redirect()->to('/pelanggan')->with('sukses', 'Pelanggan disimpan.');
    }

    public function hapus(int $id)
    {
        $this->cari($id);
        if ((new OrderModel())->where('customer_id', $id)->countAllResults() > 0) {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan yang punya pesanan tidak bisa dihapus.');
        }
        (new CustomerModel())->delete($id);

        return redirect()->to('/pelanggan')->with('sukses', 'Pelanggan dihapus.');
    }

    private function cari(int $id): array
    {
        return (new CustomerModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
