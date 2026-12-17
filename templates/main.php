<h1>Календарь событий</h1>
<p>Опубликованные события (отсортированы по дате):</p>

<?php if (empty($events)): ?>
    <p>Опубликованных событий пока нет.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Название</th>
                <th>Автор</th>
                <th>Описание</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($events as $event): ?>
                <tr>
                    <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                    <td><?php echo htmlspecialchars($event['title']); ?></td>
                    <td><?php echo htmlspecialchars($event['author_name']); ?></td>
                    <td><?php echo htmlspecialchars($event['description']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>