<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login'); 
$routes->get('/login', 'AuthController::login');
$routes->post('/auth/loginProcess', 'AuthController::loginProcess');
$routes->get('/account', 'AuthController::account');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/dashboard', 'DashboardController::index', ['filter' => 'roleCheck']); 
$routes->get('/user', 'UserController::index', ['filter' => 'roleCheck:user']); 
$routes->get('/user/search', 'UserController::search', ['filter' => 'roleCheck:user']); 

$routes->get('/fwaktukerj', 'ShiftkerjaController::index');
$routes->get('create_fwaktukerj', 'ShiftkerjaController::create'); 
$routes->post('fwaktukerj_store', 'ShiftkerjaController::store'); 
$routes->get('edit_fwaktukerj/(:segment)', 'ShiftkerjaController::edit/$1'); 
$routes->post('update_fwaktukerj/(:segment)', 'ShiftkerjaController::update/$1'); 
$routes->post('delete_fwaktukerj/(:segment)', 'ShiftkerjaController::delete/$1'); 
$routes->get('/search', 'ShiftkerjaController::search');
//CUTI
$routes->get('/tblijin', 'CutiController::index');
$routes->get('create_tblijin', 'CutiController::create');
$routes->post('tblijin_store', 'CutiController::store');
$routes->get('edit_tblijin/(:segment)', 'CutiController::edit/$1');
$routes->post('tblijin_update/(:segment)', 'CutiController::update/$1');
$routes->post('delete_tblijin/(:segment)', 'CutiController::delete/$1');
$routes->get('/search', 'CutiController::search');
//STATUS PEGAWAI
$routes->get('/hc_statuspegawai', 'StatuspegawaiController::index');
$routes->get('create_hc_statuspegawai', 'StatuspegawaiController::create');
$routes->post('hc_statuspegawai_store', 'StatuspegawaiController::store'); 
$routes->get('edit_hc_statuspegawai/(:segment)', 'StatuspegawaiController::edit/$1'); 
$routes->post('hc_statuspegawai_update/(:segment)', 'StatuspegawaiController::update/$1');
$routes->post('delete_hc_statuspegawai/(:segment)', 'StatuspegawaiController::delete/$1');
$routes->get('/search', 'StatuspegawaiController::search'); 
//TINGKAT JABATAN
$routes->get('/hc_tingkat_jabatan', 'TingkatjabatanController::index');
$routes->get('/create_hc_tingkat_jabatan', 'TingkatjabatanController::create'); 
$routes->post('/hc_tingkat_jabatan/store', 'TingkatjabatanController::store'); 
$routes->get('edit_hc_tingkat_jabatan/(:segment)', 'TingkatjabatanController::edit/$1'); 
$routes->post('hc_tingkat_jabatan_update/(:segment)', 'TingkatjabatanController::update/$1'); 
$routes->post('delete_hc_tingkat_jabatan/(:segment)', 'TingkatjabatanController::delete/$1'); 
$routes->get('/search', 'TingkatjabatanController::search');
//JABATAN
$routes->get('jobtitle', 'JabatanController::index');
$routes->get('view_jobtitle/(:segment)', 'JabatanController::view/$1');
$routes->get('/create_jobtitle', 'JabatanController::create'); 
$routes->post('/jobtitle/store', 'jabatanController::store'); 
$routes->get('edit_jobtitle/(:segment)', 'JabatanController::edit/$1'); 
$routes->post('jobtitle_update/(:segment)', 'JabatanController::update/$1'); 
$routes->post('delete_jobtitle/(:segment)', 'JabatanController::delete/$1');
$routes->get('/search', 'JabatanController::search');
//UNIT KERJA
$routes->get('kdtkerj', 'UnitkerjaController::index');
$routes->get('view_kdtkerj/(:segment)', 'UnitkerjaController::view/$1');
$routes->get('/create_kdtkerj', 'UnitkerjaController::create'); 
$routes->post('/kdtkerj/store', 'UnitkerjaController::store'); 
$routes->get('edit_kdtkerj/(:segment)', 'UnitkerjaController::edit/$1'); 
$routes->post('kdtkerj_update/(:segment)', 'UnitkerjaController::update/$1'); 
$routes->post('delete_kdtkerj/(:segment)', 'UnitkerjaController::delete/$1');
$routes->get('/search', 'UnitkerjaController::search');
//KALENDER
$routes->get('fharilibur', 'KalenderController::index');
$routes->post('fharilibur/uploadExcel', 'KalenderController::uploadExcel');
$routes->get('fharilibur/search', 'KalenderController::search');
$routes->get('edit_fharilibur/(:segment)', 'KalenderController::edit/$1');
$routes->post('fharilibur/update/(:segment)', 'KalenderController::update/$1');
$routes->get('kalendercontroller/testlog', 'KalenderController::testLog');
//PERSON
$routes->get('person', 'PersonController::index');
$routes->get('view_person/(:segment)', 'PersonController::view/$1');
$routes->get('/view_person', 'PersonController::viewLoggedIn');
$routes->get('/create_person', 'PersonController::create'); 
$routes->post('/person/store', 'PersonController::store'); 
$routes->get('edit_person/(:segment)', 'PersonController::edit/$1'); 
$routes->post('person_update/(:segment)', 'PersonController::update/$1'); 
$routes->post('delete_person/(:segment)', 'PersonController::delete/$1');
$routes->get('/search', 'PersonController::search');
//APPROVAL
$routes->post('/approval/ajukan', 'ApprovalController::ajukan');
$routes->get('/pengajuan_cuti', 'ApprovalController::formPengajuan');
$routes->get('/approval', 'ApprovalController::index');
$routes->post('/approval/setujui/(:num)', 'ApprovalController::setujui/$1');
$routes->post('/approval/tolak/(:num)', 'ApprovalController::tolak/$1');
$routes->get('/status_cuti', 'ApprovalController::statusCuti');
$routes->get('/dashboard', 'DashboardController::index');
