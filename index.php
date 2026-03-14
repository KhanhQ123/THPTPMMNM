<?php

session_start();
require_once 'app/models/ProductModel.php';

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = explode('/', filter_var($url, FILTER_SANITIZE_URL));

$controllerName = !empty($url[0]) ? ucfirst($url[0]) . 'Controller' : 'ProductController';
$action = $url[1] ?? 'index';

$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . $controllerName);
}

require_once $controllerFile;

$controller = new $controllerName;

if (!method_exists($controller, $action)) {
    die('Action not found: ' . $action);
}

call_user_func_array([$controller, $action], array_slice($url, 2));
