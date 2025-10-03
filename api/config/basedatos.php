<?php
/**
 * Archivo: basedatos.php
 * Descripción: Clase para manejar la conexión a la base de datos MySQL
 * Autor: Proyecto Gomitas Web
 * Fecha: 2025
 * 
 * Esta clase utiliza PDO (PHP Data Objects) para establecer una conexión
 * segura con la base de datos MySQL usando los parámetros configurados.
 */

class Database {
    // Parámetros de la base de datos
    private $host = 'localhost';
    private $db_name = 'gomitas';
    private $username = 'root';
    private $password = '';     
    private $conn;

    /**
     * Establece y retorna una conexión PDO a la base de datos
     * 
     * @return PDO|null Objeto PDO de conexión o null si falla
     */
    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->username,
                $this->password
            );
            // Configurar PDO para que lance excepciones en caso de error
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo 'Error de Conexión: ' . $e->getMessage();
        }

        return $this->conn;
    }
}
?>