<?php
require_once 'models/Producto.php';
require_once 'middleware/AuthMiddleware.php';

class ProductoController {
    private $db;
    private $producto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->producto = new Producto($this->db);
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
        $stmt = $this->producto->readAll();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $productos_arr = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Formatting price to match output expectations
                $row['precio'] = (float)$row['precio'];
                $row['stock_disponible'] = (int)$row['stock_disponible'];
                array_push($productos_arr, $row);
            }
            Response::json('success', 'Productos obtenidos', $productos_arr);
        } else {
            Response::json('success', 'No hay productos', []);
        }
    }

    private function getOne($id) {
        $stmt = $this->producto->readOne($id);
        $num = $stmt->rowCount();

        if ($num > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $row['precio'] = (float)$row['precio'];
            $row['stock_disponible'] = (int)$row['stock_disponible'];
            Response::json('success', 'Producto obtenido', $row);
        } else {
            Response::json('error', 'Producto no encontrado', null, 404);
        }
    }

    private function create() {
        $data = json_decode(file_get_contents('php://input'));

        if (empty($data->sku) || empty($data->nombre) || !isset($data->precio)) {
            Response::json('error', 'SKU, nombre y precio son obligatorios', null, 400);
        }

        $this->producto->sku = $data->sku;
        $this->producto->nombre = $data->nombre;
        $this->producto->slug = isset($data->slug) ? $data->slug : strtolower(str_replace(' ', '-', $data->nombre));
        $this->producto->descripcion = isset($data->descripcion) ? $data->descripcion : '';
        $this->producto->precio = $data->precio;
        $this->producto->stock_disponible = isset($data->stock_disponible) ? $data->stock_disponible : 0;
        $this->producto->stock_real = isset($data->stock_real) ? $data->stock_real : $this->producto->stock_disponible;
        $this->producto->categoria_id = isset($data->categoria_id) ? $data->categoria_id : null;
        $this->producto->proveedor_id = isset($data->proveedor_id) ? $data->proveedor_id : null;

        if ($this->producto->create()) {
            Response::json('success', 'Producto creado', null, 201);
        }
        Response::json('error', 'No se pudo crear el producto', null, 500);
    }

    private function update($id) {
        if (!$id) {
            Response::json('error', 'ID de producto requerido', null, 400);
        }

        $data = json_decode(file_get_contents('php://input'));
        $this->producto->id = $id;
        $this->producto->sku = isset($data->sku) ? $data->sku : '';
        $this->producto->nombre = isset($data->nombre) ? $data->nombre : '';
        $this->producto->slug = isset($data->slug) ? $data->slug : strtolower(str_replace(' ', '-', $this->producto->nombre));
        $this->producto->descripcion = isset($data->descripcion) ? $data->descripcion : '';
        $this->producto->precio = isset($data->precio) ? $data->precio : 0;
        $this->producto->stock_disponible = isset($data->stock_disponible) ? $data->stock_disponible : 0;
        $this->producto->stock_real = isset($data->stock_real) ? $data->stock_real : $this->producto->stock_disponible;
        $this->producto->categoria_id = isset($data->categoria_id) ? $data->categoria_id : null;
        $this->producto->proveedor_id = isset($data->proveedor_id) ? $data->proveedor_id : null;

        if ($this->producto->update()) {
            Response::json('success', 'Producto actualizado', null);
        }
        Response::json('error', 'No se pudo actualizar el producto', null, 500);
    }

    private function delete($id) {
        if (!$id) {
            Response::json('error', 'ID de producto requerido', null, 400);
        }
        $this->producto->id = $id;
        if ($this->producto->delete()) {
            Response::json('success', 'Producto eliminado', null);
        }
        Response::json('error', 'No se pudo eliminar el producto', null, 500);
    }
}
