<?php
// Incluir archivos necesarios
include_once __DIR__ . '/../config/basedatos.php';
include_once __DIR__ . '/../models/usuario.php';

class UsuarioController {
    
    // Registrar un nuevo usuario
    public function registrarUsuario() {
        header('Content-Type: application/json');
        $database = new Database();
        $db = $database->connect();
        $usuario = new Usuario($db);
        
        $data = json_decode(file_get_contents("php://input"));

        // Validar datos de entrada
        if (!empty($data->nombre) && !empty($data->apellido) && !empty($data->email) && !empty($data->password)) {
            $usuario->nombre = $data->nombre;
            $usuario->apellido = $data->apellido;
            $usuario->email = $data->email;
            $usuario->password = $data->password;

            // Verificar que el email no esté ya en uso
            if ($usuario->emailExiste()) {
                http_response_code(400); // Petición incorrecta
                echo json_encode(['message' => 'El email ya está registrado.']);
                return;
            }

            // Intentar registrar al usuario
            if($usuario->registrar()) {
                http_response_code(201); // Creado
                echo json_encode(['message' => 'Usuario registrado exitosamente.']);
            } else {
                http_response_code(503); // Servicio no disponible
                echo json_encode(['message' => 'No se pudo registrar el usuario.']);
            }
        } else {
            http_response_code(400); // Petición incorrecta
            echo json_encode(['message' => 'Datos incompletos. Se requiere: nombre, apellido, email y password.']);
        }
    }

        // Iniciar sesión
    public function login() {
        header('Content-Type: application/json');
        $database = new Database();
        $db = $database->connect();
        $usuario = new Usuario($db);
        
        $data = json_decode(file_get_contents("php://input"));

        // Validar datos de entrada
        if (!empty($data->email) && !empty($data->password)) {
            $usuario->email = $data->email;
            $usuario->password = $data->password;

            // Verificar credenciales
            if($usuario->login()) {
                // Iniciar sesión PHP
                session_start();
                $_SESSION['usuario_id'] = $usuario->id_usuario;
                $_SESSION['usuario_nombre'] = $usuario->nombre;
                $_SESSION['usuario_apellido'] = $usuario->apellido;
                $_SESSION['usuario_email'] = $usuario->email;
                
                http_response_code(200);
                echo json_encode([
                    'message' => 'Login exitoso.',
                    'usuario' => [
                        'id' => $usuario->id_usuario,
                        'nombre' => $usuario->nombre,
                        'apellido' => $usuario->apellido,
                        'email' => $usuario->email
                    ]
                ]);
            } else {
                http_response_code(401);
                echo json_encode(['message' => 'Credenciales incorrectas.']);
            }
        } else {
            http_response_code(400); // Petición incorrecta
            echo json_encode(['message' => 'Se requiere email y password.']);
        }
    }

        // Cerrar sesión
    public function logout() {
        header('Content-Type: application/json');
        
        // Iniciar sesión para poder destruirla
        session_start();
        
        // Destruir todas las variables de sesión
        $_SESSION = array();
        
        // Destruir la sesión
        session_destroy();
        
        http_response_code(200);
        echo json_encode(['message' => 'Sesión cerrada exitosamente.']);
    }

    // Verificar si hay una sesión activa
    public function verificarSesion() {
        header('Content-Type: application/json');
        
        session_start();
        
        if (isset($_SESSION['usuario_id'])) {
            http_response_code(200);
            echo json_encode([
                'sesion_activa' => true,
                'usuario' => [
                    'id' => $_SESSION['usuario_id'],
                    'nombre' => $_SESSION['usuario_nombre'],
                    'apellido' => $_SESSION['usuario_apellido'],
                    'email' => $_SESSION['usuario_email']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(['sesion_activa' => false, 'message' => 'No hay sesión activa.']);
        }
    }
}
?>