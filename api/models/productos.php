<?php
/**
 * Archivo: productos.php
 * Descripción: Modelo para manejar operaciones CRUD de productos
 * 
 * Esta clase contiene todos los métodos necesarios para:
 * - Crear nuevos productos
 * - Leer/listar productos
 * - Actualizar productos existentes
 * - Eliminar productos
 * - Buscar productos por diferentes criterios
 * - Obtener un producto específico por ID
 */

class Producto {
    private $conn;
    private $table = 'producto';

    // Propiedades del producto
    public $id_producto;
    public $nombre_producto;
    public $descripcion;
    public $precio;
    public $id_proveedor;

    // Constructor con la conexión a la BD
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtiene todos los productos de la base de datos
     * 
     * @return PDOStatement Objeto con los resultados de la consulta
     */
    public function leer() {
        // Crear la consulta
        $query = 'SELECT * FROM ' . $this->table;

        // Preparar la sentencia
        $stmt = $this->conn->prepare($query);

        // Ejecutar la consulta
        $stmt->execute();

        return $stmt;
    }


/**
 * Crea un nuevo producto en la base de datos
 * 
 * @return bool True si se creó exitosamente, false si falló
 */
public function crear() {
    // Crear la consulta SQL
    $query = 'INSERT INTO ' . $this->table . '
        SET
            nombre_producto = :nombre_producto,
            descripcion = :descripcion,
            precio = :precio,
            id_proveedor = :id_proveedor';

    // Preparar la sentencia
    $stmt = $this->conn->prepare($query);

    // Limpiar los datos (para evitar inyección SQL)
    $this->nombre_producto = htmlspecialchars(strip_tags($this->nombre_producto));
    $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
    $this->precio = htmlspecialchars(strip_tags($this->precio));
    $this->id_proveedor = htmlspecialchars(strip_tags($this->id_proveedor));

    // Vincular los parámetros
    $stmt->bindParam(':nombre_producto', $this->nombre_producto);
    $stmt->bindParam(':descripcion', $this->descripcion);
    $stmt->bindParam(':precio', $this->precio);
    $stmt->bindParam(':id_proveedor', $this->id_proveedor);

    // Ejecutar la consulta
    if ($stmt->execute()) {
        return true;
    }

    // Imprimir error si algo sale mal
    printf("Error: %s.\n", $stmt->error);
    return false;
}


// Método para actualizar un producto existente
public function actualizar() {
    $query = 'UPDATE ' . $this->table . '
        SET
            nombre_producto = :nombre_producto,
            descripcion = :descripcion,
            precio = :precio,
            id_proveedor = :id_proveedor
        WHERE
            id_producto = :id_producto';

    $stmt = $this->conn->prepare($query);

    // Limpiar los datos
    $this->nombre_producto = htmlspecialchars(strip_tags($this->nombre_producto));
    $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
    $this->precio = htmlspecialchars(strip_tags($this->precio));
    $this->id_proveedor = htmlspecialchars(strip_tags($this->id_proveedor));
    $this->id_producto = htmlspecialchars(strip_tags($this->id_producto));

    // Vincular los parámetros
    $stmt->bindParam(':nombre_producto', $this->nombre_producto);
    $stmt->bindParam(':descripcion', $this->descripcion);
    $stmt->bindParam(':precio', $this->precio);
    $stmt->bindParam(':id_proveedor', $this->id_proveedor);
    $stmt->bindParam(':id_producto', $this->id_producto);

    if ($stmt->execute()) {
        return true;
    }
    printf("Error: %s.\n", $stmt->error);
    return false;
}

    // Método para eliminar un producto
    public function eliminar() {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id_producto = :id_producto';
        $stmt = $this->conn->prepare($query);

        // Limpiar el ID
        $this->id_producto = htmlspecialchars(strip_tags($this->id_producto));

        // Vincular el ID
        $stmt->bindParam(':id_producto', $this->id_producto);

        if ($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }

    // Método para obtener un producto por ID
    public function obtenerPorId() {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id_producto = ? LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_producto);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id_producto = $row['id_producto'];
            $this->nombre_producto = $row['nombre_producto'];
            $this->descripcion = $row['descripcion'];
            $this->precio = $row['precio'];
            $this->id_proveedor = $row['id_proveedor'];
            return true;
        }
        return false;
    }

    // Método para buscar productos por nombre o filtrar por precio
    public function buscar($termino = '', $precio_min = '', $precio_max = '') {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE 1=1';
        $params = array();
        
        if (!empty($termino)) {
            $query .= ' AND (nombre_producto LIKE ? OR descripcion LIKE ?)';
            $termino_busqueda = '%' . $termino . '%';
            $params[] = $termino_busqueda;
            $params[] = $termino_busqueda;
        }
        
        if (!empty($precio_min)) {
            $query .= ' AND precio >= ?';
            $params[] = $precio_min;
        }
        
        if (!empty($precio_max)) {
            $query .= ' AND precio <= ?';
            $params[] = $precio_max;
        }
        
        $query .= ' ORDER BY nombre_producto ASC';
        
        $stmt = $this->conn->prepare($query);
        
        // Ejecutar con parámetros
        $stmt->execute($params);
        
        return $stmt;
    }
}
?>