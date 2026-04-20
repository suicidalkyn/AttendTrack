<?php
session_start();

// Set consistent timezone for all time operations
date_default_timezone_set('UTC');  // Set to your server timezone (e.g., 'Asia/Manila' for Philippines)

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH',  ROOT_PATH . '/App');
define('BASE_URL',  '/attendance_system/MVC_PHP/public');

require_once APP_PATH . '/Config/Database.php';
require_once APP_PATH . '/Core/BaseModel.php';
require_once APP_PATH . '/Core/BaseController.php';
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Models/UserModel.php';
require_once APP_PATH . '/Models/EmployeeModel.php';
require_once APP_PATH . '/Models/AttendanceModel.php';
require_once APP_PATH . '/Models/LeaveRequestModel.php';
require_once APP_PATH . '/Models/AttendanceRequestModel.php';
require_once APP_PATH . '/Models/ShiftSettingModel.php';
require_once APP_PATH . '/Models/PendingRegistrationModel.php';

$router = new Router();

$router->get('/',                         'AuthController',      'showLogin');
$router->get('/login',                    'AuthController',      'showLogin');
$router->post('/login',                   'AuthController',      'login');
$router->get('/logout',                   'AuthController',      'logout');
$router->get('/register',                 'AuthController',      'showPublicRegister');
$router->post('/register',                'AuthController',      'publicRegister');
$router->get('/admin/create-user',        'AuthController',      'showRegister');
$router->post('/admin/create-user',       'AuthController',      'register');

$router->get('/dashboard',                'DashboardController', 'index');

$router->get('/profile',                  'ProfileController',   'index');
$router->get('/profile/attendance',       'ProfileController',   'attendance');
$router->get('/profile/edit',             'ProfileController',   'edit');
$router->post('/profile/update',          'ProfileController',   'updateProfile');
$router->post('/profile/change-password', 'ProfileController',   'changePassword');

$router->get('/attendance',               'AttendanceController','index');
$router->get('/attendance/create',        'AttendanceController','create');
$router->post('/attendance/store',        'AttendanceController','store');
$router->get('/attendance/edit/{id}',     'AttendanceController','edit');
$router->post('/attendance/update/{id}',  'AttendanceController','update');
$router->get('/attendance/delete/{id}',   'AttendanceController','delete');
$router->get('/attendance/employee/{id}', 'AttendanceController','employee');
$router->post('/attendance/record-present', 'AttendanceController','recordPresent');
$router->get('/attendance/time-in',       'AttendanceController','timeIn');
$router->get('/attendance/time-out',      'AttendanceController','timeOut');
$router->get('/attendance/server-time',   'AttendanceController','getServerTime');
$router->get('/attendance/debug-time-in', 'AttendanceController','debugTimeIn');

$router->get('/employee-attendance',      'EmployeeAttendanceController','index');
$router->get('/employee-attendance/server-time', 'EmployeeAttendanceController', 'getServerTime');
$router->post('/employee-attendance/set-shift-times', 'EmployeeAttendanceController','setShiftTimes');
$router->post('/employee-attendance/delete-shift-times', 'EmployeeAttendanceController','deleteShiftTimes');
$router->post('/employee-attendance/save', 'EmployeeAttendanceController','saveEmployeeAttendance');

$router->get('/registration-approvals',   'RegistrationApprovalController','index');
$router->get('/registration-approvals/approve/{id}', 'RegistrationApprovalController','approve');
$router->get('/registration-approvals/reject/{id}', 'RegistrationApprovalController','reject');

$router->get('/employees',                'EmployeeController',  'index');
$router->get('/employees/create',         'EmployeeController',  'create');
$router->post('/employees/store',         'EmployeeController',  'store');
$router->get('/employees/edit/{id}',      'EmployeeController',  'edit');
$router->post('/employees/update/{id}',   'EmployeeController',  'update');
$router->post('/employees/update-password/{id}', 'EmployeeController', 'updatePassword');
$router->get('/employees/delete/{id}',    'EmployeeController',  'delete');

$router->get('/departments',              'EmployeeController',  'departments');
$router->post('/departments/store',       'EmployeeController',  'storeDepartment');
$router->post('/departments/update/{id}', 'EmployeeController',  'updateDepartment');
$router->get('/departments/delete/{id}',  'EmployeeController',  'deleteDepartment');

$router->get('/reports/monthly',          'ReportController',    'monthly');

$router->get('/users',                    'ReportController',    'users');
$router->post('/users/update/{id}',       'ReportController',    'updateUser');
$router->get('/users/delete/{id}',        'ReportController',    'deleteUser');

$router->get('/requests',                 'LeaveRequestController', 'index');
$router->post('/requests/submit',         'LeaveRequestController', 'submit');
$router->post('/requests/approve/{id}',   'LeaveRequestController', 'approve');
$router->post('/requests/reject',         'LeaveRequestController', 'reject');

$router->get('/attendance-requests',                 'AttendanceRequestController', 'index');
$router->get('/attendance-requests/mark-present',    'AttendanceRequestController', 'markPresent');
$router->get('/attendance-requests/approve/{id}',    'AttendanceRequestController', 'approve');
$router->post('/attendance-requests/reject',         'AttendanceRequestController', 'reject');

$uri        = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$httpMethod = $_SERVER['REQUEST_METHOD'];
$router->dispatch($uri, $httpMethod);
