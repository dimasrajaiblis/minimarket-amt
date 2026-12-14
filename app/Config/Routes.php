<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index', ['filter'=>'auth']);
$routes->get('register', 'Auth::register'); $routes->post('register', 'Auth::store');
$routes->get('login', 'Auth::login'); $routes->post('login', 'Auth::authenticate'); $routes->get('logout', 'Auth::logout', ['filter'=>'auth']);
$routes->group('products', ['filter'=>'auth'], static function($routes){
 $routes->get('/', 'Products::index'); $routes->get('new', 'Products::new', ['filter'=>'owner']); $routes->post('create', 'Products::create', ['filter'=>'owner']);
 $routes->get('edit/(:num)', 'Products::edit/$1', ['filter'=>'owner']); $routes->post('update/(:num)', 'Products::update/$1', ['filter'=>'owner']); $routes->post('delete/(:num)', 'Products::delete/$1', ['filter'=>'owner']);
});
$routes->group('transactions', ['filter'=>'auth'], static function($routes){$routes->get('/', 'Transactions::index');$routes->get('new','Transactions::new');$routes->post('save','Transactions::save');$routes->get('receipt/(:num)','Transactions::receipt/$1');});
$routes->get('reports', 'Reports::index', ['filter'=>'owner']);
