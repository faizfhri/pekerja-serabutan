<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->get('log-out', 'Auth::logout');
$routes->get('/dashboard', 'Catalog::index', ['filter' => 'auth']);
$routes->post('login', 'Auth::login');
$routes->match(['get','post'], 'register', 'Auth::register');
$routes->get('open-jasa', 'Catalog::openJasa', ['filter' => 'auth']);
$routes->post('catalog/openJasa', 'Catalog::openJasa', ['filter' => 'auth']);
$routes->get('back-to-user-mode', 'Catalog::backToUserMode', ['filter' => 'auth']);
$routes->get('seller-dashboard', 'SellerDashboard::index', ['filter' => 'auth']);
$routes->post('seller-dashboard/addService', 'SellerDashboard::addService', ['filter' => 'auth']);
$routes->get('tambah-layanan', 'SellerDashboard::tambahLayanan', ['filter' => 'auth']);
$routes->get('get-products', 'Catalog::getProductsWeb', ['filter' => 'auth']);
$routes->get('data-analyst', 'Catalog::getProductsDA', ['filter' => 'auth']);
$routes->get('graphic-design', 'Catalog::getProductsGraph', ['filter' => 'auth']);
$routes->get('mobile-development', 'Catalog::getProductsMobDev', ['filter' => 'auth']);
$routes->get('chat/(:num)','Chat::chatroom/$1', ['filter' => 'auth']);
$routes->get('chat/','Chat::chatroom', ['filter' => 'auth']);
$routes->get('user/(:num)','User::index/$1');
$routes->get('user','User::index');
$routes->get('edit-user', 'User::edit', ['filter' => 'auth']);
$routes->post('edit-user/save', 'User::update', ['filter' => 'auth']);
$routes->get('accept/(:num)', 'Project::acceptProject/$1');
$routes->get('refuse/(:num)', 'Project::refuseProject/$1');
// $routes->get('chat','Chat::index');
$routes->post('send/(:num)','Chat::send/$1');
$routes->get('product/(:num)/(:num)', 'Catalog::productDetails/$1/$2', ['filter' => 'auth']);
$routes->post('product/pesan/(:num)/(:num)', 'Project::pesan/$1/$2');
$routes->post('approve-project/(:num)', 'SellerDashboard::approveProject/$1');
$routes->post('reject-project/(:num)', 'SellerDashboard::rejectProject/$1');
$routes->get('project/view-modal/(:num)', 'Project::viewProjectModal/$1');
$routes->post('wait-approve-project/(:num)', 'SellerDashboard::waitforApproveProject/$1');
