<?php

session_start();
require_once '../config/database.php';
include_once __DIR__ . '/../public/layouts/header.php';

// Simple routing (custom MVC)
$request = $_SERVER['REQUEST_URI'];
$base_path = '/hostel_feedback/public/';  // Adjust if your path differs (e.g., on a server)
$request = str_replace($base_path, '', $request);


if ($request == '' || $request == 'login') {
    require '../controllers/AuthController.php';
    $controller = new AuthController();
    $controller->login();
} elseif ($request == 'register') {
    require '../controllers/AuthController.php';
    $controller = new AuthController();
    $controller->register();
// } elseif ($request == 'forgot_password') {
//     require '../controllers/AuthController.php';
//     $controller = new AuthController();
//     $controller->forgotPassword();
// } elseif ($request == 'change_password') {
//     require '../controllers/AuthController.php';
//     $controller = new AuthController();
//     $controller->changePassword();
} elseif ($request == 'logout') {
    require '../controllers/AuthController.php';
    $controller = new AuthController();
    $controller->logout();
} elseif ($request == 'student/dashboard') {
    require '../controllers/StudentController.php';
    $controller = new StudentController();
    $controller->dashboard();
} elseif ($request == 'student/menu') {
    require '../controllers/StudentController.php';
    $controller = new StudentController();
    $controller->getAllMenus();
} elseif ($request == 'student/feedback') {
    require '../controllers/StudentController.php';
    $controller = new StudentController();
    $controller->feedback();
} elseif ($request == 'student/feedback_history') {
    require '../controllers/StudentController.php';
    $controller = new StudentController();
    $controller->feedbackHistory();
} elseif ($request == 'admin/dashboard') {
    require '../controllers/AdminController.php';
    $controller = new AdminController();
    $controller->dashboard();
} elseif ($request == 'admin/menu_management') {
    require '../controllers/AdminController.php';
    $controller = new AdminController();
    $controller->menuManagement();
} elseif ($request == 'admin/feedback_management') {
    require '../controllers/AdminController.php';
    $controller = new AdminController();
    $controller->feedbackManagement();
} elseif ($request == 'admin/student_management') {
    require '../controllers/AdminController.php';
    $controller = new AdminController();
    $controller->studentManagement();
} else {
    echo "404 - Page not found";
}
?>