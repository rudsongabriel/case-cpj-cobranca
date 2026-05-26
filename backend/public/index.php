<?php
error_reporting(E_ALL);
ini_set('display_errors', '0');

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    $len = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Controllers\CustomerController;
use App\Core\Request;
use App\Core\Router;

$allowedOrigin = getenv('CORS_ORIGIN') ? getenv('CORS_ORIGIN') : '*';
header('Access-Control-Allow-Origin: ' . $allowedOrigin);
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$router = new Router(new Request());
$controller = new CustomerController();

$router->get('/api/customers', array($controller, 'index'));
$router->get('/api/customers/{id}', array($controller, 'show'));
$router->post('/api/customers/import', array($controller, 'import'));
$router->put('/api/customers/{id}', array($controller, 'update'));
$router->delete('/api/customers/{id}', array($controller, 'delete'));

$router->dispatch();
