<?php
require_once 'db.php';
require_once 'queries.php';
require_once 'auth.php';
require_once 'templates/layout.php';

requireAuth();

$id = (int)($_GET['id'] ?? 0);
$event = getEventById($pdo, $id);

if (!$event || $event['user_id'] != $_SESSION['user_id']) {
    header('Location: events.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date = $_POST['event_date'] ?? '';

    if ($title !== '' && $date !== '') {
        updateEvent($pdo, $id, $_SESSION['user_id'], $title, $description, $date);
        header('Location: events.php');
        exit;
    }
}

render(__DIR__ . '/templates/event_form.php', [
    'pageTitle' => 'Редактировать событие',
    'mode' => 'edit',
    'event' => $event,
]);