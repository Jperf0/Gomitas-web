<?php
// Incluir los controladores y rutas
include_once 'controlers/productocontroller.php';
include_once 'controlers/usuariocontroller.php';
include_once 'routes/routes.php';

// Crear instancias de los controladores
$productoController = new ProductoController();
$usuarioController = new UsuarioController();

// Crear instancia del manejador de rutas
$routes = new Routes($productoController, $usuarioController);

// Parsear la URL
$request_uri = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
$path = trim($request_uri, '/');
$segments = explode('/', $path);

$resource = $segments[2] ?? null; 
$id = $segments[3] ?? null;
$action = $segments[3] ?? null;
$method = $_SERVER['REQUEST_METHOD']; 

// Manejar las rutas según el recurso solicitado
if ($resource == 'productos') {
    $routes->handleProductRoutes($method, $id);
} else if ($resource == 'usuarios') {
    $routes->handleUserRoutes($method, $action);
} else {
    header("HTTP/1.0 404 Not Found");
    echo json_encode(['message' => 'Endpoint no encontrado']);
}
?>