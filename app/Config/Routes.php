<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 🔹 Halaman Customer (tanpa login)
$routes->get('/', 'Dashboard::index');                  // customer lihat paket
$routes->get('/pesan/(:num)', 'Dashboard::pesan/$1');   // customer pesan
$routes->post('/pesanan/store', 'Customer::storePesanan'); // simpan pesanan

// 🔹 Admin Dashboard (butuh login)
$routes->get('/admin', 'Admin::index');
$routes->get('/admin/create', 'Admin::create');
$routes->post('/admin/store', 'Admin::store');
$routes->get('/admin/edit/(:num)', 'Admin::edit/$1');
$routes->post('/admin/update/(:num)', 'Admin::update/$1');
$routes->get('/admin/delete/(:num)', 'Admin::delete/$1');
$routes->get('/admin/pesanan', 'Pesanan::index');

// 🔹 Auth Admin
$routes->get('/login', 'Auth::login');
$routes->post('/login/auth', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');