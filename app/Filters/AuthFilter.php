<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $id   = session('user_id');
        $user = $id ? (new UserModel())->find($id) : null;

        // Dicek ke database tiap request: akun yang dinonaktifkan langsung keluar.
        if (! $user || ! $user['aktif']) {
            session()->remove(['user_id', 'nama', 'role']);

            return $request->isAJAX()
                ? service('response')->setStatusCode(401)->setJSON(['error' => 'Silakan login.'])
                : redirect()->to('/login');
        }
        session()->set('role', $user['role']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Halaman privat tidak disimpan browser, jadi tombol Back setelah logout tidak menampilkannya.
        return $response->setHeader('Cache-Control', 'no-store, max-age=0');
    }
}
