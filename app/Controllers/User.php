<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class User extends BaseController
{
    public function index(): string
    {
        return view('users/index', ['users' => (new UserModel())->orderBy('nama')->findAll()]);
    }

    public function simpan()
    {
        $aturan = [
            'nama'     => 'required|max_length[100]',
            'username' => 'required|alpha_dash|min_length[3]|max_length[30]|is_unique[users.username]',
            'password' => 'required|min_length[8]|max_length[72]',
            'role'     => 'required|in_list[admin,staf]',
        ];
        if (! $this->validate($aturan)) {
            return redirect()->to('/users')->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->validator->getValidated();

        (new UserModel())->insert([
            'nama'          => $data['nama'],
            'username'      => $data['username'],
            'role'          => $data['role'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'aktif'         => 1,
        ]);

        return redirect()->to('/users')->with('sukses', 'Akun dibuat.');
    }

    public function aktif(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        if ($id === (int) session('user_id')) {
            return redirect()->to('/users')->with('error', 'Akun sendiri tidak bisa dinonaktifkan.');
        }
        $model->update($id, ['aktif' => $user['aktif'] ? 0 : 1]);

        return redirect()->to('/users')->with('sukses', 'Status akun diubah.');
    }
}
