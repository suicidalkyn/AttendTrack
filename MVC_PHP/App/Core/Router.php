<?php
// App/Core/Router.php
class Router {
    // Store registered routes
    private $routes = [];
    // Register a GET route
    public function get(string $path, string $controller, string $method): void {
        $this->routes[] = ['method'=>'GET','path'=>$path,'controller'=>$controller,'action'=>$method];
    }
    // Register a POST route
    public function post(string $path, string $controller, string $method): void {
        $this->routes[] = ['method'=>'POST','path'=>$path,'controller'=>$controller,'action'=>$method];
    }
    // Dispatch the request to the appropriate controller and method
    public function dispatch(string $uri, string $httpMethod): void {
        $uri = strtok($uri, '?');

        // Strip BASE_URL prefix before matching
        $base = defined('BASE_URL') ? BASE_URL : '';
        if ($base !== '' && strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }
        // Normalize URI by removing trailing slash (except for root)
        $uri = rtrim($uri, '/') ?: '/';
        // Match the request against registered routes
        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{[a-z]+\}/', '([^/]+)', $route['path']);
            $pattern = "#^" . $pattern . "$#";
            // Check if method and pattern match
            if ($route['method'] === $httpMethod && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $controllerName = $route['controller'];
                $action         = $route['action'];
                require_once APP_PATH . '/Controllers/' . $controllerName . '.php';
                $controller = new $controllerName();
                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }
        // If no route matched, show 404 page
        http_response_code(404);
        require_once APP_PATH . '/Views/shared/404.php';
    }
}
