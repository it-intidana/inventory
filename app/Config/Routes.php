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

$routes->get('slik', 'Main\Slik::index', ['filter' => 'auth']);
$routes->group('slik', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\Slik::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\Slik::create/$1');
	$routes->post('save/(:segment)', 'Main\Slik::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\Slik::update/$1/$2');
});

$routes->get('dokumen-lengkap', 'Main\DokumenLengkap::index', ['filter' => 'auth']);
$routes->group('dokumen-lengkap', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\DokumenLengkap::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\DokumenLengkap::create/$1');
	$routes->post('save/(:segment)', 'Main\DokumenLengkap::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\DokumenLengkap::update/$1/$2');
});


$routes->get('mak', 'Main\MAK::index', ['filter' => 'auth']);
$routes->group('mak', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\MAK::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\MAK::create/$1');
	$routes->post('save/(:segment)', 'Main\MAK::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\MAK::update/$1/$2');
});

$routes->get('sme', 'Main\Sme::index', ['filter' => 'auth']);
$routes->group('sme', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\Sme::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\Sme::create/$1');
	$routes->post('save/(:segment)', 'Main\Sme::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\Sme::update/$1/$2');
});

$routes->get('kcu', 'Main\Kcu::index', ['filter' => 'auth']);
$routes->group('kcu', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\Kcu::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\Kcu::create/$1');
	$routes->post('save/(:segment)', 'Main\Kcu::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\Kcu::update/$1/$2');
});

$routes->get('pk', 'Main\Pk::index', ['filter' => 'auth']);
$routes->group('pk', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\Pk::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\Pk::create/$1');
	$routes->post('save/(:segment)', 'Main\Pk::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\Pk::update/$1/$2');
});

$routes->get('pk-done', 'Main\PkDone::index', ['filter' => 'auth']);
$routes->group('pk-done', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\PkDone::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\PkDone::create/$1');
	$routes->post('save/(:segment)', 'Main\PkDone::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\PkDone::update/$1/$2');
});

$routes->get('pk-cair', 'Main\PkCair::index', ['filter' => 'auth']);
$routes->group('pk-cair', ['filter' => 'auth'], function ($routes) {
	$routes->get('detail/(:segment)/(:segment)', 'Main\PkCair::detail/$1/$2');
	$routes->get('create/(:segment)', 'Main\PkCair::create/$1');
	$routes->post('save/(:segment)', 'Main\PkCair::save/$1');
	$routes->post('update/(:segment)/(:segment)', 'Main\PkCair::update/$1/$2');
});

// Scoreboard

$routes->get('master-score', 'Scoreboard\Master::index', ['filter' => 'auth']);
$routes->group('master-score', ['filter' => 'auth'], function ($routes) {
	$routes->post('save', 'Scoreboard\Master::save');
});

$routes->get('realisasi-score', 'Scoreboard\Realisasi::index', ['filter' => 'auth']);
$routes->group('realisasi-score', ['filter' => 'auth'], function ($routes) {
	$routes->post('save', 'Scoreboard\Realisasi::save');
});

// Report
$routes->get('laporan-cab', 'Report\LaporanCabang::index', ['filter' => 'auth']);
$routes->group('laporan-cab', ['filter' => 'auth'], function ($routes) {
	$routes->add('find', 'Report\LaporanCabang::find');
	$routes->get('upload', 'Report\LaporanCabang::upload');
	$routes->post('save', 'Report\LaporanCabang::save');
	$routes->get('download/(:segment)', 'Report\LaporanCabang::download/$1');
});

$routes->get('compare-report', 'Report\LaporanKomparasi::index', ['filter' => 'auth']);
$routes->group('compare-report', ['filter' => 'auth'], function ($routes) {
	$routes->add('find', 'Report\LaporanKomparasi::find');
	$routes->get('import', 'Report\LaporanKomparasi::import');
	$routes->post('save', 'Report\LaporanKomparasi::save');
});

$routes->get('laporan-nasabah', 'Report\ReportNasabah::index', ['filter' => 'auth']);
$routes->group('laporan-nasabah', ['filter' => 'auth'], function ($routes) {
	$routes->add('report', 'Report\ReportNasabah::report');
	$routes->get('detail/(:segment)', 'Report\ReportNasabah::detail/$1cl');
	$routes->get('form-detail/(:segment)', 'Report\ReportNasabah::formDetail/$1');
});
$routes->get('pipeline', 'Report\Pipeline::index', ['filter' => 'auth']);
$routes->group('pipeline', ['filter' => 'auth'], function ($routes) {
	$routes->post('find', 'Report\Pipeline::find');
	$routes->get('detail/(:segment)', 'Report\Pipeline::detail/$1');
});
// $routes->get('pipeline-summary', 'Report\PipelineSummary::index', ['filter' => 'auth']);
$routes->get('pencairan', 'Report\Pencairan::index', ['filter' => 'auth']);
$routes->group('pencairan', ['filter' => 'auth'], function ($routes) {
	$routes->post('find', 'Report\Pencairan::find');
});
$routes->get('laporan-score', 'Report\LaporanScoreboard::index', ['filter' => 'auth']);
$routes->group('laporan-score', ['filter' => 'auth'], function ($routes) {
	$routes->post('find', 'Report\LaporanScoreboard::find');
});
// master
$routes->get('user', 'Master\User::index', ['filter' => 'auth']);
$routes->group('user', ['filter' => 'auth'], function ($routes) {
	$routes->get('register', 'Master\User::register',);
	$routes->post('register/save', 'Master\User::save');
	$routes->get('edit/(:segment)', 'Master\User::edit/$1');
	$routes->get('profile/(:segment)', 'Master\User::profile/$1');
	$routes->post('update/(:segment)', 'Master\User::update/$1');
	$routes->post('updateProfile/(:num)', 'Master\User::updateProfile/$1');
});

$routes->get('ao-cabang', 'Master\AoCabang::index', ['filter' => 'auth']);
$routes->group('ao-cabang', ['filter' => 'auth'], function ($routes) {
	$routes->get('create', 'Master\AoCabang::create');
	$routes->post('save', 'Master\AoCabang::save');
	$routes->get('edit/(:segment)', 'Master\AoCabang::edit/$1');
	$routes->post('update/(:segment)', 'Master\AoCabang::update/$1');
	$routes->delete('delete/(:num)', 'Master\AoCabang::delete/$1');
});

$routes->get('compare', 'Master\Compare::index', ['filter' => 'auth']);
$routes->group('compare', ['filter' => 'auth'], function ($routes) {
	$routes->get('import', 'Master\Compare::import');
	$routes->post('save', 'Master\Compare::save',);
	$routes->post('find', 'Master\Compare::find',);
});

$routes->get('fds', 'Master\Fds::index', ['filter' => 'auth']);
$routes->get('fds2', 'Master\Fds::index2', ['filter' => 'auth']);
$routes->group('fds', ['filter' => 'auth'], function ($routes) {
	$routes->get('import', 'Master\Fds::import');
	$routes->post('save', 'Master\Fds::save',);
	$routes->post('find', 'Master\Fds::find',);
	$routes->get('result', 'Master\Fds::result',);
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
