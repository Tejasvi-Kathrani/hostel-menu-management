
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';
require_once __DIR__ . '/../models/UserModel.php';
class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // public function login() {
    //     if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //         $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    //         $password = $_POST['password'];
    //         $user = $this->userModel->getUserByEmail($email);
    //         if ($user && $password === $user['password']) {  // Plain text comparison
    //             $_SESSION['user_id'] = $user['id'];
    //             $_SESSION['role'] = $user['role'];
    //             header('Location: ' . ($user['role'] == 'admin' ? '/hostel_feedback/views/admin/dashboard.php' : '/hostel_feedback/views/student/dashboard.php'));
    //             exit;
    //         } else {
    //             $error = "Invalid credentials";
    //         }
    //     }
    //     require '../views/auth/login.php';
    // }
    public function login() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        $user = $this->userModel->getUserByEmail($email);

        if ($user && $password === $user['password']) {  // plain text comparison
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // ✅ Redirect through router instead of directly to .php files
            if ($user['role'] === 'admin') {
                header('Location: /hostel_feedback/public/admin/dashboard');
            } else {
                header('Location: /hostel_feedback/public/student/dashboard');
            }
            exit;
        } else {
            $error = "Invalid credentials";
        }
    }

    require '../views/auth/login.php';
}


public function register() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $confirmPassword = trim($_POST['confirm_password']);

        if ($password !== $confirmPassword) {
            $error = "Passwords do not match.";
            include '../views/auth/register.php';
            return;
        }

        try {
            $this->userModel->createUser($name, $email, $password);
            $success = "✅ Registered successfully! You can now login.";
            include '../views/auth/login.php'; // Show login page with success message
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Email already exists. Please use a different one.";
            } else {
                $error = "Registration failed. Please try again.";
            }
            include '../views/auth/register.php';
        }
    } else {
        include '../views/auth/register.php';
    }
}



    // ✅ Forgot Password (Step 1)
    public function forgotPassword() {
        $error = $success = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $user = $this->userModel->getUserByEmail($email);
            if ($user) {
                // store user ID for reset
                $_SESSION['reset_user_id'] = $user['id'];
                $_SESSION['reset_email'] = $user['email'];
                header("Location: /hostel_feedback/controllers/AuthController.php?action=change");
                exit;
            } else {
                $error = "No account found with this email.";
            }
        }
        include __DIR__ . '/../views/auth/forgot_password.php';
    }

    // ✅ Change Password (Step 2)
    public function changePassword() {
        $error = $success = "";

        // User must come from Forgot Password first
        if (!isset($_SESSION['reset_user_id'])) {
            header("Location: /hostel_feedback/controllers/AuthController.php?action=forgot");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if ($new_password !== $confirm_password) {
                $error = "Passwords do not match!";
            } else {
                if ($this->userModel->updatePassword($_SESSION['reset_user_id'], $new_password)) {
                    $success = "Password updated successfully! You can now login.";
                    unset($_SESSION['reset_user_id']);
                    unset($_SESSION['reset_email']);
                } else {
                    $error = "Failed to update password.";
                }
            }
        }
        include __DIR__ . '/../views/auth/change_password.php';
    }
         
    public function logout() {
        session_destroy();
        header('Location: /hostel_feedback/views/auth/login.php');
        exit;
    }
}

?>