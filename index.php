<?php
/**
 * Vyabari / Kuri Management System
 * Main Entry Point
 */

session_start();

// Load configuration
$dbConfig = require __DIR__ . '/config/database.php';
$appConfig = require __DIR__ . '/config/app.php';

date_default_timezone_set($appConfig['timezone']);

// Autoload helpers
require_once __DIR__ . '/helpers/Database.php';
require_once __DIR__ . '/helpers/Auth.php';
require_once __DIR__ . '/helpers/Router.php';
require_once __DIR__ . '/helpers/View.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/helpers/Response.php';
require_once __DIR__ . '/helpers/CSRF.php';

// Initialize database
Database::init($dbConfig);

// Initialize CSRF protection
CSRF::init();

// Parse route
$route = isset($_GET['route']) ? trim($_GET['route'], '/') : '';
$method = $_SERVER['REQUEST_METHOD'];

// API routes
if (strpos($route, 'api/') === 0) {
    header('Content-Type: application/json');
    require_once __DIR__ . '/api/router.php';
    exit;
}

// Web routes
$router = new Router();

// Auth routes
$router->get('', 'AuthController@loginPage');
$router->get('login', 'AuthController@loginPage');
$router->post('login', 'AuthController@login');
$router->get('logout', 'AuthController@logout');

// Admin routes
$router->get('admin', 'AdminController@dashboard');
$router->get('admin/dashboard', 'AdminController@dashboard');

// Admin - User Management
$router->get('admin/users', 'UserController@index');
$router->get('admin/users/create', 'UserController@create');
$router->post('admin/users/store', 'UserController@store');
$router->get('admin/users/edit/{id}', 'UserController@edit');
$router->post('admin/users/update/{id}', 'UserController@update');
$router->post('admin/users/delete/{id}', 'UserController@delete');

// Admin - Kuri Management
$router->get('admin/kuri', 'KuriController@index');
$router->get('admin/kuri/create', 'KuriController@create');
$router->post('admin/kuri/store', 'KuriController@store');
$router->get('admin/kuri/view/{id}', 'KuriController@view');
$router->get('admin/kuri/edit/{id}', 'KuriController@edit');
$router->post('admin/kuri/update/{id}', 'KuriController@update');
$router->get('admin/kuri/members/{id}', 'KuriController@members');
$router->post('admin/kuri/add-member', 'KuriController@addMember');
$router->post('admin/kuri/remove-member', 'KuriController@removeMember');

// Admin - Kuri Draw / Auction
$router->get('admin/kuri/draw/{id}', 'KuriDrawController@index');
$router->post('admin/kuri/draw/conduct', 'KuriDrawController@conduct');

// Admin - Payments
$router->get('admin/payments', 'PaymentController@index');
$router->get('admin/payments/collect/{id}', 'PaymentController@collect');
$router->post('admin/payments/store', 'PaymentController@store');
$router->get('admin/payments/dues', 'PaymentController@dues');
$router->post('admin/payments/refund', 'PaymentController@refund');

// Admin - Meetings
$router->get('admin/meetings', 'MeetingController@index');
$router->get('admin/meetings/create', 'MeetingController@create');
$router->post('admin/meetings/store', 'MeetingController@store');
$router->post('admin/meetings/delete/{id}', 'MeetingController@delete');

// Admin - Announcements
$router->get('admin/announcements', 'AnnouncementController@index');
$router->get('admin/announcements/create', 'AnnouncementController@create');
$router->post('admin/announcements/store', 'AnnouncementController@store');
$router->post('admin/announcements/delete/{id}', 'AnnouncementController@delete');

// Admin - Accounting
$router->get('admin/accounts', 'AccountController@index');
$router->get('admin/accounts/create', 'AccountController@create');
$router->post('admin/accounts/store', 'AccountController@store');
$router->get('admin/ledger', 'AccountController@ledger');
$router->get('admin/ledger/{id}', 'AccountController@ledgerDetail');
$router->get('admin/journal', 'AccountController@journal');
$router->post('admin/journal/store', 'AccountController@journalStore');

// Admin - Reports
$router->get('admin/reports', 'ReportController@index');
$router->get('admin/reports/daily', 'ReportController@daily');
$router->get('admin/reports/monthly', 'ReportController@monthly');
$router->get('admin/reports/profit-loss', 'ReportController@profitLoss');
$router->get('admin/reports/kuri/{id}', 'ReportController@kuriReport');
$router->get('admin/reports/export/{type}', 'ReportController@export');

// Admin - Notifications
$router->get('admin/notifications', 'NotificationController@index');
$router->post('admin/notifications/send-reminder', 'NotificationController@sendReminder');

// User (Mobile) routes
$router->get('user', 'UserPanelController@dashboard');
$router->get('user/dashboard', 'UserPanelController@dashboard');
$router->get('user/profile', 'UserPanelController@profile');
$router->post('user/profile/update', 'UserPanelController@updateProfile');
$router->get('user/kuri', 'UserPanelController@myKuri');
$router->get('user/kuri/{id}', 'UserPanelController@kuriDetail');
$router->get('user/payments', 'UserPanelController@payments');
$router->get('user/pay/{id}', 'UserPanelController@payInstallment');
$router->post('user/pay/process', 'UserPanelController@processPayment');
$router->get('user/ledger', 'UserPanelController@ledger');
$router->get('user/notifications', 'UserPanelController@notifications');
$router->get('user/meetings', 'UserPanelController@meetings');
$router->get('user/announcements', 'UserPanelController@announcements');

// Dispatch
$router->dispatch($route, $method);
