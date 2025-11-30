<?php

class Router {
    private $routes = [];
    
    public function get($path, $controller, $method) {
        $this->addRoute('GET', $path, $controller, $method);
    }
    
    public function post($path, $controller, $method) {
        $this->addRoute('POST', $path, $controller, $method);
    }
    
    private function addRoute($httpMethod, $path, $controller, $method) {
        $this->routes[] = [
            'httpMethod' => $httpMethod,
            'path' => $path,
            'controller' => $controller,
            'method' => $method
        ];
    }
    
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];
        
        // Parse the URI
        $path = parse_url($requestUri, PHP_URL_PATH);
        
        // Get the script directory (base path)
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $scriptDir = dirname($scriptName);
        $scriptDir = str_replace('\\', '/', $scriptDir);
        
        // Only strip script directory if it's not root
        if ($scriptDir !== '/') {
            $scriptDir = rtrim($scriptDir, '/');
            
            // Remove script directory from path
            if (strpos($path, $scriptDir) === 0) {
                $path = substr($path, strlen($scriptDir));
            }
        }
        
        // Remove /index.php if present at start
        if (strpos($path, '/index.php') === 0) {
            $path = substr($path, 10);
        }
        
        // Remove trailing slash
        $path = rtrim($path, '/');
        if ($path === '') {
            $path = '/';
        }
        
        // Debug output (remove this in production)
        // echo "<!-- DEBUG: Requested path: $path, Method: $requestMethod -->";
        
        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['path']);
            
            if ($route['httpMethod'] === $requestMethod && preg_match($pattern, $path, $matches)) {
                array_shift($matches); // Remove full match
                
                // Filter out named capture groups (string keys), keep only numeric indices
                $matches = array_values(array_filter($matches, function($key) {
                    return is_int($key);
                }, ARRAY_FILTER_USE_KEY));
                
                $controllerName = $route['controller'];
                $methodName = $route['method'];
                
                // Include controller file
                $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controller = new $controllerName();
                    call_user_func_array([$controller, $methodName], $matches);
                    return;
                } else {
                    $this->error404("Controller file not found: $controllerFile");
                    return;
                }
            }
        }
        
        $this->error404("No route found for $requestMethod $path");
    }
    
    private function convertToRegex($path) {
        // Convert route parameters like :id to regex capture groups
        $pattern = preg_replace('/\/:([^\/]+)/', '/(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
    
    private function error404($message = "Page not found") {
        http_response_code(404);
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>404 - Page Not Found</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
                h1 { font-size: 72px; margin: 0; }
                p { font-size: 24px; }
            </style>
        </head>
        <body>
            <h1>404</h1>
            <p>Page Not Found</p>
            <p style='font-size: 14px; opacity: 0.7;'>$message</p>
        </body>
        </html>";
    }
}
