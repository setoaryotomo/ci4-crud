<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::doRegister');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::doLogin');
$routes->get('logout', 'Auth::logout');

// Group Admin (butuh login + role admin)
$routes->group('admin', ['filter' => 'adminFilter'], function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('barang', 'Admin\Barang::index');
    $routes->get('barang/tambah', 'Admin\Barang::create');
    $routes->post('barang/simpan', 'Admin\Barang::store');
    $routes->get('barang/edit/(:num)', 'Admin\Barang::edit/$1');
    $routes->post('barang/update/(:num)', 'Admin\Barang::update/$1');
    $routes->get('barang/hapus/(:num)', 'Admin\Barang::delete/$1');
});

// Group User (butuh login)
$routes->group('user', ['filter' => 'authFilter'], function ($routes) {
    $routes->get('dashboard', 'User\Dashboard::index');
});
