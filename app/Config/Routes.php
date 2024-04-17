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
$routes->get('nasabah', 'Main\Nasabah::index', ['filter' => 'auth']);
$routes->group('nasabah', ['filter' => 'auth'], function ($routes) {
	$routes->get('create', 'Main\Nasabah::create');
	$routes->post('save', 'Main\Nasabah::save');
	$routes->post('slik', 'Main\Nasabah::slik');
	$routes->get('edit/(:segment)', 'Main\Nasabah::edit/$1');
	$routes->post('getAo', 'Main\Nasabah::getAoCabang');
	$routes->post('update/(:num)', 'Main\Nasabah::update/$1');
});

$routes->get('fds', 'Main\Fds::index', ['filter' => 'auth']);
$routes->group('fds', ['filter' => 'auth'], function ($routes) {
	$routes->get('import', 'Main\Fds::import');
	$routes->post('save', 'Main\Fds::save');
	$routes->post('find', 'Main\Fds::find');
	$routes->get('result', 'Main\Fds::result');
});

$routes->get('aktivitas-nasabah', 'Main\AktivitasNasabah::index', ['filter' => 'auth']);
$routes->group('aktivitas-nasabah', ['filter' => 'auth'], function ($routes) {
	$routes->get('import', 'Main\AktivitasNasabah::import');
	$routes->post('save', 'Main\AktivitasNasabah::save');
	$routes->post('find', 'Main\AktivitasNasabah::find');
	$routes->get('result', 'Main\AktivitasNasabah::result');
});

$routes->get('rekonsiliasi', 'Main\Rekonsiliasi::index', ['filter' => 'auth']);
$routes->group('rekonsiliasi', ['filter' => 'auth'], function ($routes) {
	$routes->get('import', 'Main\Rekonsiliasi::import');
	$routes->post('save', 'Main\Rekonsiliasi::save');
	$routes->post('find', 'Main\Rekonsiliasi::find');
});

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
	$routes->get('beriAkses/(:segment)', 'Master\User::beriAkses/$1');
	$routes->post('addAkses/(:segment)', 'Master\User::addAkses/$1');
	$routes->get('getAkses/(:segment)', 'Master\User::getAkses/$1');
	$routes->get('getAllAkses', 'Master\User::getAllAkses');
	$routes->get('getAksesUser/(:segment)', 'Master\User::getAksesUser/$1');
	$routes->get('ubahAkses/(:segment)', 'Master\User::ubahAkses/$1');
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
$routes->get('updateDepartment/(:segment)', 'Master\Menu::updateDepartmentMenu/$1');
$routes->post('updateDepartLevel/(:segment)', 'Master\Menu::updateDepartLevel/$1');
$routes->get('deleteDepart/(:segment)', 'Master\Menu::deleteDepartLevel/$1');
$routes->post('deleteDepart/(:segment)', 'Master\Menu::deleteDepartLevel/$1');

$routes->post('addSubMenu/(:segment)', 'Master\SubMenu::addSubMenu/$1');
$routes->post('updateSubMenu/(:segment)', 'Master\SubMenu::updateSubMenu/$1');
$routes->get('submenu/(:segment)', 'Master\SubMenu::index/$1');
$routes->get('updateSub/(:segment)', 'Master\SubMenu::updateSub/$1');
$routes->get('allSubMenu', 'Master\SubMenu::getAllSubMenu');
$routes->get('getSubMenu/(:segment)', 'Master\SubMenu::getSubMenu/$1');
$routes->get('getMenuId/(:segment)', 'Master\SubMenu::getMenuId/$1');
$routes->get('deleteSubMenu/(:segment)', 'Master\SubMenu::deleteSubMenu/$1');
$routes->post('deleteSubMenu/(:segment)', 'Master\SubMenu::deleteSubMenu/$1');
$routes->get('getDepartMenu/(:segment)/(:segment)', 'Master\User::getDepartmentLevel/$1/$2');
$routes->get('getSub/(:segment)', 'Master\User::getSub/$1');

$routes->get('mobil', 'Master\Mobil::index', ['filter' => 'auth']);
$routes->group('mobil', ['filter' => 'auth'], function ($routes) {
	$routes->get('create', 'Master\Mobil::create',);
	$routes->post('save', 'Master\Mobil::save');
	$routes->get('edit/(:segment)', 'Master\Mobil::edit/$1');
	$routes->get('detail/(:segment)', 'Master\Mobil::detail/$1');
	$routes->post('update/(:segment)', 'Master\Mobil::update/$1');
	$routes->delete('delete/(:num)', 'Master\Mobil::delete/$1');
});

