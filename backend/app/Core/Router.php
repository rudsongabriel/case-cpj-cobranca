<?php
namespace App\Core;

class Router
{
    private $request;
    private $routes = array();

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function get($path, $handler) { $this->add('GET', $path, $handler); }
    public function post($path, $handler) { $this->add('POST', $path, $handler); }
    public function put($path, $handler) { $this->add('PUT', $path, $handler); }
    public function delete($path, $handler) { $this->add('DELETE', $path, $handler); }

    private function add($method, $path, $handler)
    {
        $this->routes[] = array('method' => $method, 'path' => rtrim($path, '/'), 'handler' => $handler);
    }

    public function dispatch()
    {
        foreach ($this->routes as $route) {
            $params = $this->match($route['path'], $this->request->path());

            if ($route['method'] === $this->request->method() && $params !== false) {
                call_user_func_array($route['handler'], array_merge(array($this->request), $params));
                return;
            }
        }

        Response::json(array('success' => false, 'message' => 'Rota não encontrada.'), 404);
    }

    private function match($routePath, $requestPath)
    {
        $routeParts = explode('/', trim($routePath, '/'));
        $requestParts = explode('/', trim($requestPath, '/'));

        if (count($routeParts) !== count($requestParts)) {
            return false;
        }

        $params = array();
        foreach ($routeParts as $index => $part) {
            if (preg_match('/^\{(.+)\}$/', $part)) {
                $params[] = $requestParts[$index];
                continue;
            }

            if ($part !== $requestParts[$index]) {
                return false;
            }
        }

        return $params;
    }
}
