<?php

// Web Routes
if ($uri === '/' || $uri === '/login') {
    if ($method === 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (!empty($email) && !empty($password)) {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Analista DECEA';
            header('Location: /dashboard');
            exit;
        }
    }
    require __DIR__ . '/../resources/views/login.blade.php';
    exit;
}

if (!isset($_SESSION['user_id']) && $uri !== '/') {
    header('Location: /');
    exit;
}

if ($uri === '/dashboard' || $uri === '/pareceres' || $uri === '/areas' || $uri === '/map') {
    require __DIR__ . '/../resources/views/app.blade.php';
    exit;
}
