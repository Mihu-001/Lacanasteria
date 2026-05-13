<?php
require_once 'models/Proveedor.php';
require_once 'middleware/AuthMiddleware.php';

class ProveedorController {
    private $db;
    private $proveedor;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->proveedor = new Proveedor($this->db);
    }

    public function handleRequest($method, $id) {
        if ($method === 'GET') {
            if ($id) {
                $this->getOne($id);
            } else {
                $this->getAll();
            }
        } elseif ($method === 'POST') {
            AuthMiddleware::authorizeAdmin();
            $this->create();
        } elseif ($method === 'PUT') {
            AuthMiddleware::authorizeAdmin();
            $this->update($id);
        } elseif ($method === 'DELETE') {
            AuthMiddleware::authorizeAdmin();
            $this->delete($id);
        } else {
            Response::json('error', 'Método no soportado', null, 405);
        }
    }

    private function getAll() {
        $stmt = $this->proveedor->readAll();
        $proveedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Response::json('success', 'Proveedores obtenidos', $proveedores);
    }

    private function getOne($id) {
        $stmt = $this->proveedor->readOne($id);
        if ($stmt->rowCount() > 0) {
            Response::json('success', 'Proveedor obtenido', $stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            Response::json('error', 'Proveedor no encontrado', null, 404);
        }
    }

    private function create() {
        $data = json_decode(file_get_contents('php://input'));
        if (empty($data->nombre_empresa)) {
            Response::json('error', 'Nombre del proveedor es obligatorio', null, 400);
        }

        $this->proveedor->nombre_empresa = $data->nombre_empresa;
        $this->proveedor->contacto = isset($data->contacto) ? $data->contacto : '';
        $this->proveedor->telefono = isset($data->telefono) ? $data->telefono : '';
        $this->proveedor->email = isset($data->email) ? $data->email : '';

        if ($this->proveedor->create()) {
            Response::json('success', 'Proveedor creado', null, 201);
        }
        Response::json('error', 'No se pudo crear el proveedor', null, 500);
    }

    private function update($id) {
        if (!$id) {
            Response::json('error', 'ID de proveedor requerido', null, 400);
        }

        $data = json_decode(file_get_contents('php://input'));
        $this->proveedor->id = $id;
        $this->proveedor->nombre_empresa = isset($data->nombre_empresa) ? $data->nombre_empresa : '';
        $this->proveedor->contacto = isset($data->contacto) ? $data->contacto : '';
        $this->proveedor->telefono = isset($data->telefono) ? $data->telefono : '';
        $this->proveedor->email = isset($data->email) ? $data->email : '';

        if ($this->proveedor->update()) {
            Response::json('success', 'Proveedor actualizado', null);
        }
        Response::json('error', 'No se pudo actualizar el proveedor', null, 500);
    }

    private function delete($id) {
        if (!$id) {
            Response::json('error', 'ID de proveedor requerido', null, 400);
        }
        $this->proveedor->id = $id;
        if ($this->proveedor->delete()) {
            Response::json('success', 'Proveedor eliminado', null);
        }
        Response::json('error', 'No se pudo eliminar el proveedor', null, 500);
    }
}
