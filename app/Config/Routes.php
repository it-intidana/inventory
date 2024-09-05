<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Login::index');
$routes->post('auth', 'Login::auth');
$routes->add('logout', 'Login::logout');

// main
$routes->get('dashboard', 'Main\Dashboard::index', ['filter' => 'auth']);
$routes->get('cekpinjam', 'Login::checkNewPinjam', ['filter' => 'auth']);

// master
$routes->get('user', 'Master\User::index', ['filter' => 'auth']);
$routes->group('user', ['filter' => 'auth'], function ($routes) {
	$routes->get('register', 'Master\User::register', );
	$routes->get('permission', 'Master\User::permission');
	$routes->post('register/save', 'Master\User::save');
	$routes->get('akses/(:segment)', 'Master\User::akses/$1');
	$routes->get('edit/(:segment)', 'Master\User::edit/$1');
	$routes->get('profile/(:segment)', 'Master\User::profile/$1');
	$routes->post('update/(:segment)', 'Master\User::update/$1');
	$routes->post('updateProfile/(:num)', 'Master\User::updateProfile/$1');				
	$routes->post('updateAkses/(:segment)', 'Master\User::updateAkses/$1');
	$routes->get('deleteAkses/(:segment)', 'Master\User::deleteAkses/$1');
	$routes->post('deleteAkses/(:segment)', 'Master\User::deleteAkses/$1');
});

$routes->get('menu', 'Master\Menu::index');
$routes->get('add', 'Master\Menu::add');
$routes->get('update/(:segment)', 'Master\Menu::update/$1');
$routes->post('addMenu', 'Master\Menu::addMenu');
$routes->post('updateMenu/(:segment)', 'Master\Menu::updateMenu/$1');
$routes->get('allMenu', 'Master\Menu::getAllMenu');
$routes->get('delete/(:segment)', 'Master\Menu::deleteMenu/$1');
$routes->post('delete/(:segment)', 'Master\Menu::deleteMenu/$1');
$routes->get('addDepartment', 'Master\Menu::addDepartmentMenu');
$routes->post('addDepartLevel', 'Master\Menu::addDepartLevel');
$routes->get('deleteDepart/(:segment)', 'Master\Menu::deleteDepartLevel/$1');
$routes->post('deleteDepart/(:segment)', 'Master\Menu::deleteDepartLevel/$1');

$routes->post('addSubMenu/(:segment)', 'Master\SubMenu::addSubMenu/$1');
$routes->post('updateSubMenu/(:segment)', 'Master\SubMenu::updateSubMenu/$1');
$routes->get('submenu/(:segment)', 'Master\SubMenu::index/$1');
$routes->get('updateSub/(:segment)', 'Master\SubMenu::updateSub/$1');
$routes->get('allSubMenu', 'Master\SubMenu::getAllSubMenu');
$routes->get('getSubMenu/(:segment)', 'Master\SubMenu::getSubMenu/$1');
$routes->get('deleteSubMenu/(:segment)', 'Master\SubMenu::deleteSubMenu/$1');
$routes->post('deleteSubMenu/(:segment)', 'Master\SubMenu::deleteSubMenu/$1');
$routes->get('getDepartMenu/(:segment)/(:segment)', 'Master\User::getDepartmentLevel/$1/$2');
$routes->get('getSub/(:segment)', 'Master\User::getSub/$1');;

// Incoming


