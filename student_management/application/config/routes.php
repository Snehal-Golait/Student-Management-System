<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login'] = 'Auth/login';
$route['logout'] = 'Auth/logout';

// Dashboard
$route['dashboard'] = 'Dashboard/index';

// Students
$route['students'] = 'Students/index';
$route['students/add'] = 'Students/add';
$route['students/edit/(:num)'] = 'Students/edit/$1';
$route['students/delete/(:num)'] = 'Students/delete/$1';
$route['students/view/(:num)'] = 'Students/view/$1';

// Courses
$route['courses'] = 'Courses/index';
$route['courses/add'] = 'Courses/add';
$route['courses/edit/(:num)'] = 'Courses/edit/$1';
$route['courses/delete/(:num)'] = 'Courses/delete/$1';

// Attendance
$route['attendance'] = 'Attendance/index';
$route['attendance/mark'] = 'Attendance/mark';
$route['attendance/report'] = 'Attendance/report';

// API routes
$route['api/students'] = 'Api/students';
$route['api/students/(:num)'] = 'Api/student/$1';
$route['api/dashboard_stats'] = 'Api/dashboard_stats';
