<?php
namespace App\Core;

class Router {
    private array $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get(string $path, $callback): void {
        $this->routes['GET'][$path] = $callback;
    }

    public function post(string $path, $callback): void {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = strtok($_SERVER['REQUEST_URI'], '?');

        $callback = $this->routes[$method][$uri] ?? null;

        if (!$callback) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        // Hỗ trợ [object, method] hoặc closure
        if (is_array($callback)) {
            [$object, $methodName] = $callback;
            if (method_exists($object, $methodName)) {
                call_user_func([$object, $methodName]);
            } else {
                http_response_code(500);
                echo "Method {$methodName} không tồn tại trong controller.";
            }
        } elseif (is_callable($callback)) {
            call_user_func($callback);
        } else {
            http_response_code(500);
            echo "Callback không hợp lệ.";
        }
    }
}
