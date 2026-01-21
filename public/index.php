<?php

require_once __DIR__.'/../bootstrap/app.php';

$app->run();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Load routes
require_once __DIR__ . '/../routes/api.php';
require_once __DIR__ . '/../routes/web.php';
