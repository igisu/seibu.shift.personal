<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
--------------------------------------------
共通
--------------------------------------------
*/

//ログイン
$routes->get('/login', 'Login::index');
$routes->post('/login', 'Login::doLogin');

//ログアウト
$routes->get('/logout', 'Login::doLogout');


/*
--------------------------------------------
ホーム
--------------------------------------------
*/

$routes->get('/', 'Home::index');
$routes->post('/notifications/(:segment)/read', 'Notifications::markRead/$1');

//月別
$routes->get('/(:num)/(:num)', 'Home::index/$1/$2');
$routes->get('/-(:num)/(:num)', 'Home::index/-$1/$2');

/*
--------------------------------------------
希望休
--------------------------------------------
*/

//希望休一覧
$routes->get('/holiday', 'Holiday::index');
//月別
$routes->get('/holiday/(:num)/(:num)', 'Holiday::index/$1/$2');
$routes->get('/holiday/-(:num)/(:num)', 'Holiday::index/-$1/$2');


//希望休登録
$routes->get('/holiday/add', 'Holiday::add');
//$routes->post('/holiday/add', 'Holiday::doAdd');

//月別
$routes->get('/holiday/add/(:num)/(:num)', 'Holiday::add/$1/$2');
$routes->get('/holiday/add/-(:num)/(:num)', 'Holiday::add/-$1/$2');
//$routes->post('/holiday/add/(:num)/(:num)', 'Holiday::doAdd/$1/$2');

//希望休削除
//$routes->post('/holiday/delete', 'Holiday::doDelete');

//月別
//$routes->post('/holiday/delete/(:num)/(:num)', 'Holiday::doDelete/$1/$2');

/*
--------------------------------------------
設定
--------------------------------------------
*/

$routes->get('/mysetting', 'MySetting::index');


/*
--------------------------------------------
API
--------------------------------------------
*/

$routes->post('/api/holiday/(:num)/(:num)', 'ApiController::doRequestHoliday/$1/$2');
