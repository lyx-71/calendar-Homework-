<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAuth(): bool
{
    return isset($_SESSION['user_id']);
}

function requireAuth(): void
{
    if (!isAuth()) {
        header('Location: login.php');
        exit;
    }
}