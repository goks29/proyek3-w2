<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Mahasiswa::index');
$routes->get('Mahasiswa', 'Mahasiswa::index');
$routes->get('Mahasiswa/detail/(:num)', 'Mahasiswa::detail/$1');
$routes->get('Mahasiswa/create', 'Mahasiswa::create');
$routes->post('Mahasiswa/store', 'Mahasiswa::store');
$routes->get('Mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
$routes->post('Mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
$routes->get('Mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');