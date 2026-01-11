<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//Landing Page//
$routes->get('/', 'Home::index');

//Admin//
$routes->get('/login_admin', 'Home::login_admin');
$routes->post('/ceklogin_admin', 'Home::ceklogin_admin');
$routes->get('/logout_admin', 'Home::logout_admin');


$routes->get('/admin', 'Admin::index');
$routes->get('/admin/dataparcel', 'Admin::dataparcel');
$routes->get('/admin/datapesanan', 'Admin::datapesanan');
$routes->get('/admin/inputparcel', 'Admin::inputparcel');
$routes->post('/admin/simpanparcel', 'Admin::simpanparcel');
$routes->get('/admin/editparcel/(:any)', 'Admin::editparcel/$1');
$routes->post('/admin/updateparcel', 'Admin::updateparcel');
$routes->get('/admin/hapusparcel/(:any)', 'Admin::hapusparcel/$1');
$routes->post('/admin/deleteparcel', 'Admin::deleteparcel');
$routes->post('/admin/update_status/(:num)', 'Admin::update_status/$1');
$routes->get('/admin/cetak_tanda_terima/(:any)', 'Admin::cetak_tanda_terima/$1');
$routes->get('/admin/datauser', 'Admin::datauser');
$routes->get('/admin/inputuser', 'Admin::inputuser'); // Route untuk view tambah
$routes->post('/admin/simpanuser', 'Admin::simpanuser'); // Proses simpan
$routes->get('/admin/edituser_view/(:any)', 'Admin::edituser_view/$1'); // Route untuk view edit
$routes->post('/admin/edituser/(:any)', 'Admin::edituser/$1'); // Proses update
$routes->get('/admin/hapususer_view/(:any)', 'Admin::hapususer_view/$1'); // Route untuk view hapus
$routes->get('/admin/hapususer/(:any)', 'Admin::hapususer/$1'); // Proses hapus


// User//
$routes->get('/login_user', 'Home::login_user');
$routes->post('/ceklogin_user', 'Home::ceklogin_user');
$routes->get('/register_user', 'Home::register_user');
$routes->post('/cekregister_user', 'Home::cekregister_user');
$routes->get('/logout_user', 'Home::logout_user');


$routes->get('/product', 'User::product');
$routes->get('/catalog', 'User::catalog');
$routes->get('/user/cart', 'User::cart');
$routes->post('/user/add_to_cart', 'User::add_to_cart');
$routes->get('user/update_cart/(:num)/(:any)', 'User::update_cart/$1/$2');
$routes->get('user/delete_cart/(:num)', 'User::delete_cart/$1');
$routes->get('/user/checkout', 'User::checkout');
$routes->post('/user/proses_checkout', 'User::proses_checkout');
