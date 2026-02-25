<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('user', 'User::index');
$routes->match(['get','post'],'user/registration', 'User::registration');
$routes->get('home/aboutus', 'Home::aboutus');
