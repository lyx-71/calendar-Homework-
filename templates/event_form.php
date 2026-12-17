<h1><?php echo $mode === 'create' ? 'Создать событие' : 'Редактировать событие'; ?></h1>

<form method="post">
    <label>Название:<br>
        <input type="text" name="title" required value="<?php echo htmlspecialchars($event['title']); ?>">
    </label><br><br>

    <label>Описание:<br>
        <textarea name="description"><?php echo htmlspecialchars($event['description']); ?></textarea>
    </label><br><br>

    <label>Дата:<br>
        <input type="date" name="event_date" required value="<?php echo htmlspecialchars($event['event_date']); ?>">
    </label><br><br>

    <button type="submit">Сохранить</button>
</form>