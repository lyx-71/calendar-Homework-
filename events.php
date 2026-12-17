<?php
require_once 'db.php';
require_once 'queries.php';
require_once 'auth.php';
require_once 'templates/layout.php';

requireAuth();

$events = getAllEvents($pdo);

render(__DIR__ . '/templates/events_list.php', [
    'events' => $events,
    'pageTitle' => 'Все события',
]);