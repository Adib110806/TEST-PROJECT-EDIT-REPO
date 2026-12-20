<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman awal Dashboard -> http://localhost/
// Tanpa index.php di URL (indexPage = '' di app/Config/App.php + public/.htaccess)
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('profil', 'Profil::index');
