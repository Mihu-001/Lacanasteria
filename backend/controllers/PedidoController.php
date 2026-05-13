<?php
require_once 'models/Pedido.php';
require_once 'middleware/AuthMiddleware.php';

class PedidoController {
    private $db;
    private $pedido;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->pedido = new Pedido($this->db);
    }

    public function handleRequest($method, $action_or_id, $id2) {
        $usuario = AuthMiddleware::authenticate();

        if ($method === 'POST' && !$action_or_id) {
            $this->create($usuario->id);
        } elseif ($method === 'GET' && $action_or_id === 'usuario' && $id2) {
            $this->getByUsuario($usuario, $id2);
        } elseif ($method === 'GET' && $action_or_id && is_numeric($action_or_id)) {
            $this->getOne($usuario, $action_or_id);
        } elseif ($method === 'PUT' && $action_or_id === 'estado' && $id2) {
            AuthMiddleware::authorizeAdmin();
            $this->updateEstado($id2);
        } else {
            Response::json('error', 'Endpoint no implementado o método no soportado', null, 405);
        }
    }

    private function create($usuario_id) {
        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data['items']) || empty($data['direccion_envio']) || empty($data['total'])) {
            Response::json('error', 'Datos del pedido incompletos', null, 400);
        }

        try {
            $pedido_id = $this->pedido->create(
                $usuario_id, 
                $data['total'], 
                $data['direccion_envio'], 
                isset($data['zona_envio_id']) ? $data['zona_envio_id'] : null, 
                isset($data['costo_envio']) ? $data['costo_envio'] : 0, 
                $data['items']
            );
            
            Response::json('success', 'Pedido creado exitosamente', ['pedido_id' => $pedido_id], 201);
        } catch (Exception $e) {
            Response::json('error', 'Error al procesar el pedido: ' . $e->getMessage(), null, 500);
        }
    }

    private function getByUsuario($usuario, $usuario_id) {
        if ($usuario->rol !== 'admin' && intval($usuario->id) !== intval($usuario_id)) {
            Response::json('error', 'Acceso denegado a pedidos de otro usuario', null, 403);
        }

        $pedidos = $this->pedido->readByUsuario($usuario_id);
        Response::json('success', 'Pedidos del usuario obtenidos', $pedidos);
    }

    private function getOne($usuario, $pedido_id) {
        $pedido = $this->pedido->readOne($pedido_id);
        if (!$pedido) {
            Response::json('error', 'Pedido no encontrado', null, 404);
        }

        if ($usuario->rol !== 'admin' && intval($usuario->id) !== intval($pedido['usuario_id'])) {
            Response::json('error', 'Acceso denegado a este pedido', null, 403);
        }

        Response::json('success', 'Pedido obtenido', $pedido);
    }

    private function updateEstado($pedido_id) {
        $data = json_decode(file_get_contents('php://input'));
        if (empty($data->estado)) {
            Response::json('error', 'Estado del pedido es obligatorio', null, 400);
        }

        try {
            if ($this->pedido->updateEstado($pedido_id, $data->estado)) {
                Response::json('success', 'Estado del pedido actualizado', null);
            } else {
                Response::json('error', 'No se pudo actualizar el estado', null, 500);
            }
        } catch (Exception $e) {
            Response::json('error', 'Error al actualizar el estado: ' . $e->getMessage(), null, 400);
        }
    }
}
