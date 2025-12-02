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
        
        // Parse the URI to get the path
        $path = parse_url($requestUri, PHP_URL_PATH);
        
        // Detect the base directory from the actual file location
        // __FILE__ is /path/to/USSP/app/core/Router.php
        // We need to go up to the public directory
        $publicDir = dirname(dirname(__DIR__)) . '/public';
        $publicDir = str_replace('\\', '/', $publicDir);
        
        // Get the document root
        $docRoot = $_SERVER['DOCUMENT_ROOT'];
        $docRoot = str_replace('\\', '/', $docRoot);
        $docRoot = rtrim($docRoot, '/');
        
        // Calculate the base path (the URL path to the public directory)
        $basePath = str_replace($docRoot, '', $publicDir);
        $basePath = str_replace('\\', '/', $basePath);
        
        // Strip the base path from the request path
        if ($basePath !== '/' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        
        // Fallback: If we're still seeing /USSP/public in the path, strip it
        // This handles cases where DOCUMENT_ROOT is already set to the public directory
        if (strpos($path, '/USSP/public') === 0) {
            $path = substr($path, strlen('/USSP/public'));
        }
        
        // Fallback 2: If we're seeing /USSP without /public, strip just /USSP
        // This handles routes like /USSP/login that are redirected by root .htaccess
        if (strpos($path, '/USSP/') === 0) {
            $path = substr($path, strlen('/USSP'));
        }
        
        // Fallback 3: Strip /index.php if it appears at the start
        // This handles URLs like /index.php/login
        if (strpos($path, '/index.php/') === 0) {
            $path = substr($path, strlen('/index.php'));
        }
        
        // Ensure path starts with /
        if (empty($path) || $path[0] !== '/') {
            $path = '/' . $path;
        }
        
        // Remove trailing slash (but keep single /)
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        
        // Debug output (remove this in production)
        $rawPath = parse_url($requestUri, PHP_URL_PATH);
        $debugInfo = [
            'REQUEST_URI' => $requestUri,
            'RAW_PATH' => $rawPath,
            'DOCUMENT_ROOT' => $docRoot,
            'PUBLIC_DIR' => $publicDir,
            'BASE_PATH' => $basePath,
            'FINAL_PATH' => $path,
            'METHOD' => $requestMethod
        ];
        echo "<!-- DEBUG: " . json_encode($debugInfo, JSON_PRETTY_PRINT) . " -->\n";
        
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
