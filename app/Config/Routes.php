<?php

namespace Config;

use CodeIgniter\Routing\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Auth
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->post('logout', 'AuthController::logout');   

// Protected routes
// ====== Protected routes (login required) ======
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->addRedirect('/', '/dashboard');

    // Route kamu yang sudah ada untuk /dashboard
    $routes->get('/dashboard', 'Home::index');

    // ===== Attendance =====
    $routes->get('attendance', 'AttendanceController::index');
    $routes->post('attendance/session', 'AttendanceController::createOrGetSession');
    $routes->post('attendance/save', 'AttendanceController::saveRecord');
    $routes->post('attendance/note', 'AttendanceController::saveNote');
    $routes->get('attendance/note/preview', 'AttendanceController::getNote'); // ?session_id=&student_id=
    $routes->get('attendance/file/(:num)', 'AttendanceController::downloadNoteFile/$1'); // unduh bukti I/S

    // ===== Classes (pakai modal + AJAX) =====
    $routes->get('classes', 'ClassesController::index');
    $routes->post('classes/ajax-store', 'ClassesController::ajaxStore');
    $routes->post('classes/(:num)/ajax-update', 'ClassesController::ajaxUpdate/$1');
    $routes->get('classes/(:num)/delete', 'ClassesController::delete/$1');
    $routes->get('classes/partial', 'ClassesController::partial');

    // ===== Subjects / Mapel (pakai modal + AJAX) =====
    $routes->get('subjects', 'SubjectsController::index');
    $routes->post('subjects/ajax-store', 'SubjectsController::ajaxStore');
    $routes->post('subjects/(:num)/ajax-update', 'SubjectsController::ajaxUpdate/$1');
    $routes->get('subjects/(:num)/delete', 'SubjectsController::delete/$1');

    // ===== Students (halaman biasa + CSV) =====
    $routes->get('students', 'StudentsController::index');       // halaman + partial
    $routes->post('students/store', 'StudentsController::store'); // simpan dari modal
    $routes->get('students/export', 'StudentsController::exportCsv');
    $routes->post('students/import', 'StudentsController::importCsv');
    $routes->get('students/template', 'StudentsController::downloadTemplate'); // kalau masih pakai
    $routes->post('students/(:num)/update', 'StudentsController::update/$1');     // update
    $routes->match(['post', 'get'], 'students/(:num)/delete', 'StudentsController::delete/$1'); // delete (izin GET/POST)

    // ===== Reports =====
    $routes->get('reports', 'ReportsController::index');
    $routes->get('reports/export', 'ReportsController::exportCsv');
    $routes->get('reports/export-pdf', 'ReportsController::exportPdf');


    // ===== Settings =====
    $routes->get('settings', 'SettingsController::index');
    $routes->post('settings/save', 'SettingsController::save');

    // Tahun ajaran
    $routes->get('settings/year', 'SettingsController::year');
    $routes->post('settings/year/save', 'SettingsController::saveYear');
    $routes->post('settings/year/activate/(:num)', 'SettingsController::activateYear/$1');
    $routes->post('settings/year/copy-classes', 'SettingsController::copyClasses');

    
});
