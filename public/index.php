<?php
require dirname(__DIR__) . '/Router.php';
require dirname(__DIR__) . '/Database.php';
require dirname(__DIR__) . '/config/config.php';

$r = new Router();
$r->get('/users', 'User_Resource::index');
$r->get('/users/{id}', 'User_Resource::show');
$r->post('/users', 'User_Resource::create');

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$params = array();
if (preg_match('#/users/(\d+)#', $uri, $m)) $params['id'] = $m[1];
$body = json_decode((string)file_get_contents('php://input'), true);
if ($body) $params = array_merge($params, $body);

Router::json($r->dispatch($method, $uri, $params));
