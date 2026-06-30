<?php

namespace App\Controllers;

class DashboardController {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $role = $_SESSION['user_role'] ?? 'client';
        
        if ($role === 'admin') {
            return $this->admin();
        }

        include 'index.php';
    }

    public function admin() {
        if ($_SESSION['user_role'] !== 'admin') {
            header('Location: /dashboard');
            exit;
        }
        include 'admin.php';
    }
}
