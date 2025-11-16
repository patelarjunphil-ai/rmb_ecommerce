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
$routes->setDefaultController('Pos');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very inefficient and unsafe.
// It's recommended to disable auto-routing in favor of explicit routes.
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

// Redirect base URL to the dashboard
$routes->get('/', 'Pos::index');

// Admin Dashboard Pages
$routes->get('dashboard', 'Pos::dashboard');
$routes->get('products', 'Pos::products');
$routes->get('users', 'Pos::users');
$routes->get('stocks', 'Pos::stocks');
$routes->get('profile', 'Pos::profile');
$routes->get('settings', 'Pos::settings');

// Point of Sale (POS) Page
$routes->get('pos', 'Pos::pos');

// API Routes for the POS functionality
$routes->get('pos/search', 'Pos::search');
$routes->get('pos/today', 'Pos::today');
$routes->post('pos/finalize', 'Pos::finalize');
$routes->post('pos/closeday', 'Pos::close_day');
$routes->get('migrate', 'Migrate::index');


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