// Outgoing
// Peminjaman Barang
$routes->group('pinjam', ['filter' => 'auth'], function ($routes) {
	$routes->get('listBarang', 'Outgoing\Pinjam::listBarang');
	$routes->get('form', 'Outgoing\Pinjam::request');
	$routes->post('form/save', 'Outgoing\Pinjam::formRequest');
	$routes->get('list', 'Outgoing\Pinjam::listPeminjaman');
	$routes->get('edit/(:segment)', 'Outgoing\Pinjam::edit/$1');		
	$routes->post('update/(:segment)', 'Outgoing\Pinjam::update/$1');	
	$routes->get('setuju', 'Outgoing\Pinjam::listApproval');
	$routes->get('setuju/kadiv/form/(:segment)', 'Outgoing\Pinjam::approvalKadiv/$1');
	$routes->post('setuju/kadiv/save/(:segment)', 'Outgoing\Pinjam::setujuiKadiv/$1');
	$routes->get('setuju/ga', 'Outgoing\Pinjam::listApprovalGA');
	$routes->get('setuju/ga/form/(:segment)', 'Outgoing\Pinjam::approvalGA/$1');
	$routes->post('setuju/ga/save/(:segment)', 'Outgoing\Pinjam::setujuiGA/$1');	
	$routes->get('terima/form/(:segment)', 'Outgoing\Pinjam::formTerima/$1');
	$routes->post('terima/form/save/(:segment)', 'Outgoing\Pinjam::terimaBarang/$1');
	$routes->get('laporan', 'Outgoing\Pinjam::laporanPeminjaman');
	$routes->get('detailLaporan/(:segment)', 'Outgoing\Pinjam::detailLaporan/$1');	
	$routes->post('laporan', 'Outgoing\Pinjam::riwayatFind');			
});

// Barang Mutasi
$routes->group('mutasi', ['filter' => 'auth'], function ($routes) {
	$routes->get('form', 'Outgoing\Mutasi::form');
	$routes->post('form/save', 'Outgoing\Mutasi::formRequest');
	$routes->get('list', 'Outgoing\Mutasi::listPeminjaman');
	$routes->get('detail/(:segment)', 'Outgoing\Mutasi::detail/$1');	
	$routes->post('form/update/(:segment)', 'Outgoing\Mutasi::updateRequest/$1');
	$routes->get('setuju', 'Outgoing\Mutasi::listApproval');
	$routes->get('setuju/kadiv/form/(:segment)', 'Outgoing\Mutasi::approvalKadiv/$1');
	$routes->post('setuju/kadiv/save/(:segment)', 'Outgoing\Mutasi::approvalKadivSave/$1');
	$routes->get('setuju-cabang', 'Outgoing\Mutasi::listApprovalCabang');
	$routes->get('setuju/cabang/form/(:segment)', 'Outgoing\Mutasi::approvalCabang/$1');
	$routes->post('setuju/cabang/save/(:segment)', 'Outgoing\Mutasi::approvalCabangSave/$1');
	$routes->get('list-mutasi', 'Outgoing\Mutasi::listMutasi');
	$routes->get('mutasi/form/(:segment)', 'Outgoing\Mutasi::formMutasi/$1');
	$routes->post('mutasi/form/save/(:segment)', 'Outgoing\Mutasi::mutasiSave/$1');
	$routes->get('laporan', 'Outgoing\Mutasi::laporanMutasi');
	$routes->get('detailLaporan/(:segment)', 'Outgoing\Mutasi::detailLaporan/$1');	
	$routes->post('laporan', 'Outgoing\Mutasi::riwayatFind');	
});

// Barang Musnah
$routes->group('musnah', ['filter' => 'auth'], function ($routes) {
	$routes->get('form', 'Outgoing\Musnah::form');
	$routes->post('form/save', 'Outgoing\Musnah::formRequest');
	$routes->get('list', 'Outgoing\Musnah::listPeminjaman');
	$routes->get('detail/(:segment)', 'Outgoing\Musnah::detail/$1');	
	$routes->post('form/update/(:segment)', 'Outgoing\Musnah::updateRequest/$1');	
	$routes->get('check/detail/(:segment)', 'Outgoing\Musnah::checkDetail/$1');	
	$routes->post('check/save/(:segment)', 'Outgoing\Musnah::checkSave/$1');	
	$routes->get('list-musnah', 'Outgoing\Musnah::listMusnah');
	$routes->get('detail/musnah/(:segment)', 'Outgoing\Musnah::musnahDetail/$1');	
	$routes->post('musnah/save/(:segment)', 'Outgoing\Musnah::musnahSave/$1');	
	$routes->get('setuju', 'Outgoing\Musnah::listApproval');
	$routes->get('setuju/form/(:segment)', 'Outgoing\Musnah::approval/$1');
	$routes->post('setuju/save/(:segment)', 'Outgoing\Musnah::approvalSave/$1');
	$routes->get('laporan', 'Outgoing\Musnah::laporanMusnah');
	$routes->get('detailLaporan/(:segment)', 'Outgoing\Musnah::detailLaporan/$1');	
	$routes->post('laporan', 'Outgoing\Musnah::riwayatFind');	
});

