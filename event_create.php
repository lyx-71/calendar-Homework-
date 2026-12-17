<?php
require_once 'db.php';
require_once 'queries.php';
require_once 'auth.php';
require_once 'templates/layout.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date = $_POST['event_date'] ?? '';

    if ($title !== '' && $date !== '') {
        createEvent($pdo, $_SESSION['user_id'], $title, $description, $date);
        header('Location: events.php');
        exit;
    }
}

render(__DIR__ . '/templates/event_form.php', [
    'pageTitle' => 'Создать событие',
    'mode' => 'create',
    'event' => ['title' => '', 'description' => '', 'event_date' => ''],
]);