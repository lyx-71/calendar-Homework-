<?php
require_once 'db.php';
require_once 'queries.php';
require_once 'auth.php';
require_once 'templates/layout.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '') $errors[] = 'Введите имя.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email.';
    if (strlen($password) < 6) $errors[] = 'Пароль должен быть не короче 6 символов.';
    if ($password !== $confirm) $errors[] = 'Пароли не совпадают.';
    if (findUserByEmail($pdo, $email)) $errors[] = 'Пользователь с таким email уже существует.';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $id = createUser($pdo, $name, $email, $hash);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        header('Location: index.php');
        exit;
    }
}

render(__DIR__ . '/templates/auth_form.php', [
    'pageTitle' => 'Регистрация',
    'mode' => 'register',
    'errors' => $errors,
]);