// Missing
$routes->group('hilang', ['filter' => 'auth'], function ($routes) {
	$routes->get('form', 'Missing\Hilang::request');
	// $routes->post('form/save', 'Missing\Hilang::formRequest');
	$routes->get('list', 'Missing\Hilang::listPeminjaman');
	$routes->get('detail', 'Missing\Hilang::details');	
	// $routes->get('detail/(:segment)', 'Missing\Hilang::detail/$1');
	// $routes->post('form/update/(:segment)', 'Missing\Hilang::updateRequest/$1');	
	$routes->get('memo', 'Missing\Hilang::listMemo');	
	$routes->get('memo/form', 'Missing\Hilang::memoForm');	
	// $routes->get('memo/form/(:segment)', 'Missing\Hilang::memoForm/$1');	
	// $routes->post('memo/form/save/(:segment)', 'Missing\Hilang::memoSave/$1');	
	$routes->get('setuju', 'Missing\Hilang::listApproval');
	$routes->get('setuju/form', 'Missing\Hilang::approval');
	// $routes->get('setuju/form/(:segment)', 'Missing\Hilang::approval/$1');
	// $routes->post('setuju/save/(:segment)', 'Missing\Hilang::approvalSave/$1');
	$routes->get('nilai-inventaris', 'Missing\Hilang::listInventaris');	
	$routes->get('inventaris/form', 'Missing\Hilang::inventarisForm');
	// $routes->get('inventaris/form/(:segment)', 'Missing\Hilang::inventarisForm/$1');
	// $routes->post('inventaris/form/save/(:segment)', 'Missing\Hilang::inventarisSave/$1');
	$routes->get('laporan', 'Missing\Hilang::laporanHilang');
	$routes->get('detailLaporan', 'Missing\Hilang::detailLaporan');	
	// $routes->get('detailLaporan/(:segment)', 'Missing\Hilang::detailLaporan/$1');	
	$routes->post('laporan', 'Missing\Hilang::riwayatFind');	
});

// Master Barang 
$routes->group('barang', ['filter' => 'auth'], function ($routes) {
	$routes->get('', 'Master\Barang::index');	
	$routes->get('create', 'Master\Barang::create');	
	$routes->post('save', 'Master\Barang::save');
	$routes->get('edit/(:segment)', 'Master\Barang::edit/$1');
	$routes->post('update/(:segment)', 'Master\Barang::update/$1');
	$routes->get('detail/(:segment)', 'Master\Barang::detail/$1');
	$routes->delete('delete/(:num)', 'Master\Barang::delete/$1');
	$routes->get('laporan', 'Master\Barang::laporan');
	$routes->post('laporan', 'Master\Barang\Barang::riwayatFind');	
	$routes->get('detailLaporan/(:segment)', 'Master\Barang::detailLaporan/$1');
});

$routes->group('barang/inventaris', ['filter' => 'auth'], function ($routes) {
	$routes->get('', 'Master\Barang::listBarang');
	$routes->post('', 'Master\Barang::inventarisFind');
	$routes->get('list/(:segment)', 'Master\Barang::listInventaris/$1');	
	$routes->get('edit/(:segment)', 'Master\Barang::editInventaris/$1');
	$routes->post('update/(:segment)', 'Master\Barang::updateInventaris/$1');				
});

