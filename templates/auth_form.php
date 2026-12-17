<h1><?php echo $mode === 'register' ? 'Регистрация' : 'Вход'; ?></h1>

<?php if (!empty($errors)): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <?php if ($mode === 'register'): ?>
        <label>Имя:<br>
            <input type="text" name="name" required>
        </label><br><br>
    <?php endif; ?>

    <label>Email:<br>
        <input type="email" name="email" required>
    </label><br><br>

    <label>Пароль:<br>
        <input type="password" name="password" required>
    </label><br><br>

    <?php if ($mode === 'register'): ?>
        <label>Подтверждение пароля:<br>
            <input type="password" name="confirm" required>
        </label><br><br>
    <?php endif; ?>

    <button type="submit"><?php echo $mode === 'register' ? 'Зарегистрироваться' : 'Войти'; ?></button>
</form>