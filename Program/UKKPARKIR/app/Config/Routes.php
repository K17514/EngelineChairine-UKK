<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::login');
$routes->get('/signin', 'Login::signin');
$routes->post('/login', 'Login::aksi_login');
$routes->get('/home', 'Home::index');
$routes->get('/tampildata', 'Home::tampildata');
$routes->get('/formdata', 'Home::formdatas');
$routes->post('/inputuser', 'User::input');
$routes->get('/edituser/(:num)', 'User::editview/$1');
$routes->post('/simpanuser', 'User::simpan');
$routes->get('/deleteuser/(:num)', 'User::hapus/$1');

$routes->post('/inputlevel', 'Level::input');
$routes->get('/editlevel/(:num)', 'Level::editview/$1');
$routes->post('/simpanlevel', 'Level::simpan');
$routes->get('/deletelevel/(:num)', 'Level::hapus/$1');

$routes->get('/hak-akses', 'HakAkses::index');
$routes->get('/hak_akses', 'HakAkses::index');
$routes->get('/hak_akses/tambah_form', 'HakAkses::tambah_form');
$routes->post('/hak_akses/aksi_tambah_form', 'HakAkses::aksi_tambah_form');
$routes->get('/hak_akses/edit_form/(:num)', 'HakAkses::edit_form/$1');
$routes->post('/hak_akses/aksi_edit_form', 'HakAkses::aksi_edit_form');
$routes->get('/hak_akses/aksi_delete_form/(:num)', 'HakAkses::aksi_delete_form/$1');
$routes->get('/hak_akses/tambah_level_permission', 'HakAkses::tambah_level_permission');
$routes->post('/hak_akses/aksi_tambah_level', 'HakAkses::aksi_tambah_level');
$routes->get('/hak_akses/edit_level_permission/(:num)', 'HakAkses::edit_level_permission/$1');
$routes->post('/hak_akses/aksi_edit_level', 'HakAkses::aksi_edit_level');
$routes->get('/hak_akses/aksi_delete_level/(:num)', 'HakAkses::aksi_delete_level/$1');
$routes->get('/hak_akses/assign_user_level', 'HakAkses::assign_user_level');
$routes->post('/hak_akses/aksi_assign_user_level', 'HakAkses::aksi_assign_user_level');
$routes->get('/hak_akses/get_permissions_by_level/(:num)', 'HakAkses::get_permissions_by_level/$1');
$routes->get('/hak_akses/get_user_level/(:num)', 'HakAkses::get_user_level/$1');
$routes->get('/hak_akses/get_form_data/(:num)', 'HakAkses::get_form_data/$1');
$routes->get('/hak_akses/get_level_data/(:num)', 'HakAkses::get_level_data/$1');
$routes->get('/hak_akses/get_all_forms', 'HakAkses::get_all_forms');

// Activity Log Routes
$routes->get('/log-activity', 'LogActivity::index');
$routes->get('/my-logs', 'LogActivity::userLogs');
$routes->get('/user-logs/(:num)', 'LogActivity::userLogs/$1');

// Laporan Routes
$routes->get('/laporan', 'Laporan::index');
$routes->get('/laporan/export-pdf', 'Laporan::exportPDF');
$routes->get('/laporan/export-excel', 'Laporan::exportExcel');

// Kendaraan Routes
$routes->get('/kendaraan', 'Kendaraan::index');
$routes->get('/kendaraan/create', 'Kendaraan::create');
$routes->post('/kendaraan/store', 'Kendaraan::store');
$routes->get('/kendaraan/edit/(:num)', 'Kendaraan::edit/$1');
$routes->post('/kendaraan/update/(:num)', 'Kendaraan::update/$1');
$routes->get('/kendaraan/delete/(:num)', 'Kendaraan::delete/$1');
$routes->get('/kendaraan/search', 'Kendaraan::search');

// Transaksi Routes
$routes->get('/transaksi', 'Transaksi::index');
$routes->get('/transaksi/masuk', 'Transaksi::masuk');
$routes->post('/transaksi/masuk', 'Transaksi::storeMasuk');
$routes->get('/transaksi/keluar', 'Transaksi::keluar');
$routes->post('/transaksi/keluar', 'Transaksi::processKeluar');
$routes->get('/transaksi/aktif', 'Transaksi::aktif');
$routes->get('/transaksi/laporan', 'Transaksi::laporan');
$routes->get('/transaksi/struk/(:num)', 'Transaksi::struk/$1');
$routes->get('/transaksi/strukMasuk/(:num)', 'Transaksi::strukMasuk/$1');
$routes->get('/transaksi/strukKeluar/(:num)', 'Transaksi::strukKeluar/$1');

// Tarif Routes
$routes->get('/tarif', 'Tarif::index');
$routes->get('/tarif/create', 'Tarif::create');
$routes->post('/tarif/store', 'Tarif::store');
$routes->get('/tarif/edit/(:num)', 'Tarif::edit/$1');
$routes->post('/tarif/update/(:num)', 'Tarif::update/$1');
$routes->get('/tarif/delete/(:num)', 'Tarif::delete/$1');
$routes->get('/tarif/get/(:alpha)', 'Tarif::getTarifByJenis/$1');

// Area Parkir Routes
$routes->get('/area-parkir', 'AreaParkir::index');
$routes->get('/area-parkir/create', 'AreaParkir::create');
$routes->post('/area-parkir/store', 'AreaParkir::store');
$routes->get('/area-parkir/edit/(:num)', 'AreaParkir::edit/$1');
$routes->post('/area-parkir/update/(:num)', 'AreaParkir::update/$1');
$routes->get('/area-parkir/delete/(:num)', 'AreaParkir::delete/$1');
$routes->get('/area-parkir/status/(:num)', 'AreaParkir::status/$1');
$routes->get('/area-parkir/reset/(:num)', 'AreaParkir::reset/$1');

// Settings Routes
$routes->get('/settings', 'Settings::index');
$routes->post('/update_setting', 'Settings::update_setting');
$routes->get('/backup_database', 'Settings::backup_database');
$routes->post('/import_database', 'Settings::import_database');
$routes->get('transaksi/export/pdf', 'Transaksi::exportPdf');

$routes->get('logout', 'Login::logout');
