<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->set404Override(function () {
    echo view('errors/not_found');
});

$routes->get('/', 'Home::index');
$routes->get('portofolio', 'Portofolio::index');
$routes->get('about', 'About::index');
