<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// File Serving Route
$routes->get('uploads/(:segment)/(:segment)', 'FileServer::serve/$1/$2');

$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {

    // Auth Routes
    $routes->post('login', 'Auth::login');
    $routes->post('logout', 'Auth::logout', ['filter' => 'auth']);
    $routes->post('register', 'Auth::register');

    // Residents Routes (Protected)
    $routes->group('residents', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Residents::index', ['filter' => 'role:admin,staff,viewer']);
        $routes->get('(:num)', 'Residents::show/$1', ['filter' => 'role:admin,staff,viewer']);
        $routes->post('/', 'Residents::create', ['filter' => 'role:admin,staff']);
        $routes->post('(:num)', 'Residents::update/$1', ['filter' => 'role:admin,staff']); // Using POST for update to handle files easier
        $routes->put('(:num)', 'Residents::update/$1', ['filter' => 'role:admin,staff']);
        $routes->delete('(:num)', 'Residents::delete/$1', ['filter' => 'role:admin']);
    });

    // Officials Routes
    $routes->group('officials', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Officials::index', ['filter' => 'role:admin,staff,viewer']);
        $routes->get('(:num)', 'Officials::show/$1', ['filter' => 'role:admin,staff,viewer']);
        $routes->post('/', 'Officials::create', ['filter' => 'role:admin']);
        $routes->post('(:num)', 'Officials::update/$1', ['filter' => 'role:admin']);
        $routes->put('(:num)', 'Officials::update/$1', ['filter' => 'role:admin']);
        $routes->delete('(:num)', 'Officials::delete/$1', ['filter' => 'role:admin']);
    });

    // Households Routes
    $routes->group('households', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Households::index', ['filter' => 'role:admin,staff,viewer']);
        $routes->get('(:num)', 'Households::show/$1', ['filter' => 'role:admin,staff,viewer']);
        $routes->post('/', 'Households::create', ['filter' => 'role:admin,staff']);
        $routes->post('(:num)', 'Households::update/$1', ['filter' => 'role:admin,staff']);
        $routes->put('(:num)', 'Households::update/$1', ['filter' => 'role:admin,staff']);
        $routes->delete('(:num)', 'Households::delete/$1', ['filter' => 'role:admin']);
    });

    // Documents Routes
    $routes->group('documents', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Documents::index', ['filter' => 'role:admin,staff,viewer']);
        $routes->get('(:num)', 'Documents::show/$1', ['filter' => 'role:admin,staff,viewer']);
        $routes->post('/', 'Documents::create', ['filter' => 'role:admin,staff']);
        $routes->post('(:num)', 'Documents::update/$1', ['filter' => 'role:admin,staff']);
        $routes->put('(:num)', 'Documents::update/$1', ['filter' => 'role:admin,staff']);
        $routes->delete('(:num)', 'Documents::delete/$1', ['filter' => 'role:admin']);
    });

    // Blotters Routes
    $routes->group('blotters', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Blotters::index', ['filter' => 'role:admin,staff,viewer']);
        $routes->get('(:num)', 'Blotters::show/$1', ['filter' => 'role:admin,staff,viewer']);
        $routes->post('/', 'Blotters::create', ['filter' => 'role:admin,staff']);
        $routes->post('(:num)', 'Blotters::update/$1', ['filter' => 'role:admin,staff']);
        $routes->put('(:num)', 'Blotters::update/$1', ['filter' => 'role:admin,staff']);
        $routes->delete('(:num)', 'Blotters::delete/$1', ['filter' => 'role:admin']);
    });

    // Users Routes
    $routes->group('users', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Users::index', ['filter' => 'role:admin']);
        $routes->get('(:num)', 'Users::show/$1', ['filter' => 'role:admin']);
        $routes->post('/', 'Users::create', ['filter' => 'role:admin']);
        $routes->put('(:num)', 'Users::update/$1', ['filter' => 'role:admin']);
        $routes->delete('(:num)', 'Users::delete/$1', ['filter' => 'role:admin']);
    });

    // Settings Routes
    $routes->group('settings', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Settings::index', ['filter' => 'role:admin']);
        $routes->get('(:num)', 'Settings::show/$1', ['filter' => 'role:admin']);
        $routes->post('/', 'Settings::create', ['filter' => 'role:admin']);
        $routes->put('(:num)', 'Settings::update/$1', ['filter' => 'role:admin']);
        $routes->delete('(:num)', 'Settings::delete/$1', ['filter' => 'role:admin']);
    });

    // Notifications Routes
    $routes->group('notifications', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Notifications::index'); // Users see their own
        $routes->post('/', 'Notifications::create', ['filter' => 'role:admin']);
        $routes->post('(:num)/read', 'Notifications::markAsRead/$1');
        $routes->delete('(:num)', 'Notifications::delete/$1', ['filter' => 'role:admin']);
    });

    // Backups Routes
    $routes->group('backups', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'Backups::index', ['filter' => 'role:admin']);
        $routes->post('/', 'Backups::create', ['filter' => 'role:admin']);
        $routes->get('download/(:segment)', 'Backups::download/$1', ['filter' => 'role:admin']);
    });

});