// Master Barang Masuk
$routes->group('barang/masuk', ['filter' => 'auth'], function ($routes) {
	$routes->get('', 'Master\Barang\Masuk::index');	
	$routes->get('create', 'Master\Barang\Masuk::create');	
	$routes->post('save', 'Master\Barang\Masuk::save');
	$routes->get('edit/(:segment)', 'Master\Barang\Masuk::edit/$1');
	$routes->post('update/(:segment)', 'Master\Barang\Masuk::update/$1');	
	$routes->get('setuju', 'Master\Barang\Masuk::listApprove');
	$routes->get('setuju/(:segment)', 'Master\Barang\Masuk::approval/$1');
	$routes->post('setujui/(:segment)', 'Master\Barang\Masuk::approve/$1');
	$routes->get('inventaris', 'Master\Barang\Masuk::listPenomoran');
	$routes->get('penomoran/(:segment)', 'Master\Barang\Masuk::formPenomoran/$1');
	$routes->post('penomoran/setuju/(:segment)', 'Master\Barang\Masuk::penomoran/$1');
	$routes->delete('delete/(:num)', 'Master\Barang\Masuk::delete/$1');
	$routes->get('laporan', 'Master\Barang\Masuk::laporan');
	$routes->post('laporan', 'Master\Barang\Masuk::riwayatFind');	
	$routes->get('detailLaporan/(:segment)', 'Master\Barang\Masuk::detailLaporan/$1');
	$routes->get('pengembalian', 'Master\Barang\Masuk::listPengembalian');
	$routes->get('pengembalian/(:segment)', 'Master\Barang\Masuk::pengembalian/$1');
	$routes->post('pengembalian/setuju/(:segment)', 'Master\Barang\Masuk::pengembalianSetuju/$1');
});

$routes->get('pengembalian/laporan', 'Master\Barang\Masuk::laporanPengembalian');
$routes->get('pengembalian/detail/(:segment)', 'Master\Barang\Masuk::detailPengembalian/$1');

$routes->get('getBarangInv/(:segment)', 'Master\Barang\Masuk::getInvetarisById/$1');
$routes->get('getBarang/(:segment)', 'Master\Barang::getInvetarisBarang/$1');
$routes->get('getLaporanInventaris/(:segment)', 'Master\Barang::getLaporanInventaris/$1');
$routes->post('getInventarisDetail', 'Outgoing\Pinjam::getInventarisDetail');
$routes->post('getNoInventarisOptions', 'Master\Barang\Keluar::getNoInventarisOptions');
$routes->post('getNoInventarisOptionsEdit', 'Master\Barang\Keluar::getNoInventarisOptionsEdit');
$routes->get('getbarangInvKeluar/(:segment)', 'Master\Barang\Keluar::getInvetarisById/$1');
$routes->get('getBarangInventarisKeluar/(:segment)', 'Master\Barang\Keluar::getBarangInventarisKeluar/$1');
$routes->get('getUserKeluar/(:segment)', 'Master\Barang\Keluar::getUserKeluar/$1');
$routes->post('checkTbIdInInventaris', 'Master\Barang\Keluar::checkTbIdInInventaris');
$routes->get('checkHasInventory/(:segment)', 'Outgoing\Pinjam::checkHasInventory/$1');

$routes->group('barang/keluar', ['filter' => 'auth'], function ($routes) {
	$routes->get('', 'Master\Barang\Keluar::index');	
	$routes->get('create', 'Master\Barang\Keluar::create');	
	$routes->post('save', 'Master\Barang\Keluar::save');
	$routes->get('edit/(:segment)', 'Master\Barang\Keluar::edit/$1');
	$routes->post('update/(:segment)', 'Master\Barang\Keluar::update/$1');	
	$routes->get('setuju', 'Master\Barang\Keluar::listApprove');
	$routes->get('setuju/(:segment)', 'Master\Barang\Keluar::approval/$1');
	$routes->post('setujui/(:segment)', 'Master\Barang\Keluar::approve/$1');	
	$routes->delete('delete/(:num)', 'Master\Barang\Keluar::delete/$1');
	$routes->get('laporan', 'Master\Barang\Keluar::laporan');
	$routes->post('laporan', 'Master\Barang\Keluar::riwayatFind');	
	$routes->get('detailLaporan/(:segment)', 'Master\Barang\Keluar::detailLaporan/$1');
	$routes->get('detail/(:segment)', 'Master\Barang\Keluar::detail/$1');
});

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}