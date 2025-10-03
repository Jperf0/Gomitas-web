<?php
// /api/controllers/ProductoController.php

// Incluir los archivos necesarios
include_once __DIR__ . '/../config/basedatos.php';
include_once __DIR__ . '/../models/productos.php';

class ProductoController {

    // Obtener y devolver todos los productos
    public function obtenerTodos() {
        // Configurar la cabecera para la respuesta JSON
        header('Content-Type: application/json');

        // Instanciar la base de datos y conectar
        $database = new Database();
        $db = $database->connect();

        // Instanciar el objeto Producto
        $producto = new Producto($db);

        // Ejecutar el método leer del modelo
        $resultado = $producto->leer();
        $num = $resultado->rowCount();

        // Verificar si hay productos
        if ($num > 0) {
            $productos_arr = array();
            $productos_arr['data'] = array();

            while($row = $resultado->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $producto_item = array(
                    'id_producto' => $id_producto,
                    'nombre_producto' => $nombre_producto,
                    'descripcion' => $descripcion,
                    'precio' => $precio,
                    'id_proveedor' => $id_proveedor
                );
                // Agregar producto al arreglo
                array_push($productos_arr['data'], $producto_item);
            }
            // Enviar respuesta JSON
            echo json_encode($productos_arr);
        } else {
            // Si no hay productos
            echo json_encode(
                array('message' => 'No se encontraron productos')
            );
        }
    }

// Crear un nuevo producto
public function crearProducto() {
    header('Content-Type: application/json');

    $database = new Database();
    $db = $database->connect();
    $producto = new Producto($db);

    // Obtener los datos enviados en el cuerpo de la petición (raw POST data)
    $data = json_decode(file_get_contents("php://input"));

    // Validar que los datos necesarios estén presentes
    if (
        !empty($data->nombre_producto) &&
        !empty($data->precio) &&
        !empty($data->id_proveedor)
    ) {
        // Asignar los valores al objeto producto
        $producto->nombre_producto = $data->nombre_producto;
        $producto->descripcion = $data->descripcion ?? ''; // Si no hay descripción, se guarda un string vacío
        $producto->precio = $data->precio;
        $producto->id_proveedor = $data->id_proveedor;

        // Intentar crear el producto
        if($producto->crear()) {
            // Enviar respuesta de éxito (código 201: Creado)
            http_response_code(201);
            echo json_encode(array('message' => 'Producto creado exitosamente.'));
        } else {
            // Enviar respuesta de error (código 503: Servicio no disponible)
            http_response_code(503);
            echo json_encode(array('message' => 'No se pudo crear el producto.'));
        }
    } else {
        // Si faltan datos, enviar error (código 400: Petición incorrecta)
        http_response_code(400);
        echo json_encode(array('message' => 'Datos incompletos. No se pudo crear el producto.'));
    }
}

// Actualizar un producto existente
public function actualizarProducto($id) {
    header('Content-Type: application/json');
    $database = new Database();
    $db = $database->connect();
    $producto = new Producto($db);

    $data = json_decode(file_get_contents("php://input"));

    // Asignar ID y datos al objeto producto
    $producto->id_producto = $id;
    $producto->nombre_producto = $data->nombre_producto;
    $producto->descripcion = $data->descripcion;
    $producto->precio = $data->precio;
    $producto->id_proveedor = $data->id_proveedor;

    if ($producto->actualizar()) {
        echo json_encode(array('message' => 'Producto actualizado.'));
    } else {
        echo json_encode(array('message' => 'No se pudo actualizar el producto.'));
    }
}

    // Eliminar un producto
    public function eliminarProducto($id) {
        header('Content-Type: application/json');
        $database = new Database();
        $db = $database->connect();
        $producto = new Producto($db);

        // Asignar el ID al producto
        $producto->id_producto = $id;

        if ($producto->eliminar()) {
            echo json_encode(array('message' => 'Producto eliminado.'));
        } else {
            echo json_encode(array('message' => 'No se pudo eliminar el producto.'));
        }
    }

    // Obtener un producto por ID
    public function obtenerPorId($id) {
        header('Content-Type: application/json');
        $database = new Database();
        $db = $database->connect();
        $producto = new Producto($db);

        $producto->id_producto = $id;

        if ($producto->obtenerPorId()) {
            $producto_arr = array(
                'id_producto' => $producto->id_producto,
                'nombre_producto' => $producto->nombre_producto,
                'descripcion' => $producto->descripcion,
                'precio' => $producto->precio,
                'id_proveedor' => $producto->id_proveedor
            );
            echo json_encode($producto_arr);
        } else {
            http_response_code(404);
            echo json_encode(array('message' => 'Producto no encontrado.'));
        }
    }

    // Buscar productos
    public function buscarProductos() {
        header('Content-Type: application/json');
        $database = new Database();
        $db = $database->connect();
        $producto = new Producto($db);

        // Obtener parámetros de búsqueda de la URL
        $termino = $_GET['q'] ?? '';
        $precio_min = $_GET['precio_min'] ?? '';
        $precio_max = $_GET['precio_max'] ?? '';

        $resultado = $producto->buscar($termino, $precio_min, $precio_max);
        $num = $resultado->rowCount();

        if ($num > 0) {
            $productos_arr = array();
            $productos_arr['data'] = array();

            while($row = $resultado->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $producto_item = array(
                    'id_producto' => $id_producto,
                    'nombre_producto' => $nombre_producto,
                    'descripcion' => $descripcion,
                    'precio' => $precio,
                    'id_proveedor' => $id_proveedor
                );
                array_push($productos_arr['data'], $producto_item);
            }
            echo json_encode($productos_arr);
        } else {
            echo json_encode(array('message' => 'No se encontraron productos con los criterios de búsqueda.'));
        }
    }
}
?>