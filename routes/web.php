<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () {
    return view('app');
});

$router->get('/login', function () {
    return view('login');
});
