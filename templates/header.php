<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pageTitle ?? $siteName); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php">Главная</a>
        <?php if (isAuth()): ?>
            <a href="events.php">Мои события</a>
            <a href="event_create.php">Создать событие</a>
            <a href="logout.php">Выход (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
        <?php else: ?>
            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
    <div class="phone">Телефон: <?php echo htmlspecialchars($phone); ?></div>
</header>
<main>