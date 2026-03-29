<?php
namespace App\Core;

class Router {
    protected $routes = [];

    public function add($method, $route, $handler) {
        $this->routes[] = [
            'method' => $method,
            'route' => preg_replace('/\{([a-zA-Z]+)\}/', '(?P<\1>[a-z0-9-]+)', $route),
            'handler' => $handler
        ];
    }

    public function dispatch($url, $method) {
        $url = parse_url($url, PHP_URL_PATH);
        foreach ($this->routes as $route) {
            if ($method === $route['method'] && preg_match('#^' . $route['route'] . '$#', $url, $matches)) {
                list($controller, $action) = explode('@', $route['handler']);
                $controller = "App\\Controllers\\" . $controller;
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                (new $controller)->$action(...$params);
                return;
            }
        }
        echo "404 Not Found";
    }
}