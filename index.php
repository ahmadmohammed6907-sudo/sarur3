<?php

// Basic flat autoloader (since composer autoload might fail in flat structure without subdirs)
if (file_exists('autoload.php')) {
    require_once 'autoload.php';
}

// Manually include necessary files that were in subdirectories
require_once 'database.php';
require_once 'Csrf.php';
require_once 'User.php';
require_once 'Project.php';
require_once 'Proposal.php';
require_once 'AuthController.php';
require_once 'DashboardController.php';
require_once 'ProjectController.php';
require_once 'ProposalController.php';

use Dotenv\Dotenv;

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->safeLoad();
}

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Simple Router
if (class_exists('AltoRouter')) {
    $router = new AltoRouter();

    // Define routes directly (to avoid path issues with web.php)
    $router->map('GET', '/', function() {
        include 'home.php';
    }, 'home');

    $router->map('GET|POST', '/login', [new \App\Controllers\AuthController(), 'login'], 'login');
    $router->map('GET|POST', '/register', [new \App\Controllers\AuthController(), 'register'], 'register');
    $router->map('GET', '/logout', [new \App\Controllers\AuthController(), 'logout'], 'logout');
    $router->map('GET', '/dashboard', [new \App\Controllers\DashboardController(), 'index'], 'dashboard');
    $router->map('GET', '/projects', [new \App\Controllers\ProjectController(), 'index'], 'projects_index');
    $router->map('GET', '/projects/[*:id]', [new \App\Controllers\ProjectController(), 'show'], 'projects_show');
    $router->map('POST', '/proposals/submit', [new \App\Controllers\ProposalController(), 'submit'], 'proposals_submit');

    // Match current request
    $match = $router->match();

    if ($match) {
        $target = $match['target'];
        if (is_array($target) && is_object($target[0])) {
            call_user_func_array([$target[0], $target[1]], $match['params']);
        } elseif (is_callable($target)) {
            call_user_func_array($target, $match['params']);
        }
    } else {
        header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
        echo "404 - Page Not Found (Flat Structure)";
    }
} else {
    echo "Error: AltoRouter not found. Make sure vendor files are correctly included.";
}
