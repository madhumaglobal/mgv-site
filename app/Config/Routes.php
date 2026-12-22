<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->add('/', 'Legacy::run');
$routes->add('(.*)', 'Legacy::run');
