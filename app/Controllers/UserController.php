<?php
require_once __DIR__ . '/../Models/User.php';

class UserController
{
    public function index(): void
    {
        $users = user::all();
        require __DIR__ . '/../Views/students/index.php';
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $user = $id ? User::findById((int) $id) : null;
        require __DIR__ . '/../Views/students/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if ($name === '') {
                $errors[] = 'Укажите имя студента.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Укажите корректный адрес электронной почты.';
            }

            if (!$errors) {
                User::create($name, $email, password_hash('123456', PASSWORD_DEFAULT));
                header('Location: index.php');
                exit;
            }
        }

        require __DIR__ . '/../Views/students/create.php';
    }

    public function statistics(): void
    {
        $users = User::all();
        $totalusers = count($users);
        require __DIR__ . '/../Views/Users/statistics.php';
    }
}