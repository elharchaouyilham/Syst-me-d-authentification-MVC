<?php
session_start();

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../controllers/AuthController.php';


$action = $_GET['action'] ?? 'login';

$authController = new AuthController();

switch($action) {
    case 'login':
        $authController->login();
        break;
    case 'register':
        $authController->register();
        break;
    case 'logout':
        $authController->logout();
        break;
    default:
        echo "Page non trouvée";
}
