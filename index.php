<?php
require_once 'config/autoload.php';
require_once 'config/routes.php';
require_once 'config/config.php';
require_once 'helper/url_helper.php';

$url = $_GET['url'] ?? '';
if ($url === '') {
    $url = $route['default_controller'] . '/' . ($route['default_method'] ?? 'index');
}

$url = trim($url, '/');
$segment = explode('/', $url);

$controllerName = ucfirst($segment[0] ?? $route['default_controller']);
$method         = $segment[1] ?? ($route['default_method'] ?? 'index');
$parameter      = $segment[2] ?? null;

// Perbaikan pada baris 19: Cek dulu apakah class controller sudah berhasil dimuat
if (class_exists($controllerName)) {
    $objController = new $controllerName();
    if (method_exists($objController, $method)) {
        if ($parameter !== null) {
            $objController->$method($parameter);
        } else {
            $objController->$method();
        }
    } else {
        echo "Method '$method' tidak ditemukan.";
    }
} else {
    echo "Controller '$controllerName' tidak ditemukan.";
}
