<?php
use App\Controllers\{AuthController, DashboardController, TaskController};

$router->get('/',               [DashboardController::class, 'index']);
$router->get('/dashboard',      [DashboardController::class, 'index']);

$router->get('/login',          [AuthController::class, 'showLogin']);
$router->post('/login',         [AuthController::class, 'login']);
$router->get('/register',       [AuthController::class, 'showRegister']);
$router->post('/register',      [AuthController::class, 'register']);
$router->get('/logout',         [AuthController::class, 'logout']);

$router->get('/tasks/create',   [TaskController::class, 'create']);
$router->post('/tasks/store',   [TaskController::class, 'store']);
$router->get('/tasks/edit',     [TaskController::class, 'edit']);
$router->post('/tasks/update',  [TaskController::class, 'update']);
$router->post('/tasks/toggle',  [TaskController::class, 'toggle']);
$router->post('/tasks/delete',  [TaskController::class, 'destroy']);
