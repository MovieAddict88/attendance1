<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function add($route, $controller, $action) {
        $this->routes[$route] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch($uri) {
        if (array_key_exists($uri, $this->routes)) {
            $controller = "App\\Controllers\\{$this->routes[$uri]['controller']}";
            $action = $this->routes[$uri]['action'];

            $controller_instance = new $controller();
            $controller_instance->$action();
        } else {
            // Simple 404 handler
            http_response_code(404);
            echo "404 Not Found";
            exit;
        }
    }
}