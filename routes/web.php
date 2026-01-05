<?php

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\AgentController;

global $router;

// Auth Routes
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/', [AuthController::class, 'login']);

// Admin Routes
$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
$router->get('/admin/agents', [AdminController::class, 'indexAgents']);
$router->get('/admin/agents/create', [AdminController::class, 'createAgent']);
$router->post('/admin/agents/store', [AdminController::class, 'storeAgent']);

$router->get('/admin/sites', [AdminController::class, 'indexSites']);
$router->get('/admin/sites/create', [AdminController::class, 'createSite']);
$router->post('/admin/sites/store', [AdminController::class, 'storeSite']);

$router->get('/admin/assignments', [AdminController::class, 'assignments']);
$router->get('/admin/assignments/create', [AdminController::class, 'createAssignment']);
$router->post('/admin/assignments/store', [AdminController::class, 'storeAssignment']);

// Agent Routes
$router->get('/agent/dashboard', [AgentController::class, 'dashboard']);
$router->post('/agent/check-in', [AgentController::class, 'checkIn']);
$router->post('/agent/check-out', [AgentController::class, 'checkOut']);

