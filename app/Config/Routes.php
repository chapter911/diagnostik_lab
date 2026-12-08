<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */
$routes->get('/', static function () {
    return session()->get('is_logged_in')
        ? redirect()->to('/dashboard')
        : redirect()->to('/login');
});

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout', ['filter' => 'auth']);
$routes->get('update-password', 'AuthController::updatePassword', ['filter' => 'auth']);
$routes->post('update-password', 'AuthController::processUpdatePassword', ['filter' => 'auth']);

// Dashboard
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'permission:dashboard,view']);

// Katalog Peralatan
$routes->group('katalog', static function ($routes) {
    $routes->get('/', 'KatalogController::index', ['filter' => 'permission:katalog,view']);
    $routes->get('detail/(:num)', 'KatalogController::detail/$1', ['filter' => 'permission:katalog,view']);
    $routes->get('create', 'KatalogController::create', ['filter' => 'permission:katalog,add']);
    $routes->post('store', 'KatalogController::store', ['filter' => 'permission:katalog,add']);
    $routes->get('edit/(:num)', 'KatalogController::edit/$1', ['filter' => 'permission:katalog,edit']);
    $routes->post('update/(:num)', 'KatalogController::update/$1', ['filter' => 'permission:katalog,edit']);
    $routes->post('delete/(:num)', 'KatalogController::delete/$1', ['filter' => 'permission:katalog,delete']);
    $routes->post('approve/(:num)', 'KatalogController::approve/$1', ['filter' => 'permission:katalog,approval']);
    $routes->post('reject/(:num)', 'KatalogController::reject/$1', ['filter' => 'permission:katalog,approval']);
    $routes->get('export', 'KatalogController::exportExcel', ['filter' => 'permission:katalog,export']);
});

// Master Kategori Alat
$routes->group('kategori', static function ($routes) {
    $routes->get('/', 'KategoriController::index', ['filter' => 'permission:kategori,view']);
    $routes->post('store', 'KategoriController::store', ['filter' => 'permission:kategori,add']);
    $routes->post('update/(:num)', 'KategoriController::update/$1', ['filter' => 'permission:kategori,edit']);
    $routes->post('delete/(:num)', 'KategoriController::delete/$1', ['filter' => 'permission:kategori,delete']);
});

// Kelola Mahasiswa
$routes->group('mahasiswa', static function ($routes) {
    $routes->get('/', 'MahasiswaController::index', ['filter' => 'permission:mahasiswa,view']);
    $routes->get('create', 'MahasiswaController::create', ['filter' => 'permission:mahasiswa,add']);
    $routes->post('store', 'MahasiswaController::store', ['filter' => 'permission:mahasiswa,add']);
    $routes->get('edit/(:num)', 'MahasiswaController::edit/$1', ['filter' => 'permission:mahasiswa,edit']);
    $routes->post('update/(:num)', 'MahasiswaController::update/$1', ['filter' => 'permission:mahasiswa,edit']);
    $routes->post('delete/(:num)', 'MahasiswaController::delete/$1', ['filter' => 'permission:mahasiswa,delete']);
    $routes->get('export', 'MahasiswaController::exportExcel', ['filter' => 'permission:mahasiswa,export']);
    $routes->get('template', 'MahasiswaController::downloadTemplate', ['filter' => 'permission:mahasiswa,import']);
    $routes->post('import', 'MahasiswaController::importExcel', ['filter' => 'permission:mahasiswa,import']);
});

// Kelola Pengguna (Non-Mahasiswa)
$routes->group('users', static function ($routes) {
    $routes->get('/', 'UserController::index', ['filter' => 'permission:users,view']);
    $routes->post('store', 'UserController::store', ['filter' => 'permission:users,add']);
    $routes->post('update/(:num)', 'UserController::update/$1', ['filter' => 'permission:users,edit']);
    $routes->post('delete/(:num)', 'UserController::delete/$1', ['filter' => 'permission:users,delete']);
});

// Kelola Role
$routes->group('roles', static function ($routes) {
    $routes->get('/', 'RoleController::index', ['filter' => 'permission:roles,view']);
    $routes->post('store', 'RoleController::store', ['filter' => 'permission:roles,add']);
    $routes->post('update/(:num)', 'RoleController::update/$1', ['filter' => 'permission:roles,edit']);
    $routes->post('delete/(:num)', 'RoleController::delete/$1', ['filter' => 'permission:roles,delete']);
});

// Hak Akses Menu (menu_akses)
$routes->group('menu-akses', static function ($routes) {
    $routes->get('/', 'MenuAksesController::index', ['filter' => 'permission:menu_akses,view']);
    $routes->post('save', 'MenuAksesController::save', ['filter' => 'permission:menu_akses,edit']);
});

if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
