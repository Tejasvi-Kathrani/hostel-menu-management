<?php

// Tejasvi Kathrani 2086 FA1
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tejasvi Kathrani 2086 FA1
require_once '../models/MenuModel.php';
require_once '../models/FeedbackModel.php';

class StudentController {

    private $menuModel;
    private $feedbackModel;

    public function __construct() {
        $this->menuModel = new MenuModel();
        $this->feedbackModel = new FeedbackModel();
    }

    // ------------------------------------------
    // 🟦 Student Dashboard (Today's Menu + My Feedback)
    // ------------------------------------------
    public function dashboard() {

        // Must be logged in and student role
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
            header("Location: /hostel_feedback/views/auth/login.php");
            exit;
        }

        $todayMenu = $this->menuModel->getTodayMenu();
        $user_id = $_SESSION['user_id'];
        $feedbackHistory = $this->feedbackModel->getFeedbackByUser($user_id);

        include '../views/student/dashboard.php';
    }

    // ------------------------------------------
    // 🟦 View All Menus
    // ------------------------------------------
    public function getAllMenus() {

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
            header("Location: /hostel_feedback/views/auth/login.php");
            exit;
        }

        $menus = $this->menuModel->getMenus();
        include '../views/student/menu.php';
    }

    // ------------------------------------------
    // 🟦 Add Feedback
    // ------------------------------------------
    public function feedback() {

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
            header("Location: /hostel_feedback/views/auth/login.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $menu_id = $_POST['menu_id'];
            $rating = $_POST['rating'];
            $comment = $_POST['comment'];
            $user_id = $_SESSION['user_id'];

            $this->feedbackModel->addFeedback($user_id, $menu_id, $rating, $comment);

            echo "<script>alert('Feedback submitted successfully!'); 
            window.location.href='/hostel_feedback/public/student/dashboard';</script>";
            exit;
        }

        // Load menu list for dropdown
        $menus = $this->menuModel->getMenus();
        include '../views/student/feedback.php';
    }

    // ------------------------------------------
    // 🟦 Student Feedback History
    // ------------------------------------------
    public function feedbackHistory() {

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
            header("Location: /hostel_feedback/views/auth/login.php");
            exit;
        }

        // Shows all feedback of the student (or all if intended)
        $feedbackHistory = $this->feedbackModel->getAllFeedback();

        include '../views/student/feedback_history.php';
    }
}

?>
