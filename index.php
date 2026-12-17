<?php
require_once 'db.php';
require_once 'queries.php';
require_once 'auth.php';
require_once 'templates/layout.php';

$events = getPublishedEvents($pdo);

render(__DIR__ . '/templates/main.php', [
    'events' => $events,
    'pageTitle' => 'Главная',
]);