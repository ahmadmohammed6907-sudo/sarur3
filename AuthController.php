<?php

namespace App\Controllers;

use App\Models\User;

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!\App\Helpers\Csrf::verify($_POST['csrf_token'] ?? '')) {
                $_SESSION['error'] = "خطأ في الجلسة (CSRF)";
                header('Location: /login');
                exit;
            }

            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['user_type'];
                header('Location: /dashboard');
                exit;
            } else {
                $_SESSION['error'] = "Invalid credentials";
                header('Location: /login');
                exit;
            }
        }
        // Render login view (To be implemented)
        include 'login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!\App\Helpers\Csrf::verify($_POST['csrf_token'] ?? '')) {
                die("CSRF Token Invalid");
            }

            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $fullName = strip_tags($_POST['full_name']);
            $password = $_POST['password'];
            $userType = $_POST['user_type'] ?? 'client';

            // Security: Prevent registering as admin
            if ($userType === 'admin') {
                $userType = 'client';
            }

            if (!$email || strlen($password) < 6) {
                $_SESSION['error'] = "بيانات غير صالحة";
                header('Location: /register');
                exit;
            }

            $data = [
                'id' => bin2hex(random_bytes(18)),
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT),
                'full_name' => $fullName,
                'user_type' => $userType
            ];

            if ($this->userModel->create($data)) {
                header('Location: /login');
                exit;
            }
        }
        include 'register.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
