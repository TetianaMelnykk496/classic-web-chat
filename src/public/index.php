<?php
session_start();
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Router.php';

// Автозавантаження (спрощене)
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) require $path;
});

$router = new \App\Core\Router();

// Маршрути
$router->add('GET', '/', 'ChatController@index');
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login');
$router->add('GET', '/register', 'AuthController@showRegister');
$router->add('POST', '/register', 'AuthController@register');
$router->add('GET', '/logout', 'AuthController@logout');
$router->add('POST', '/api/messages/send', 'ChatController@sendMessage');
$router->add('GET', '/api/messages/get', 'ChatController@getMessages');
$router->add('POST', '/api/presence/update', 'UserController@updatePresence');

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);