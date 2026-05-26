<?php
// Tejasvi Kathrani 2086 FA1
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/MenuModel.php';
require_once __DIR__ . '/../models/FeedbackModel.php';

class AdminController {
    private $userModel;
    private $menuModel;
    private $feedbackModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->menuModel = new MenuModel();
        $this->feedbackModel = new FeedbackModel();
    }

    public function dashboard() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: /hostel_feedback/views/auth/login.php');
            exit;
        }
        $totalUsers = count($this->userModel->getAllUsers());
        $totalFeedback = count($this->feedbackModel->getAllFeedback());
        include __DIR__ . '/../views/admin/dashboard.php';
    }

   public function menuManagement() {
    $message = $error = "";

    // 🟢 ADD NEW MENU ITEM
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
        $day = $_POST['day'];
        $meal_type = $_POST['meal_type'];
        $item_name = $_POST['item_name'];
        $description = $_POST['description'];

        // ⭐ CHECK DUPLICATE MENU
        if ($this->menuModel->existsMenu($day, $meal_type)) {
            $error = "Menu for this day and meal type already exists!";
        } else {
            if ($this->menuModel->createMenu($day, $meal_type, $item_name, $description)) {
                $message = "Menu added successfully!";
            } else {
                $error = "Failed to add menu.";
            }
        }
    }

    // 🟡 UPDATE MENU ITEM
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
        $id = $_POST['id'];
        $item_name = $_POST['item_name'];
        $description = $_POST['description'];

        if ($this->menuModel->updateMenu($id, $item_name, $description)) {
            $message = "Menu updated successfully!";
        } else {
            $error = "Failed to update menu.";
        }
    }

    // 🔴 DELETE MENU ITEM
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
        $id = $_POST['id'];

        if ($this->menuModel->deleteMenu($id)) {
            $message = "Menu deleted successfully!";
        } else {
            $error = "Failed to delete menu.";
        }
    }

    // 📌 FETCH ALL MENUS
    $menus = $this->menuModel->getMenus();

    include __DIR__ . '/../views/admin/menu_management.php';
}


    public function feedbackManagement() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: /hostel_feedback/views/auth/login.php');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
            $id = (int)$_POST['id'];
            if ($this->feedbackModel->deleteFeedback($id)) {
                $message = "Feedback deleted!";
            } else {
                $error = "Failed to delete feedback.";
            }
        }
        $feedbacks = $this->feedbackModel->getAllFeedback();
        require '../views/admin/feedback_management.php';
    }

     public function studentManagement() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header('Location: /hostel_feedback/views/auth/login.php');
            exit;
        }

        $editUser = null;

        // 🟢 Load edit form
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
            $id = (int)$_POST['id'];
            $editUser = $this->userModel->getUserById($id);
        }

        // 🟡 Save updated student
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_update'])) {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $role = $_POST['role'];

            if ($this->userModel->updateUser($id, $name, $email, $role)) {
                echo "<script>alert('Student updated successfully!'); window.location.href='/hostel_feedback/public/admin/students';</script>";
                exit;
            } else {
                echo "<script>alert('Failed to update student');</script>";
            }
        }

        // 🔴 Delete student
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
            $id = (int)$_POST['id'];

            if ($this->userModel->deleteUser($id)) {
                echo "<script>alert('Student removed!'); window.location.href='/hostel_feedback/public/admin/students';</script>";
                exit;
            }
        }

        // 📌 Fetch all students
        $users = $this->userModel->getAllUsers();

        include __DIR__ . '/../views/admin/student_management.php';
    }

}

// ✅ This must be OUTSIDE the class
// if (isset($_GET['action'])) {
//     $controller = new AdminController();

//     switch ($_GET['action']) {
//         case 'menu':
//             $controller->menuManagement();
//             break;
//         case 'feedback':
//             $controller->feedbackManagement();
//             break;
//         case 'students':
//             $controller->studentManagement();
//             break;
//         case 'dashboard':
//         default:
//             $controller->dashboard();
//             break;
//     }
// }
?>
