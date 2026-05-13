<?php
require_once 'models/Categoria.php';
require_once 'middleware/AuthMiddleware.php';

class CategoriaController {
    private $db;
    private $categoria;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->categoria = new Categoria($this->db);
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
        $stmt = $this->categoria->readAll();
        $categorias_arr = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Response::json('success', 'Categorías obtenidas', $categorias_arr);
    }

    private function getOne($id) {
        $stmt = $this->categoria->readOne($id);
        if ($stmt->rowCount() > 0) {
            Response::json('success', 'Categoría obtenida', $stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            Response::json('error', 'Categoría no encontrada', null, 404);
        }
    }

    private function create() {
        $data = json_decode(file_get_contents('php://input'));
        if (empty($data->nombre)) {
            Response::json('error', 'Nombre de categoría es obligatorio', null, 400);
        }

        $this->categoria->nombre = $data->nombre;
        $this->categoria->descripcion = isset($data->descripcion) ? $data->descripcion : '';

        if ($this->categoria->create()) {
            Response::json('success', 'Categoría creada', null, 201);
        }
        Response::json('error', 'No se pudo crear la categoría', null, 500);
    }

    private function update($id) {
        if (!$id) {
            Response::json('error', 'ID de categoría requerido', null, 400);
        }

        $data = json_decode(file_get_contents('php://input'));
        $this->categoria->id = $id;
        $this->categoria->nombre = isset($data->nombre) ? $data->nombre : '';
        $this->categoria->descripcion = isset($data->descripcion) ? $data->descripcion : '';

        if ($this->categoria->update()) {
            Response::json('success', 'Categoría actualizada', null);
        }
        Response::json('error', 'No se pudo actualizar la categoría', null, 500);
    }

    private function delete($id) {
        if (!$id) {
            Response::json('error', 'ID de categoría requerido', null, 400);
        }
        $this->categoria->id = $id;
        if ($this->categoria->delete()) {
            Response::json('success', 'Categoría eliminada', null);
        }
        Response::json('error', 'No se pudo eliminar la categoría', null, 500);
    }
}
