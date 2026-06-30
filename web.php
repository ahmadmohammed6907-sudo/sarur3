<?php

/** @var AltoRouter $router */

$router->map('GET', '/', function() {
    include '../app/views/home.php';
}, 'home');

$router->map('GET|POST', '/login', [new \App\Controllers\AuthController(), 'login'], 'login');
$router->map('GET|POST', '/register', [new \App\Controllers\AuthController(), 'register'], 'register');
$router->map('GET', '/logout', [new \App\Controllers\AuthController(), 'logout'], 'logout');
$router->map('GET', '/dashboard', [new \App\Controllers\DashboardController(), 'index'], 'dashboard');
$router->map('GET', '/projects', [new \App\Controllers\ProjectController(), 'index'], 'projects_index');
$router->map('GET', '/projects/[*:id]', [new \App\Controllers\ProjectController(), 'show'], 'projects_show');
$router->map('POST', '/proposals/submit', [new \App\Controllers\ProposalController(), 'submit'], 'proposals_submit');
