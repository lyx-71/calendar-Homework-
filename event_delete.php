<?php
require_once 'db.php';
require_once 'queries.php';
require_once 'auth.php';

requireAuth();

$id = (int)($_GET['id'] ?? 0);
deleteEvent($pdo, $id, $_SESSION['user_id']);

header('Location: events.php');
exit;