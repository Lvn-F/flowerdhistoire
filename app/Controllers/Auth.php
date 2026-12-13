<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    private const MAKS_GAGAL = 5;
    private const DETIK_KUNCI = 60; // 15 menit

    public function form()
    {
        if (session('user_id')) {
            return redirect()->to('/');
        }

        return view('auth/login', ['sisa' => $this->sisaKunci()]);
    }

    public function login()
    {
        // Dicek paling awal: selama terkunci, password benar pun tidak diproses.
        if ($this->sisaKunci() > 0) {
            return redirect()->to('/login');
        }

        // Batas kecepatan request login per IP.
        if (! service('throttler')->check('login_ip_' . md5($this->request->getIPAddress()), 20, MINUTE)) {
            return redirect()->to('/login')->with('error', 'Terlalu banyak percobaan. Tunggu sebentar.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('username', $username)->first();
        // Tetap jalankan password_verify walau user tidak ada, agar waktu responsnya mirip.
        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringforsalt$0000000000000000000000000000000';
        $cocok = password_verify($password, $hash);

        if (! $user || ! $cocok || ! $user['aktif']) {
            $this->catatGagal();

            // Pesan sengaja umum: tidak membocorkan username mana yang terdaftar.
            return redirect()->to('/login')->with('error', 'Username atau password salah.');
        }

        // Hitungan gagal sengaja tidak dihapus saat berhasil, supaya pemilik satu akun
        // tidak bisa mereset hitungan lalu lanjut menebak password akun lain.
        session()->regenerate(true); // cegah session fixation
        session()->set(['user_id' => (int) $user['id'], 'nama' => $user['nama'], 'role' => $user['role']]);

        return redirect()->to('/');
    }

    /** Kunci per IP: berlaku untuk semua username dari perangkat/jaringan yang sama. */
    private function kunciCache(): string
    {
        return 'gagal_' . md5($this->request->getIPAddress());
    }

    /** Sisa detik penguncian, 0 jika tidak terkunci. */
    private function sisaKunci(): int
    {
        return max(0, (cache($this->kunciCache())['sampai'] ?? 0) - time());
    }

    private function catatGagal(): void
    {
        $catatan = cache($this->kunciCache()) ?? ['jumlah' => 0, 'sampai' => 0];
        if (++$catatan['jumlah'] >= self::MAKS_GAGAL) {
            $catatan = ['jumlah' => 0, 'sampai' => time() + self::DETIK_KUNCI];
        }
        cache()->save($this->kunciCache(), $catatan, self::DETIK_KUNCI);
        log_message('notice', 'Login gagal dari {ip}', ['ip' => $this->request->getIPAddress()]);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
