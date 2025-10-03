<?php
class Usuario {
    private $conn;
    private $table = 'usuario';

    public $id_usuario;
    public $nombre;
    public $apellido;
    public $email;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para registrar un nuevo usuario
    public function registrar() {
        // Consulta para insertar el registro
        $query = 'INSERT INTO ' . $this->table . ' SET nombre = :nombre, apellido = :apellido, email = :email, password = :password';
        $stmt = $this->conn->prepare($query);

        // Limpiar los datos
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->apellido = htmlspecialchars(strip_tags($this->apellido));
        $this->email = htmlspecialchars(strip_tags($this->email));
        
        // ¡Importante! Hashear la contraseña antes de guardarla
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        // Vincular los parámetros
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':apellido', $this->apellido);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);

        // Ejecutar
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para verificar si un email ya existe
    public function emailExiste() {
        $query = 'SELECT id_usuario FROM ' . $this->table . ' WHERE email = ? LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Método para iniciar sesión
    public function login() {
        // Consulta para obtener el usuario por email
        $query = 'SELECT id_usuario, nombre, apellido, email, password FROM ' . $this->table . ' WHERE email = ? LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar la contraseña
            if(password_verify($this->password, $row['password'])) {
                $this->id_usuario = $row['id_usuario'];
                $this->nombre = $row['nombre'];
                $this->apellido = $row['apellido'];
                $this->email = $row['email'];
                return true;
            }
        }
        return false;
    }

    // Método para obtener información del usuario por ID
    public function obtenerPorId() {
        $query = 'SELECT id_usuario, nombre, apellido, email FROM ' . $this->table . ' WHERE id_usuario = ? LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_usuario);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id_usuario = $row['id_usuario'];
            $this->nombre = $row['nombre'];
            $this->apellido = $row['apellido'];
            $this->email = $row['email'];
            return true;
        }
        return false;
    }
}
?>