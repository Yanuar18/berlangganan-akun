<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/logoutPelanggan', 'auth\LoginController::logoutPelanggan');
$routes->get('/logoutAdmin', 'auth\LoginController::logoutAdmin');

// Guest
$routes->group('', ['filter' => 'guest'], function($routes) {

$routes->get('/', 'LandingController::index');

$routes->get('/login', 'auth\LoginController::login');
$routes->post('/login/autentikasi', 'auth\LoginController::autentikasi');

$routes->get('/register', 'auth\RegisterController::register');
$routes->post('/register/proses', 'auth\RegisterController::proses');

});

// User
$routes->group('', ['filter' => 'auth'], function($routes) {

$routes->get('/index', 'user\IndexController::index');
$routes->post('/ulasan/store', 'user\IndexController::storeUlasan');

$routes->get('/order', 'user\IndexController::order');
$routes->post('simpanTransaksi', 'User\IndexController::simpanTransaksi');

});

// Admin
$routes->group('', ['filter' => 'admin'], function($routes) {

$routes->get('/beranda', 'admin\BerandaController::beranda');

$routes->get('/data_user', 'admin\UserController::index');
$routes->post('data_user/store', 'admin\UserController::store');
$routes->post('data_user/update/(:num)', 'admin\UserController::update/$1');
$routes->post('data_user/delete/(:num)', 'admin\UserController::delete/$1');

$routes->get('kategori', 'admin\KategoriAkunController::index');
$routes->post('kategori/store', 'admin\KategoriAkunController::store');
$routes->post('kategori/update/(:num)', 'admin\KategoriAkunController::update/$1');
$routes->post('kategori/delete/(:num)', 'admin\KategoriAkunController::delete/$1');

$routes->get('akun', 'admin\AkunController::index');
$routes->post('akun/store', 'admin\AkunController::store');
$routes->post('akun/update/(:num)', 'admin\AkunController::update/$1');
$routes->post('akun/delete/(:num)', 'admin\AkunController::delete/$1');

$routes->get('detail', 'admin\DetailAkunController::index');
$routes->post('detail-akun/store', 'admin\DetailAkunController::store');
$routes->post('detail-akun/update/(:num)', 'admin\DetailAkunController::update/$1');
$routes->post('detail-akun/delete/(:num)', 'admin\DetailAkunController::delete/$1');

$routes->get('/ulasan', 'admin\UlasanController::index');
$routes->post('/ulasan/delete/(:num)', 'admin\UlasanController::delete/$1');

$routes->get('/transaksi', 'admin\TransaksiController::index');
$routes->post('transaksi/updateAkun/(:num)', 'Admin\TransaksiController::updateAkun/$1');
$routes->post('transaksi/updateStatus/(:num)', 'Admin\TransaksiController::updateStatus/$1');

});