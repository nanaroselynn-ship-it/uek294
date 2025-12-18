<?php
// Start session for login handling
session_start();

// Show errors (development only)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Define base path of the project
define('BASE_PATH', dirname(__DIR__));

// Load controller classes
require_once BASE_PATH . '/app/controllers/AuthController.php';
require_once BASE_PATH . '/app/controllers/ProductController.php';
require_once BASE_PATH . '/app/controllers/CategoryController.php';

// Read controller and action from URL
$controller = $_GET['controller'] ?? 'products';
$action     = $_GET['action'] ?? 'index';

// Access control: user must be logged in
if (
    !isset($_SESSION['user']) &&
    $controller !== 'auth'
) {
    // Redirect to login page
    header('Location: ?controller=auth&action=login');
    exit;
}

// Simple routing: choose correct controller
switch ($controller) {
    case 'auth':
        $ctrl = new AuthController();
        break;

    case 'products':
        $ctrl = new ProductController();
        break;

    case 'categories':
        $ctrl = new CategoryController();
        break;

    default:
        // Controller not found
        die('Controller not found');
}

// Check if action exists in controller
if (!method_exists($ctrl, $action)) {
    die('Action not found');
}

// Execute the selected action
$ctrl->$action();