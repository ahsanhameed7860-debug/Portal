<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/


defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ========== AUTH ROUTES ==========
$route['login'] = 'auth/login';
$route['auth/login'] = 'auth/login';
$route['register'] = 'auth/student_register';
$route['auth/register'] = 'auth/student_register';
$route['logout'] = 'auth/logout';
$route['auth/logout'] = 'auth/logout';

// ========== STUDENT DASHBOARD ROUTES ==========
// Main dashboard
$route['student/dashboard'] = 'student/dashboard/index';
$route['student'] = 'student/dashboard/index';

// Profile routes
$route['student/profile'] = 'student/dashboard/profile';
$route['student/profile/edit'] = 'student/dashboard/edit_profile';

// Academic routes
$route['student/attendance'] = 'student/dashboard/attendance';
$route['student/marks'] = 'student/dashboard/marks';
$route['student/assignments'] = 'student/dashboard/assignments';
$route['student/submit_assignment/(:num)'] = 'student/dashboard/submit_assignment/$1';
$route['student/timetable'] = 'student/dashboard/timetable';

// Financial routes
$route['student/fees'] = 'student/dashboard/fees';
$route['student/fees/pay/(:num)'] = 'student/dashboard/pay_fee/$1';

// Library routes
$route['student/library'] = 'student/dashboard/library';
$route['student/library/issue/(:num)'] = 'student/dashboard/issue_book/$1';

// Notice routes
$route['student/notices'] = 'student/dashboard/notices';
$route['student/notice/(:num)'] = 'student/dashboard/view_notice/$1';

// Settings
$route['student/settings'] = 'student/dashboard/settings';