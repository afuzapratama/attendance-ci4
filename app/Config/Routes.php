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
$routes->get('logout', 'AuthController::logout');

// Protected routes
$routes->group('', ['filter' => 'auth'], static function($routes) {
    $routes->get('/', 'Home::index');

    // ===== Classes (pakai modal + AJAX) =====
    $routes->get('classes', 'ClassesController::index');
    $routes->post('classes/ajax-store', 'ClassesController::ajaxStore');
    $routes->post('classes/(:num)/ajax-update', 'ClassesController::ajaxUpdate/$1');
    $routes->get('classes/(:num)/delete', 'ClassesController::delete/$1');
    // (HAPUS/COMMENT route lama: create/store/edit/update)

    // ===== Subjects / Mapel (modal + AJAX) =====
    $routes->get('subjects', 'SubjectsController::index');
    $routes->post('subjects/ajax-store', 'SubjectsController::ajaxStore');
    $routes->post('subjects/(:num)/ajax-update', 'SubjectsController::ajaxUpdate/$1');
    $routes->get('subjects/(:num)/delete', 'SubjectsController::delete/$1');
    // (HAPUS/COMMENT subjects/store lama)

    // ===== Students (tetap halaman biasa + CSV) =====
    $routes->get('students', 'StudentsController::index');
    $routes->get('students/create', 'StudentsController::create');
    $routes->post('students/store', 'StudentsController::store');
    $routes->get('students/(:num)/edit', 'StudentsController::edit/$1');
    $routes->post('students/(:num)/update', 'StudentsController::update/$1');
    $routes->get('students/(:num)/delete', 'StudentsController::delete/$1');
    $routes->get('students/export', 'StudentsController::exportCsv');
    $routes->post('students/import', 'StudentsController::importCsv');

    // ===== Attendance =====
    $routes->get('attendance', 'AttendanceController::index');
    $routes->post('attendance/session', 'AttendanceController::createOrGetSession');
    $routes->post('attendance/save', 'AttendanceController::saveRecord');
    $routes->post('attendance/note', 'AttendanceController::saveNote');
    $routes->get('attendance/note/preview', 'AttendanceController::getNote'); // ?session_id=&student_id=
    $routes->get('attendance/file/(:num)', 'AttendanceController::downloadNoteFile/$1');

    // ===== Reports =====
    $routes->get('reports', 'ReportsController::index');
    $routes->get('reports/export', 'ReportsController::exportCsv');
    $routes->get('reports/export-pdf', 'ReportsController::exportPdf'); // perlu dompdf
});
