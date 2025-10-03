<?php
/**
 * Archivo: routes.php
 * Descripción: Definición de rutas para los endpoints de la API
 * 
 * Este archivo centraliza todas las rutas disponibles en la API
 * siguiendo la estructura requerida por el proyecto académico.
 */

class Routes {
    
    private $productoController;
    private $usuarioController;
    
    public function __construct($productoController, $usuarioController) {
        $this->productoController = $productoController;
        $this->usuarioController = $usuarioController;
    }
    
    /**
     * Procesa las rutas de productos
     */
    public function handleProductRoutes($method, $id) {
        switch ($method) {
            case 'GET':
                if ($id) {
                    // Obtener producto específico por ID
                    $this->productoController->obtenerPorId($id);
                } else if (isset($_GET['q']) || isset($_GET['precio_min']) || isset($_GET['precio_max'])) {
                    // Búsqueda de productos
                    $this->productoController->buscarProductos();
                } else {
                    // Obtener todos los productos
                    $this->productoController->obtenerTodos();
                }
                break;
            case 'POST':
                $this->productoController->crearProducto();
                break;
            case 'PUT':
                if ($id) {
                    $this->productoController->actualizarProducto($id);
                }
                break;
            case 'DELETE':
                if ($id) {
                    $this->productoController->eliminarProducto($id);
                }
                break;
            default:
                header("HTTP/1.0 405 Method Not Allowed");
                break;
        }
    }
    
    /**
     * Procesa las rutas de usuarios
     */
    public function handleUserRoutes($method, $action) {
        if ($method == 'POST') {
            if ($action == 'registro') {
                $this->usuarioController->registrarUsuario();
            } else if ($action == 'login') {
                $this->usuarioController->login();
            } else if ($action == 'logout') {
                $this->usuarioController->logout();
            } else {
                header("HTTP/1.0 404 Not Found");
                echo json_encode(['message' => 'Acción no encontrada para usuarios.']);
            }
        } else if ($method == 'GET' && $action == 'sesion') {
            $this->usuarioController->verificarSesion();
        } else {
            header("HTTP/1.0 404 Not Found");
            echo json_encode(['message' => 'Método no permitido para usuarios.']);
        }
    }
}
?>