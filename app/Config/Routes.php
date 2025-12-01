<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//courses
$routes->get('/course_eng/index.php', 'Courses::index');
$routes->get('/course_idn/index.php', 'Courses::index_idn');
$routes->get('/course_tetum/index.php', 'Courses::index_tetum');
$routes->get('/course_pt/index.php', 'Courses::index_pt');
$routes->get('/help', 'Help::index');

//modules english
$routes->get('/course_eng/modules.php', 'ModuleController::index');
$routes->get('/course_eng/modules', 'ModuleController::index');
$routes->get('/course_eng/modules/(:num)', 'ModuleController::index/$1');
$routes->get('/modules', 'ModuleController::index');
$routes->get('/modules/(:num)', 'ModuleController::index/$1');
$routes->get('/module/lesson/(:num)/(:num)', 'ModuleController::lesson/$1/$2');
$routes->get('/lesson/(:num)/(:num)', 'ModuleController::lesson/$1/$2');
$routes->get('/course_eng/lesson/(:num)/(:num)', 'ModuleController::lesson/$1/$2');


//modules Indonesian
$routes->get('/course_idn/modules.php', 'ModuleController::index_idn');
$routes->get('/course_idn/modules', 'ModuleController::index_idn');
$routes->get('/course_idn/modules/(:num)', 'ModuleController::index_idn/$1');
$routes->get('/modules_idn', 'ModuleController::index_idn');
$routes->get('/modules_idn/(:num)', 'ModuleController::index_idn/$1');
$routes->get('/module_idn/lesson/(:num)/(:num)', 'ModuleController::lesson_idn/$1/$2');
$routes->get('/lesson_idn/(:num)/(:num)', 'ModuleController::lesson_idn/$1/$2');
$routes->get('/course_idn/lesson/(:num)/(:num)', 'ModuleController::lesson_idn/$1/$2');

//Modules Tetum
$routes->get('/course_tetum/modules.php', 'ModuleController::index_tetum');
$routes->get('/course_tetum/modules', 'ModuleController::index_tetum');
$routes->get('/course_tetum/modules/(:num)', 'ModuleController::index_tetum/$1');
$routes->get('/modules_tetum', 'ModuleController::index_tetum');
$routes->get('/modules_tetum/(:num)', 'ModuleController::index_tetum/$1');
$routes->get('/module_tetum/lesson/(:num)/(:num)', 'ModuleController::lesson_tetum/$1/$2');
$routes->get('/lesson_tetum/(:num)/(:num)', 'ModuleController::lesson_tetum/$1/$2');
$routes->get('/course_tetum/lesson/(:num)/(:num)', 'ModuleController::lesson_tetum/$1/$2');


//Modules Portuguese
$routes->get('/course_pt/modules.php', 'ModuleController::index_pt');
$routes->get('/course_pt/modules', 'ModuleController::index_pt');
$routes->get('/course_pt/modules/(:num)', 'ModuleController::index_pt/$1');
$routes->get('/modules_pt', 'ModuleController::index_pt');
$routes->get('/modules_pt/(:num)', 'ModuleController::index_pt/$1');
$routes->get('/module_pt/lesson/(:num)/(:num)', 'ModuleController::lesson_pt/$1/$2');
$routes->get('/lesson_pt/(:num)/(:num)', 'ModuleController::lesson_pt/$1/$2');
$routes->get('/course_pt/lesson/(:num)/(:num)', 'ModuleController::lesson_pt/$1/$2');