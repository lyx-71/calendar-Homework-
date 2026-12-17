<h1>Все события</h1>
<p><a href="event_create.php">Создать событие</a></p>

<table>
    <thead>
        <tr>
            <th>Дата</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($events as $event): ?>
            <tr>
                <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                <td><?php echo htmlspecialchars($event['title']); ?></td>
                <td><?php echo htmlspecialchars($event['author_name']); ?></td>
                <td><?php echo $event['is_published'] ? 'Опубликовано' : 'Черновик'; ?></td>
                <td>
                    <?php if ($event['user_id'] == $_SESSION['user_id']): ?>
                        <a href="event_edit.php?id=<?php echo $event['id']; ?>">Редактировать</a>
                        <a href="event_publish.php?id=<?php echo $event['id']; ?>">
                            <?php echo $event['is_published'] ? 'Отменить публикацию' : 'Опубликовать'; ?>
                        </a>
                        <a href="event_delete.php?id=<?php echo $event['id']; ?>" onclick="return confirm('Удалить событие?');">Удалить</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>