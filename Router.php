<?php
/**
 * Minimal REST router: verb + path -> handler callable.
 */
class Router {
    private $routes = array();

    public function add($method, $path, $handler) {
        $this->routes[strtoupper($method) . ' ' . $path] = $handler;
    }

    public function get($p, $h)  { $this->add('GET', $p, $h); }
    public function post($p, $h) { $this->add('POST', $p, $h); }
    public function put($p, $h)  { $this->add('PUT', $p, $h); }
    public function del($p, $h)  { $this->add('DELETE', $p, $h); }

    public function dispatch($method, $path, array $params) {
        $key = strtoupper($method) . ' ' . $path;
        if (isset($this->routes[$key])) {
            return call_user_func($this->routes[$key], $params);
        }
        http_response_code(404);
        return array('error' => 'not found');
    }

    public static function json($data, $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