$routes->get('booking-mobil', 'Booking\Mobil\BookingMobil::index', ['filter' => 'auth']);
$routes->group('booking-mobil', ['filter' => 'auth'], function ($routes) {
	$routes->post('save', 'Booking\Mobil\BookingMobil::save');
	$routes->get('find-form', 'Booking\Mobil\BookingMobil::findForm');
	$routes->post('find-available', 'Booking\Mobil\BookingMobil::findAvailable');
	$routes->post('request/(:segment)', 'Booking\Mobil\BookingMobil::request/$1');
	$routes->get('detail/(:segment)', 'Booking\Mobil\BookingMobil::detail/$1');
	$routes->get('list', 'Booking\Mobil\BookingMobil::booked_list');
	$routes->get('find/(:segment)', 'Booking\Mobil\BookingMobil::getBookedTimeRanges/$1');
	$routes->post('save/(:segment)', 'Booking\Mobil\BookingMobil::save/$1');
	$routes->put('update/(:segment)', 'Booking\Mobil\BookingMobil::update/$1');
});

$routes->get('approval-mobil', 'Booking\Mobil\ApprovalBookingMobil::index', ['filter' => 'auth']);
$routes->group('approval-mobil', ['filter' => 'auth'], function ($routes) {
	$routes->get('form/(:segment)', 'Booking\Mobil\ApprovalBookingMobil::create/$1');
	$routes->post('save/(:segment)', 'Booking\Mobil\ApprovalBookingMobil::approval_booking/$1');
});

$routes->get('pengembalian-mobil', 'Booking\Mobil\PengembalianMobil::index', ['filter' => 'auth']);
$routes->group('pengembalian-mobil', ['filter' => 'auth'], function ($routes) {
	$routes->get('form/(:segment)', 'Booking\Mobil\PengembalianMobil::create/$1');
	$routes->post('save/(:segment)', 'Booking\Mobil\PengembalianMobil::approval_pengembalian/$1');
});

$routes->get('mobil/history', 'Booking\Mobil\RiwayatPeminjamanMobil::index', ['filter' => 'auth']);
$routes->post('mobil/find', 'Booking\Mobil\RiwayatPeminjamanMobil::riwayatFind', ['filter' => 'auth']);

$routes->group('pengembalian-mobil', ['filter' => 'auth'], function ($routes) {
	$routes->get('form/(:segment)', 'Booking\Mobil\PengembalianMobil::create/$1');
	$routes->post('save/(:segment)', 'Booking\Mobil\PengembalianMobil::approval_pengembalian/$1');
});

$routes->get('surat', 'Surat\Surat::index', ['filter' => 'auth']);
$routes->group('surat', ['filter' => 'auth'], function ($routes) {
	$routes->get('request', 'Surat\Surat::request');
	$routes->get('laporanInternal', 'Surat\Surat::laporanInternal');
	$routes->get('laporanEksternal', 'Surat\Surat::laporanEksternal');
	$routes->post('request/save/', 'Surat\Surat::save');
});

$routes->get('surat/internal', 'Surat\SuratInternal::index', ['filter' => 'auth']);
$routes->group('surat/internal', ['filter' => 'auth'], function ($routes) {
	$routes->get('edit/(:segment)', 'Surat\SuratInternal::edit/$1');
	$routes->post('update/(:segment)', 'Surat\SuratInternal::update/$1');
	$routes->get('detail/(:segment)', 'Surat\SuratInternal::detail/$1');
	$routes->post('approve/(:segment)', 'Surat\SuratInternal::approval/$1');
	$routes->delete('delete/(:num)', 'Surat\SuratInternal::delete/$1');
	$routes->post('approve-cancel/(:segment)', 'Surat\SuratInternal::approvalCancel/$1');
});

$routes->post('internal/find', 'Surat\Surat::filterTanggal',  ['filter' => 'auth']);
$routes->post('eksternal/find', 'Surat\Surat::filterEksternal', ['filter' => 'auth']);

$routes->get('surat/eksternal', 'Surat\SuratEksternal::index', ['filter' => 'auth']);
$routes->group('surat/eksternal', ['filter' => 'auth'], function ($routes) {
	$routes->get('edit/(:segment)', 'Surat\SuratEksternal::edit/$1');
	$routes->post('update/(:segment)', 'Surat\SuratEksternal::update/$1');
	$routes->get('detail/(:segment)', 'Surat\SuratEksternal::detail/$1');
	$routes->post('approve/(:segment)', 'Surat\SuratEksternal::approval/$1');
	$routes->delete('delete/(:num)', 'Surat\SuratEksternal::delete/$1');
	$routes->post('approve-cancel/(:segment)', 'Surat\SuratEksternal::approvalCancel/$1');
});

$routes->get('room', 'Master\MeetingRoom::index', ['filter' => 'auth']);
$routes->group('room', ['filter' => 'auth'], function ($routes) {
	$routes->get('create', 'Master\MeetingRoom::create');
	$routes->post('save', 'Master\MeetingRoom::save');
	$routes->get('edit/(:segment)', 'Master\MeetingRoom::edit/$1');
	$routes->post('update/(:segment)', 'Master\MeetingRoom::update/$1');
	$routes->delete('delete/(:num)', 'Master\MeetingRoom::delete/$1');
});

