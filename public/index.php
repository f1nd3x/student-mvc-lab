<?php
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../include/functions.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';

$auth = new AuthController();
$users = new UserController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'register':
        $auth->register();
        break;
    case 'login':
        $auth->login();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'profile':
        $auth->profile();
        break;
        case 'profile-edit':
        $auth->editProfile();
        break;
    case 'index':
        $users->index();
        break;
    case 'show':
        $users->show();
        break;
    case 'create':
        $users->create();
        break;
    case 'statistics':
        $users->statistics();
        break;
    default:
        http_response_code(404);
        echo 'Страница не найдена';
}