<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->group(['prefix' => 'api'], function () use ($router) {
    
    // Áreas
    $router->get('/areas', 'AreaController@index');
    $router->post('/areas', 'AreaController@store');
    $router->get('/areas/{id}', 'AreaController@show');
    $router->put('/areas/{id}', 'AreaController@update');
    $router->delete('/areas/{id}', 'AreaController@destroy');
    
    // Pareceres
    $router->get('/pareceres', 'ParecerController@index');
    $router->post('/pareceres', 'ParecerController@store');
    $router->get('/pareceres/{id}', 'ParecerController@show');
    $router->put('/pareceres/{id}', 'ParecerController@update');
    $router->delete('/pareceres/{id}', 'ParecerController@destroy');
});
