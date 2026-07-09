<?php
require_once __DIR__ . '/config/config.php';

$page = $_GET['page'] ?? 'hub';
$action = $_GET['action'] ?? 'index';

try {
    switch ($page) {
        case 'auth':
            $controller = new AuthController();
            break;
        case 'challenge':
            $controller = new ChallengeController();
            break;
        case 'profile':
            $controller = new ProfileController();
            break;
        case 'lab':
            $controller = new LabController();
            break;
        case 'admin':
            $controller = new AdminController();
            break;
        case 'hub':
        default:
            $controller = new HomeController();
            break;
    }

    if (!method_exists($controller, $action)) {
        http_response_code(404);
        echo '404 - Action not found';
        exit;
    }

    $controller->$action();
} catch (Throwable $e) {
    http_response_code(500);
    $message = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Something went wrong.';
    echo '<h1>Server Error</h1><p>' . e($message) . '</p>';
}
