<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'EmployeeController::index');

$routes->get('/employees','EmployeeController::index');
$routes->get('/employees/create','EmployeeController::create');
$routes->post('/employees/store','EmployeeController::store');
$routes->get('/employees/edit/(:num)','EmployeeController::edit/$1');
$routes->post('/employees/update/(:num)','EmployeeController::update/$1');
$routes->get('/employees/delete/(:num)','EmployeeController::delete/$1');

$routes->get('/assets','AssetController::index');
$routes->get('/assets/create','AssetController::create');
$routes->post('/assets/store','AssetController::store');
$routes->get('/assets/edit/(:num)','AssetController::edit/$1');
$routes->post('/assets/update/(:num)','AssetController::update/$1');
$routes->get('/assets/delete/(:num)','AssetController::delete/$1');