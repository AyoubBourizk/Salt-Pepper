<?php

class Router {
    private $routes = [];
    private $basePath = '';

    public function __construct() {
        // Calculate base path relative to server root
        // If script is at /php/index.php, base path is /php
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $this->basePath = str_replace('\\', '/', dirname($scriptName));
    }

    public function get($path, $handler) {
        $this->add('GET', $path, $handler);
    }

    public function post($path, $handler) {
        $this->add('POST', $path, $handler);
    }

    private function add($method, $path, $handler) {
        // Convert route parameters like {id} to regex groups
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path from URI to get relative route
        if ($this->basePath !== '/' && strpos($uri, $this->basePath) === 0) {
            $uri = substr($uri, strlen($this->basePath));
        }
        
        // Normalize
        $uri = '/' . trim($uri, '/');
        
        // Strip index.php
        if (strpos($uri, '/index.php') === 0) {
            $uri = substr($uri, 10); // length of /index.php
            if ($uri === '') $uri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                // Remove numeric keys
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                return $this->handle($route['handler'], $params);
            }
        }

        // 404
        http_response_code(404);
        if (function_exists('view') && file_exists(__DIR__ . '/../views/errors/404.php')) {
            view('errors/404');
        } else {
            echo "404 Not Found";
        }
    }

    private function handle($handler, $params) {
        if (is_callable($handler)) {
            return call_user_func($handler, $params);
        }

        if (is_string($handler) && strpos($handler, '@') !== false) {
            list($controllerName, $method) = explode('@', $handler);
            
            // Check if controller file exists and require it
            $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
            } else {
                throw new Exception("Controller file not found: $controllerFile");
            }

            if (!class_exists($controllerName)) {
                throw new Exception("Controller class not found: $controllerName");
            }
            
            $controller = new $controllerName();
            
            if (!method_exists($controller, $method)) {
                throw new Exception("Method '$method' not found in controller '$controllerName'");
            }
            
            return call_user_func_array([$controller, $method], [$params]);
        }

        throw new Exception("Invalid handler provided for route.");
    }
}