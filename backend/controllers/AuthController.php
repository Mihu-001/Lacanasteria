<?php
require_once 'models/Usuario.php';
require_once 'middleware/AuthMiddleware.php';

class AuthController {
    private $db;
    private $usuario;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->usuario = new Usuario($this->db);
    }

    public function handleRequest($method, $action) {
        if ($method === 'POST' && $action === 'register') {
            $this->register();
        } elseif ($method === 'POST' && $action === 'login') {
            $this->login();
        } elseif ($method === 'GET' && $action === 'profile') {
            $this->profile();
        } else {
            Response::json('error', 'Endpoint o método no soportado', null, 405);
        }
    }

    private function register() {
        $data = json_decode(file_get_contents("php://input"));
        
        if (empty($data->nombre) || empty($data->email) || empty($data->password)) {
            Response::json('error', 'Datos incompletos', null, 400);
        }

        $this->usuario->email = $data->email;
        if ($this->usuario->emailExists()) {
            Response::json('error', 'El email ya está registrado', null, 400);
        }

        $this->usuario->nombre = $data->nombre;
        $this->usuario->password_hash = password_hash($data->password, PASSWORD_BCRYPT);
        $this->usuario->telefono = isset($data->telefono) ? $data->telefono : '';

        if ($this->usuario->create()) {
            Response::json('success', 'Usuario registrado exitosamente', null, 201);
        } else {
            Response::json('error', 'No se pudo registrar el usuario', null, 503);
        }
    }

    private function login() {
        $data = json_decode(file_get_contents("php://input"));
        
        if (empty($data->email) || empty($data->password)) {
            Response::json('error', 'Email o contraseña vacíos', null, 400);
        }

        $this->usuario->email = $data->email;
        if ($this->usuario->emailExists() && password_verify($data->password, $this->usuario->password_hash)) {
            // Generar un token simple (para la demo)
            $token = base64_encode(json_encode(['id' => $this->usuario->id, 'rol' => $this->usuario->rol, 'time' => time()]));
            
            Response::json('success', 'Login exitoso', [
                'token' => $token,
                'usuario' => [
                    'id' => $this->usuario->id,
                    'nombre' => $this->usuario->nombre,
                    'rol' => $this->usuario->rol
                ]
            ]);
        } else {
            Response::json('error', 'Credenciales incorrectas', null, 401);
        }
    }

    private function profile() {
        $payload = AuthMiddleware::authenticate();
        $this->usuario->id = $payload->id;

        if ($this->usuario->readOne()) {
            Response::json('success', 'Perfil del usuario obtenido', [
                'id' => $this->usuario->id,
                'nombre' => $this->usuario->nombre,
                'email' => $this->usuario->email,
                'rol' => $this->usuario->rol,
                'telefono' => $this->usuario->telefono
            ]);
        }

        Response::json('error', 'No se encontró el usuario', null, 404);
    }
}
