<?php

class Pedido {
    private $conn;
    private $table_name = "pedidos";
    private $table_detalle = "detalle_pedidos";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($usuario_id, $total, $direccion, $zona_id, $costo_envio, $items) {
        try {
            $this->conn->beginTransaction();

            // 1. Create Pedido
            $query = "INSERT INTO " . $this->table_name . " 
                    (usuario_id, total, direccion_envio, zona_envio_id, costo_envio) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$usuario_id, $total, $direccion, $zona_id, $costo_envio]);
            $pedido_id = $this->conn->lastInsertId();

            // 2. Create Detalle & Reduce Stock
            require_once 'Producto.php';
            $productoModel = new Producto($this->conn);

            foreach($items as $item) {
                // Insert Detalle
                $query_det = "INSERT INTO " . $this->table_detalle . " 
                            (pedido_id, producto_id, cantidad, precio_unitario) 
                            VALUES (?, ?, ?, ?)";
                $stmt_det = $this->conn->prepare($query_det);
                $stmt_det->execute([$pedido_id, $item['producto_id'], $item['cantidad'], $item['precio']]);

                // Reduce stock
                $reduced = $productoModel->reduceStock($item['producto_id'], $item['cantidad']);
                if (!$reduced) {
                    throw new Exception("No hay stock suficiente para el producto ID: " . $item['producto_id']);
                }
            }

            $this->conn->commit();
            return $pedido_id;

        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function readByUsuario($usuario_id) {
        $query = "SELECT p.*, z.nombre AS zona_nombre, z.costo AS costo_envio 
                FROM " . $this->table_name . " p
                LEFT JOIN zonas_envio z ON p.zona_envio_id = z.id
                WHERE p.usuario_id = ?
                ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$usuario_id]);
        $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($pedidos as &$pedido) {
            $pedido['items'] = $this->getDetalle($pedido['id']);
        }

        return $pedidos;
    }

    public function readOne($id) {
        $query = "SELECT p.*, z.nombre AS zona_nombre, z.costo AS costo_envio 
                FROM " . $this->table_name . " p
                LEFT JOIN zonas_envio z ON p.zona_envio_id = z.id
                WHERE p.id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($pedido) {
            $pedido['items'] = $this->getDetalle($pedido['id']);
        }
        return $pedido;
    }

    public function updateEstado($pedido_id, $estado) {
        $allowedStates = ['pendiente', 'pagado', 'en_preparacion', 'enviado', 'entregado', 'cancelado'];
        if (!in_array($estado, $allowedStates)) {
            throw new Exception('Estado de pedido inválido');
        }

        $query = "UPDATE " . $this->table_name . " SET estado = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$estado, $pedido_id]);
    }

    public function getDetalle($pedido_id) {
        $query = "SELECT dp.*, pr.nombre as producto_nombre, pr.sku 
                FROM " . $this->table_detalle . " dp
                LEFT JOIN productos pr ON dp.producto_id = pr.id
                WHERE dp.pedido_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$pedido_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
