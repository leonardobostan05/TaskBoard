<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('taskboard', 'Taskboard::gettable_stat');
$routes->get('spalten', 'Home::spalten');
$routes->get('spalten-erstellen', 'Home::spaltenErstellen');
$routes->post('spalten-erstellen', 'Home::spaltenErstellen');
