<?php
// Реєстрація автозавантаження класів (спрощена версія)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

use App\Core\Router;

$router = new Router();

// Визначаємо маршрути (URL => Контролер, Метод)
$router->add('', 'ChatController', 'index');
$router->add('login', 'AuthController', 'login');
$router->add('register', 'AuthController', 'register');

// Отримуємо поточний URL
$url = $_SERVER['REQUEST_URI'];
$url = str_replace('/index.php', '', $url);

$router->dispatch($url);