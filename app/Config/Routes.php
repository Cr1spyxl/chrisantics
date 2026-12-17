<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('health', 'Health::index');
$routes->get('antkeeping', 'Home::guide');
$routes->get('queen-spotting', 'Home::queen');
$routes->get('species', 'Home::species');
$routes->get('gallery', 'Home::gallery');
$routes->get('robots.txt', 'Home::robots');
$routes->get('sitemap.xml', 'Home::sitemap');