$routes->get('document', 'Master\Document::index', ['filter' => 'auth']);
$routes->group('document', ['filter' => 'auth'], function ($routes) {
	$routes->get('create', 'Master\Document::create');	
	$routes->post('save', 'Master\Document::save');
	$routes->get('edit/(:segment)', 'Master\Document::edit/$1');
	$routes->post('update/(:segment)', 'Master\Document::update/$1');
	$routes->delete('delete/(:num)', 'Master\Document::delete/$1');
	$routes->get('deleteFile/(:num)/(:num)', 'Master\Document::deleteFile/$1/$2');
	$routes->get('viewFile/(:num)/(:num)', 'Master\Document::viewFile/$1/$2');
});

$routes->get('sertifikat', 'Master\Document::index', ['filter' => 'auth']);
$routes->group('sertifikat', ['filter' => 'auth'], function ($routes) {
	$routes->get('create', 'Master\Document::createSertif');	
	$routes->post('save', 'Master\Document::saveSertif');
	$routes->get('edit/(:segment)', 'Master\Document::editSertif/$1');	
	$routes->post('update/(:segment)', 'Master\Document::updateSertif/$1');	
	$routes->get('deleteFile/(:num)/(:num)', 'Master\Document::deleteFile/$1/$2');
	$routes->get('viewFile/(:num)/(:num)', 'Master\Document::viewFile/$1/$2');
});

$routes->get('get-documents/(:num)', 'Booking\Document::getDocumentsByTdId/$1');
$routes->get('public/files/(:segment)', 'Booking\Document::view/$1');

$routes->get('document/all', 'Booking\Document::index', ['filter' => 'auth']);
$routes->group('document', ['filter' => 'auth'], function ($routes) {
	$routes->post('request/save/(:segment)', 'Booking\Document::storeRequest/$1');
	$routes->get('request/(:segment)', 'Booking\Document::request/$1');
	$routes->get('detail/(:segment)', 'Booking\Document::detail/$1');
	$routes->get('detailDokumen/(:segment)', 'Booking\Document::detailDokumen/$1');
	$routes->get('detailLaporan/(:segment)', 'Booking\Document::detailLaporan/$1');
	$routes->post('update-request/(:segment)', 'Booking\Document::updateRequest/$1');
	$routes->get('list', 'Booking\Document::listPeminjaman');
	$routes->get('approval', 'Booking\Document::approvalPeminjaman');
	$routes->get('approval-form/(:segment)', 'Booking\Document::formApproval/$1');
	$routes->post('approval-save/(:segment)', 'Booking\Document::approvalBooking/$1');
	$routes->get('konfirmasi-selesai', 'Booking\Document::konfirmasiSelesaiRoom');
	$routes->get('selesai-form/(:segment)', 'Booking\Document::formKonfirmasiSelesai/$1');
	$routes->post('selesai-save/(:segment)', 'Booking\Document::approvalSelesai/$1');
	$routes->get('laporan-peminjaman', 'Booking\Document::laporanPeminjaman');
	$routes->post('laporan-peminjaman', 'Booking\Document::riwayatFind');
	$routes->get('management-dokumen', 'Booking\Document::managementDokumen');
	$routes->post('management-dokumen', 'Booking\Document::docFind');
	$routes->post('all', 'Booking\Document::allFind');
	$routes->get('downloadZip/(:segment)', 'Booking\Document::downloadZip/$1');
});

$routes->get('room/meeting', 'Booking\MeetingRoom::index', ['filter' => 'auth']);
$routes->group('room', ['filter' => 'auth'], function ($routes) {
	$routes->post('request/save/(:segment)', 'Booking\MeetingRoom::storeRequest/$1');
	$routes->get('request/(:segment)', 'Booking\MeetingRoom::request/$1');
	$routes->get('detail/(:segment)', 'Booking\MeetingRoom::detail/$1');
	$routes->post('update/(:segment)', 'Booking\MeetingRoom::update/$1');
	$routes->post('update-request/(:segment)', 'Booking\MeetingRoom::updateRequest/$1');
	$routes->get('list', 'Booking\MeetingRoom::listPeminjaman');
	$routes->get('approval', 'Booking\MeetingRoom::approvalPeminjaman');
	$routes->get('approval-form/(:segment)', 'Booking\MeetingRoom::formApproval/$1');
	$routes->post('approval-save/(:segment)', 'Booking\MeetingRoom::approvalBooking/$1');
	$routes->get('konfirmasi-selesai', 'Booking\MeetingRoom::konfirmasiSelesaiRoom');
	$routes->get('selesai-form/(:segment)', 'Booking\MeetingRoom::formKonfirmasiSelesai/$1');
	$routes->post('selesai-save/(:segment)', 'Booking\MeetingRoom::approvalSelesai/$1');
	$routes->get('laporan-peminjaman', 'Booking\MeetingRoom::laporanPeminjaman');
	$routes->post('find', 'Booking\MeetingRoom::riwayatFind');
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