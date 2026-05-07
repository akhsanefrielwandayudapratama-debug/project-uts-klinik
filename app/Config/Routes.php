<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('/pasien', 'Pasien::index');
$routes->get('/pasien/tambah', 'Pasien::tambah');
$routes->post('/pasien/simpan', 'Pasien::simpan');

$routes->get('/pasien/edit/(:num)', 'Pasien::edit/$1');
$routes->post('/pasien/update/(:num)', 'Pasien::update/$1');

$routes->get('/pasien/hapus/(:num)', 'Pasien::hapus/$1');