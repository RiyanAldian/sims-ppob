<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->get('/login', 'Login::index');

// Login
$routes->get('auth/login', 'Auth::login');

// Register 
$routes->get('auth/register', 'Auth::register');

// logout
$routes->get('auth/logout', 'Auth::logout');



// 

$routes->get('/home', 'Home::index');



$routes->get('/logout', 'Auth::logout');




$routes->get('/topup', 'Topup::index');
$routes->get('/transaksi', 'Transaksi::index');
$routes->get('/akun', 'Akun::index');
