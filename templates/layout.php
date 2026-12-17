<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth.php';

function render(string $contentTemplate, array $params = [])
{
    global $siteName, $phone, $email;

    extract($params);
    include __DIR__ . '/header.php';
    include $contentTemplate;
    include __DIR__ . '/footer.php';
}