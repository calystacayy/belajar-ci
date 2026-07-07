<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ======= Authentication Routes =======
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');
// End Authentication Routes

$routes->get('/', 'Home::index', ['filter' => 'auth']);

// Tables
$routes->get('/tables/data', 'Home::tableData', ['filter' => 'auth']);
$routes->get('/tables/general', 'Home::tableGeneral', ['filter' => 'auth']);

// Components
$routes->get('/components/alerts', 'Home::alerts', ['filter' => 'auth']);
$routes->get('/components/accordion', 'Home::accordion', ['filter' => 'auth']);

// Forms
$routes->get('/forms/elements', 'Home::formElements', ['filter' => 'auth']);
$routes->get('/forms/layouts', 'Home::formLayouts', ['filter' => 'auth']);

// Pages
$routes->get('/profile', 'Home::profile', ['filter' => 'auth']);
$routes->get('/faq', 'Home::faq', ['filter' => 'auth']);
$routes->get('/contact', 'Home::contact', ['filter' => 'auth']);
$routes->get('/register', 'Home::register', ['filter' => 'auth']);
$routes->get('/error-404', 'Home::error404', ['filter' => 'auth']);
$routes->get('/blank', 'Home::blank', ['filter' => 'auth']);

// ======= Modul Produk (Menggunakan Grouping Sesuai Tutorial Baru) =======
$routes->group('produk', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'ProdukController::index');
    $routes->post('', 'ProdukController::create');
    $routes->post('edit/(:any)', 'ProdukController::edit/$1');
    $routes->get('delete/(:any)', 'ProdukController::delete/$1');
    $routes->get('download', 'ProdukController::download');
});

$routes->group('keranjang', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'TransaksiController::index');
    $routes->post('', 'TransaksiController::cart_add');
    $routes->post('edit', 'TransaksiController::cart_edit');
    $routes->get('delete/(:any)', 'TransaksiController::cart_delete/$1');
    $routes->get('clear', 'TransaksiController::cart_clear');
});

$routes->get('/keranjang', 'TransaksiController::index', ['filter' => 'auth']);

// ======= Modul Checkout (UAS PWL 4406) =======
$routes->group('checkout', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'TransaksiController::checkout');
    $routes->post('', 'TransaksiController::process_checkout');
    $routes->post('hitung-kupon', 'TransaksiController::hitung_kupon');
    $routes->get('success', 'TransaksiController::checkout_success');
});