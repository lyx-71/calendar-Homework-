<?php
require_once 'db.php';
require_once 'queries.php';
require_once 'auth.php';
require_once 'templates/layout.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = findUserByEmail($pdo, $email);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        $errors[] = 'Неверный email или пароль.';
    } else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        header('Location: index.php');
        exit;
    }
}

render(__DIR__ . '/templates/auth_form.php', [
    'pageTitle' => 'Вход',
    'mode' => 'login',
    'errors' => $errors,
]);