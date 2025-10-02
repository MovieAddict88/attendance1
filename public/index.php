<?php

// Front-controller for the entire application
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

// --- Configuration and Error Handling ---
$config_file = __DIR__ . '/../config/config.php';

if (!file_exists($config_file)) {
    die("Configuration file not found. Please <a href='../install.php'>run the installer</a>.");
}

require_once $config_file;

// --- Routing ---
$router = new Router();

// --- Public Routes ---
$router->add('login', 'AuthController', 'authenticate');
$router->add('logout', 'AuthController', 'logout');

// --- Protected Admin Routes ---
$router->add('admin/dashboard', 'DashboardController', 'index');

// Student Routes
$router->add('admin/students', 'StudentsController', 'index');
$router->add('admin/students/create', 'StudentsController', 'create');
$router->add('admin/students/store', 'StudentsController', 'store');
$router->add('admin/students/edit', 'StudentsController', 'edit');
$router->add('admin/students/update', 'StudentsController', 'update');
$router->add('admin/students/delete', 'StudentsController', 'delete');
$router->add('admin/students/qrcode', 'StudentsController', 'qrcode');

// Class Routes
$router->add('admin/classes', 'ClassesController', 'index');
$router->add('admin/classes/create', 'ClassesController', 'create');
$router->add('admin/classes/store', 'ClassesController', 'store');
$router->add('admin/classes/edit', 'ClassesController', 'edit');
$router->add('admin/classes/update', 'ClassesController', 'update');
$router->add('admin/classes/delete', 'ClassesController', 'delete');

// Teacher Routes (Placeholder)
$router->add('admin/teachers', 'TeachersController', 'index');

// Attendance Routes
$router->add('admin/attendance', 'AttendanceController', 'index');
$router->add('admin/attendance/take', 'AttendanceController', 'take');
$router->add('admin/attendance/save', 'AttendanceController', 'save');

// Report Routes
$router->add('admin/reports', 'ReportsController', 'index');

// --- Dispatch the request ---
$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// If the app is in a subdirectory, adjust this.
if (strpos($uri, 'public') === 0) {
   $uri = substr($uri, strlen('public/'));
}
$uri = trim($uri, '/');

// --- Security Check for Admin Routes ---
$is_admin_route = strpos($uri, 'admin/') === 0;

if ($is_admin_route && !isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to login page
    header('Location: /login');
    exit;
}

// Default route handling
if (empty($uri)) {
    if (isset($_SESSION['user_id'])) {
        $uri = 'admin/dashboard';
    } else {
        $uri = 'login';
    }
}

// Special case for the root /login route
if ($uri === 'login' && !isset($_SESSION['user_id'])) {
    $authController = new \App\Controllers\AuthController();
    $authController->index();
    exit;
}

$router->dispatch($uri);