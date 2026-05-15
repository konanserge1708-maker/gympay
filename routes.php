<?php

declare(strict_types=1);

/** @var \App\Core\Router $router */

$router->get('/login', 'AuthController@showLogin', ['GuestMiddleware']);
$router->post('/login', 'AuthController@login', ['GuestMiddleware']);
$router->post('/logout', 'AuthController@logout');

$router->get('/', 'DashboardController@index');

$router->get('/members', 'MemberController@index');
$router->get('/members/create', 'MemberController@create');
$router->post('/members', 'MemberController@store');
$router->get('/members/edit/{id}', 'MemberController@edit');
$router->post('/members/update/{id}', 'MemberController@update');
$router->post('/members/delete/{id}', 'MemberController@destroy');
$router->get('/members/card/{id}', 'MemberController@cardPdf');

$router->get('/packages', 'PackageController@index');
$router->get('/packages/create', 'PackageController@create');
$router->post('/packages', 'PackageController@store');
$router->get('/packages/edit/{id}', 'PackageController@edit');
$router->post('/packages/update/{id}', 'PackageController@update');
$router->post('/packages/delete/{id}', 'PackageController@destroy');

$router->get('/sales/create', 'SaleController@wizard');
$router->get('/sales/search-members', 'SaleController@searchMembers');
$router->post('/sales/finalize', 'SaleController@finalize');
$router->get('/sales/receipt/{id}', 'SaleController@receipt');

$router->get('/checkin/scanner', 'CheckinController@scanner');
$router->post('/checkin/verify', 'CheckinController@verify');

$router->get('/statistics', 'StatisticsController@index');

$router->get('/cards', 'CardsController@index');
$router->get('/settings', 'SettingsController@index');

$router->get('/api/members', 'Api/MemberApiController@index');
$router->post('/api/members', 'Api/MemberApiController@store');
$router->get('/api/members/{id}', 'Api/MemberApiController@show');
$router->post('/api/checkin', 'Api/CheckinApiController@store');
$router->post('/api/sales', 'Api/SaleApiController@store');
