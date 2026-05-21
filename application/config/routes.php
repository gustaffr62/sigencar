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
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

// Auth Routes
$route['login'] = 'auth/login';
$route['login/authenticate'] = 'auth/authenticate';
$route['logout'] = 'auth/logout';

// FKTP Routes
$route['fktp'] = 'fktp/index';
$route['fktp/create'] = 'fktp/create';
$route['fktp/store'] = 'fktp/store';
$route['fktp/edit/(:num)'] = 'fktp/edit/$1';
$route['fktp/update/(:num)'] = 'fktp/update/$1';
$route['fktp/delete/(:num)'] = 'fktp/delete/$1';
$route['fktp/get-kepala/(:num)'] = 'fktp/get_kepala/$1';

// Berita Acara Routes
$route['berita-acara'] = 'beritaacara/index';
$route['berita-acara/generate'] = 'beritaacara/generate';
$route['berita-acara/preview'] = 'beritaacara/preview';
$route['berita-acara/download'] = 'beritaacara/download';
$route['berita-acara/template'] = 'beritaacara/template';
$route['berita-acara/upload-template'] = 'beritaacara/upload_template';

// Serah Terima Routes
$route['serah-terima'] = 'serahterima/index';
$route['serah-terima/generate'] = 'serahterima/generate';
$route['serah-terima/preview'] = 'serahterima/preview';
$route['serah-terima/download'] = 'serahterima/download';

// Klaim Alkes Routes
$route['klaim-alkes'] = 'klaimalkes/index';
$route['klaim-alkes/generate'] = 'klaimalkes/generate';
$route['klaim-alkes/preview'] = 'klaimalkes/preview';
$route['klaim-alkes/download'] = 'klaimalkes/download';

