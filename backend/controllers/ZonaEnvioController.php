<?php
require_once 'models/ZonaEnvio.php';
require_once 'middleware/AuthMiddleware.php';

class ZonaEnvioController {
    private $db;
    private $zonaEnvio;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->zonaEnvio = new ZonaEnvio($this->db);
    }

    public function handleRequest($method, $id) {
        if ($method === 'GET') {
            if ($id) {
                $this->getOne($id);
            } else {
                $this->getAll();
            }
        } else {
            Response::json('error', 'Método no soportado', null, 405);
        }
    }

    private function getAll() {
        $stmt = $this->zonaEnvio->readAll();
        $zonas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Response::json('success', 'Zonas de envío obtenidas', $zonas);
    }

    private function getOne($id) {
        $stmt = $this->zonaEnvio->readOne($id);
        if ($stmt->rowCount() > 0) {
            Response::json('success', 'Zona de envío obtenida', $stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            Response::json('error', 'Zona de envío no encontrada', null, 404);
        }
    }
}
