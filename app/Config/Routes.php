<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('admin', 'Admin\Admin::admin');
$routes->get('activitydetail', 'Page::activities');
$routes->get('service', 'Page::detail_service');
$routes->get('cooffice', 'CoofficeController::cooffice');
$routes->get('aboutdetail', 'Page::about_detail');
$routes->get('daftar', 'Page::pendaftaran');
// $routes->get('page', 'Page::detail_news');
