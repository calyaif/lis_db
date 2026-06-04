<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('dashboard', 'DashboardController::index');
$routes->get('books', 'BookController::index');
$routes->get('list/books', 'BookController::index');
$routes->get('list/users', 'UserController::index');

$routes->get('/create/book', 'BookController::create');
$routes->post('/create/book', 'BookController::store');

$routes->get('/edit/book/(:num)', 'BookController::edit/$1');
$routes->post('/update/book/(:num)', 'BookController::update/$1');
$routes->get('/delete/book/(:num)', 'BookController::delete/$1');

$routes->get('book/trash', 'BookController::trash');
$routes->get('/restore/book/(:num)', 'BookController::restore/$1');
$routes->get('/purge/book/(:num)', 'BookController::purge/$1');
$routes->get('book/loadTable', 'BookController::loadTable');
$routes->post('book/deleteAjax', 'BookController::deleteAjax');
$routes->get('book/formCreate', 'BookController::formCreate');
$routes->post('book/saveAjax', 'BookController::saveAjax');
$routes->post('book/formEdit', 'BookController::formEdit');
$routes->post('book/updateAjax', 'BookController::updateAjax');
// --- RUTING UNTUK MASTER MEMBER ---
$routes->get('list/members', 'MemberController::index');

// Rute Ajax Member
$routes->get('member/loadTable', 'MemberController::loadTable');
$routes->get('member/formCreate', 'MemberController::formCreate');
$routes->post('member/saveAjax', 'MemberController::saveAjax');
$routes->post('member/formEdit', 'MemberController::formEdit');
$routes->post('member/updateAjax', 'MemberController::updateAjax');
$routes->post('member/deleteAjax', 'MemberController::deleteAjax');

// Rute Tong Sampah Member
$routes->get('member/trash', 'MemberController::trash');
$routes->get('member/restore/(:num)', 'MemberController::restore/$1');
$routes->get('member/purge/(:num)', 'MemberController::purge/$1');
// --- RUTING UNTUK TRANSAKSI PEMINJAMAN ---
$routes->get('list/peminjaman', 'PeminjamanController::index');

// Rute Ajax Peminjaman
$routes->get('peminjaman/loadTable', 'PeminjamanController::loadTable');
$routes->get('peminjaman/formCreate', 'PeminjamanController::formCreate');
$routes->post('peminjaman/saveAjax', 'PeminjamanController::saveAjax');
$routes->post('peminjaman/formEdit', 'PeminjamanController::formEdit');
$routes->post('peminjaman/updateAjax', 'PeminjamanController::updateAjax');
$routes->post('peminjaman/deleteAjax', 'PeminjamanController::deleteAjax');
// --- RUTING UNTUK TRANSAKSI PENGEMBALIAN (VERSI BETTER & SECURE) ---
$routes->get('list/pengembalian', 'PengembalianController::index');
$routes->get('pengembalian/loadTable', 'PengembalianController::loadTable');
$routes->get('pengembalian/formCreate', 'PengembalianController::formCreate');
$routes->post('pengembalian/saveAjax', 'PengembalianController::saveAjax');
$routes->post('pengembalian/deleteAjax', 'PengembalianController::deleteAjax');