<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Auto-routing mati: hanya URL di bawah ini yang bisa diakses.
$routes->get('login', 'Auth::form');
$routes->post('login', 'Auth::login');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->post('logout', 'Auth::logout');

    $routes->group('users', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'User::index');
        $routes->post('/', 'User::simpan');
        $routes->post('(:num)/aktif', 'User::aktif/$1');
    });

    $routes->get('produk', 'Product::index');
    $routes->group('produk', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('baru', 'Product::form');
        $routes->get('(:num)/ubah', 'Product::form/$1');
        $routes->post('/', 'Product::simpan');
        $routes->post('(:num)', 'Product::simpan/$1');
        $routes->post('(:num)/hapus', 'Product::hapus/$1');
    });

    $routes->get('pelanggan', 'Customer::index');
    $routes->get('pelanggan/baru', 'Customer::form');
    $routes->get('pelanggan/(:num)/ubah', 'Customer::form/$1');
    $routes->post('pelanggan', 'Customer::simpan');
    $routes->post('pelanggan/(:num)', 'Customer::simpan/$1');
    $routes->post('pelanggan/(:num)/hapus', 'Customer::hapus/$1', ['filter' => 'role:admin']);

    $routes->get('pesanan', 'Order::index');
    $routes->get('pesanan/baru', 'Order::form');
    $routes->get('pesanan/(:num)', 'Order::detail/$1');
    $routes->get('pesanan/(:num)/ubah', 'Order::form/$1');
    $routes->post('pesanan', 'Order::simpan');
    $routes->post('pesanan/(:num)', 'Order::simpan/$1');
    $routes->post('pesanan/(:num)/status', 'Order::status/$1');
    $routes->post('pesanan/(:num)/hapus', 'Order::hapus/$1', ['filter' => 'role:admin']);

    $routes->get('riwayat', 'History::index');

    $routes->get('chat', 'Chat::riwayat');
    $routes->post('chat', 'Chat::kirim');

    $routes->group('ekspor', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('pesanan', 'Export::pesanan');
        $routes->get('produk', 'Export::produk');
    });
});
