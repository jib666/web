<?php
ini_set('display_errors', 1);       // remove once everything works
error_reporting(E_ALL);

require_once __DIR__ . '/core/controller.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/identifier.php';

$url = isset($_GET['url']) ? explode('/', trim($_GET['url'], '/')) : [];

if (empty($url[0])) {
    require_once __DIR__ . '/views/home.php';
    exit;
}

$controllerName = preg_replace('/[^A-Za-z0-9_]/', '', $url[0]);
$method         = (isset($url[1]) && $url[1] !== '') ? $url[1] : 'index';
$params         = array_slice($url, 2);

// Works whether the folder is called "controllers" or "controller"
$controllerDir = is_dir(__DIR__ . '/controllers') ? __DIR__ . '/controllers' : __DIR__ . '/controller';
$allFiles      = glob($controllerDir . '/*.php') ?: [];

$controllerFile = null;
foreach ($allFiles as $file) {
    if (strcasecmp(basename($file, '.php'), $controllerName) === 0) {
        $controllerFile = $file;
        break;
    }
}

if ($controllerFile === null) {
    http_response_code(404);
    echo "Controller not found: <b>" . htmlspecialchars($controllerName) . "</b><br>";
    echo "Looked in: " . htmlspecialchars($controllerDir) . "<br>";
    echo "Files found there: " . (htmlspecialchars(implode(', ', array_map('basename', $allFiles))) ?: '(none)');
    exit;
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(500);
    echo "File found, but class <b>" . htmlspecialchars($controllerName) . "</b> is not defined inside it.";
    exit;
}

$controller = new $controllerName();

if (!method_exists($controller, $method)) {
    http_response_code(404);
    echo "Method not found: " . htmlspecialchars($method);
    exit;
}

call_user_func_array([$controller, $method], $params);
