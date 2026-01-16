<?php
namespace App\Core;


class Router {
    private array $routes = [];
    
   
    public function get(string $path, string $controller, string $method): void {
        $this->addRoute('GET', $path, $controller, $method);
    }
    
    
    public function post(string $path, string $controller, string $method): void {
        $this->addRoute('POST', $path, $controller, $method);
    }
    
  
    private function addRoute(string $httpMethod, string $path, string $controller, string $method): void {
        $this->routes[] = [
            'http_method' => $httpMethod,
            'path' => $path,
            'controller' => $controller,
            'method' => $method
        ];
    }
    
   
    public function dispatch(string $requestUri, string $requestMethod): void {
     
        $uri = parse_url($requestUri, PHP_URL_PATH);
        $uri = str_replace('/sport-coaching-mvc', '', $uri);
        
        if (empty($uri)) {
            $uri = '/';
        }
        
        foreach ($this->routes as $route) {
          
            if ($route['http_method'] !== $requestMethod) {
                continue;
            }
          
            $pattern = $this->convertToRegex($route['path']);
            
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); 
                
                $controllerClass = "App\\Controllers\\" . $route['controller'];
                $method = $route['method'];
                
                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    
                    if (method_exists($controller, $method)) {
                        call_user_func_array([$controller, $method], $matches);
                        return;
                    }
                }
            }
        }
 
        http_response_code(404);
        echo "404 - Page non trouvée";
    }
    
    
    private function convertToRegex(string $path): string {
       
        $pattern = preg_replace('/\{(\w+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
}