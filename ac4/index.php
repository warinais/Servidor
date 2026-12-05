<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/UsuarioController.php';

session_start();

$routes = require __DIR__ . '/routes/web.php';

$ruta = $_GET['ruta'] ?? 'usuarios';
$metodo = $_SERVER['REQUEST_METHOD'];

// Comprobar si la ruta existe y si el método es correcto
if (!isset($routes[$ruta]) || $routes[$ruta] !== $metodo) {
    http_response_code(404);
    echo "Ruta no encontrada";
    exit;
}

$controller = new UsuarioController();

// Manejar las rutas
if ($ruta == 'usuarios' && $metodo == 'GET') {

    $controller->index();

} elseif ($ruta == 'usuario' && $metodo == 'GET') {

    $id = $_GET['id'] ?? 0;
    $controller->mostrar((int)$id);

} elseif ($ruta == 'crear' && $metodo == 'POST') {

    require_once __DIR__ . '/middleware/AuthMiddleware.php';

    $middleware = new AuthMiddleware();

    if ($middleware->comprobar()) {
        $controller->crear();
    }

} else {

    http_response_code(404);
    echo "Ruta no encontrada";

}