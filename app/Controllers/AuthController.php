<?php
require_once __DIR__ . '/../Models/User.php';

final class AuthController
{
    public function register(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: index.php?action=profile');
            exit;
        }

        $errors = [];
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $nameInput = $_POST['name'] ?? '';
            $emailInput = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirm'] ?? '';

            $name = is_string($nameInput) ? trim($nameInput) : '';
            $email = is_string($emailInput)
                ? strtolower(trim($emailInput)) : '';
            $password = is_string($password) ? $password : '';
            $confirm = is_string($confirm) ? $confirm : '';

            if ($name === '' || strlen($name) > 100) {
                $errors[] = 'Укажите имя длиной не более 100 байт.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)
                || strlen($email) > 190) {
                $errors[] = 'Укажите корректный e-mail.';
            }
            if (strlen($password) < 12) {
                $errors[] = 'Пароль должен содержать не менее 12 символов.';
            }
            // В режиме bcrypt учитывается максимум 72 байта.
            if (password_algorithm() === PASSWORD_DEFAULT
                && strlen($password) > 72) {
                $errors[] = 'Для текущего алгоритма пароль не должен
                    превышать 72 байта.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Пароли не совпадают.';
            }
            if (!$errors && User::findByEmail($email) !== null) {
                $errors[] = 'Пользователь с таким e-mail уже существует.';
            }

            if (!$errors) {
                $hash = password_hash(
                    $password,
                    password_algorithm(),
                    password_options()
                );

                try {
                    $userId = User::create($name, $email, $hash);
                } catch (PDOException $exception) {
                    // Уникальный индекс защищает от одновременной регистрации.
                    if ($exception->getCode() === '23000') {
                        $errors[] = 'Пользователь с таким e-mail уже существует.';
                    } else {
                        throw $exception;
                    }
                }

                if (isset($userId)) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_name'] = $name;
                    unset($_SESSION['csrf_token']);
                    header('Location: index.php?action=profile');
                    exit;
                }
            }
        }

        require __DIR__ . '/../Views/auth/register.php';
    }

    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: index.php?action=profile');
            exit;
        }

        $errors = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $emailInput = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $email = is_string($emailInput)
                ? strtolower(trim($emailInput)) : '';
            $password = is_string($password) ? $password : '';

            $user = User::findByEmail($email);
            $hash = $user['password_hash'] ?? null;

            if (!$user || !is_string($hash) || $hash === ''
                || !password_verify($password, $hash)) {
                // Одинаковое сообщение не раскрывает, существует ли e-mail.
                $errors[] = 'Неверный e-mail или пароль.';
            } else {
                if (password_needs_rehash(
                    $hash,
                    password_algorithm(),
                    password_options()
                )) {
                    $newHash = password_hash(
                        $password,
                        password_algorithm(),
                        password_options()
                    );
                    User::updatePasswordHash((int) $user['id'], $newHash);
                }

                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['name'];
                unset($_SESSION['csrf_token']);
                header('Location: index.php?action=profile');
                exit;
            }
        }

        require __DIR__ . '/../Views/auth/login.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Метод не поддерживается.');
        }
        verify_csrf();

        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
        session_destroy();

        header('Location: index.php?action=login');
        exit;
    }

    public function profile(): void
    {
        require_login();
        $user = User::findById((int) $_SESSION['user_id']);
        if ($user === null) {
            $_SESSION = [];
            session_destroy();
            header('Location: index.php?action=login');
            exit;
        }
        require __DIR__ . '/../Views/auth/profile.php';
    }
    public function editProfile(): void
    {
        require_login();
        $userId = (int) $_SESSION['user_id'];
        $user = User::findById($userId);

        $errors = [];
        $name = (string) ($user['name'] ?? '');
        $phone = (string) ($user['phone'] ?? '');
        $city = (string) ($user['city'] ?? '');
        $birthDate = (string) ($user['birth_date'] ?? '');
        $aboutMe = (string) ($user['about_me'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $name = trim((string) ($_POST['name'] ?? ''));
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $city = trim((string) ($_POST['city'] ?? ''));
            $birthDate = trim((string) ($_POST['birth_date'] ?? ''));
            $aboutMe = trim((string) ($_POST['about_me'] ?? ''));

            if ($name === '' || strlen($name) > 100) {
                $errors[] = 'Укажите имя длиной до 100 символов.';
            }
            if (strlen($phone) > 30) {
                $errors[] = 'Слишком длинный телефон.';
            }
            if (strlen($city) > 100) {
                $errors[] = 'Слишком длинный город.';
            }
            if (strlen($aboutMe) > 1000) {
                $errors[] = 'Слишком длинное описание.';
            }
            if ($birthDate !== '') {
                $d = date_create_from_format('Y-m-d', $birthDate);
                if (!$d || $d->format('Y-m-d') !== $birthDate || $birthDate > date('Y-m-d')) {
                    $errors[] = 'Укажите корректную дату рождения не из будущего.';
                }
            }

            if (!$errors) {
                User::updateProfile(
                    $userId,
                    $name,
                    $phone !== '' ? $phone : null,
                    $city !== '' ? $city : null,
                    $birthDate !== '' ? $birthDate : null,
                    $aboutMe !== '' ? $aboutMe : null
                );

                $_SESSION['user_name'] = $name;
                $_SESSION['flash_success'] = 'Профиль обновлён.';
                header('Location: index.php?action=profile');
                exit;
            }
        }

        require __DIR__ . '/../Views/auth/profile-edit.php';
    }
}