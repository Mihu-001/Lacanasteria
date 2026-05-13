<?php

class Producto {
    private $conn;
    private $table_name = "productos";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT p.*, c.nombre as categoria_nombre 
                FROM " . $this->table_name . " p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.es_activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne($id) {
        $query = "SELECT p.*, c.nombre as categoria_nombre 
                FROM " . $this->table_name . " p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = ? AND p.es_activo = 1 LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                (sku, nombre, slug, descripcion, precio, stock_disponible, stock_real, categoria_id, proveedor_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        $this->sku = htmlspecialchars(strip_tags($this->sku));
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->slug = htmlspecialchars(strip_tags($this->slug));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->precio = floatval($this->precio);
        $this->stock_disponible = intval($this->stock_disponible);
        $this->stock_real = intval($this->stock_real);
        $this->categoria_id = $this->categoria_id ? intval($this->categoria_id) : null;
        $this->proveedor_id = $this->proveedor_id ? intval($this->proveedor_id) : null;

        return $stmt->execute([
            $this->sku,
            $this->nombre,
            $this->slug,
            $this->descripcion,
            $this->precio,
            $this->stock_disponible,
            $this->stock_real,
            $this->categoria_id,
            $this->proveedor_id
        ]);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET 
                sku = ?,
                nombre = ?,
                slug = ?,
                descripcion = ?,
                precio = ?,
                stock_disponible = ?,
                stock_real = ?,
                categoria_id = ?,
                proveedor_id = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $this->sku = htmlspecialchars(strip_tags($this->sku));
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->slug = htmlspecialchars(strip_tags($this->slug));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->precio = floatval($this->precio);
        $this->stock_disponible = intval($this->stock_disponible);
        $this->stock_real = intval($this->stock_real);
        $this->categoria_id = $this->categoria_id ? intval($this->categoria_id) : null;
        $this->proveedor_id = $this->proveedor_id ? intval($this->proveedor_id) : null;

        return $stmt->execute([
            $this->sku,
            $this->nombre,
            $this->slug,
            $this->descripcion,
            $this->precio,
            $this->stock_disponible,
            $this->stock_real,
            $this->categoria_id,
            $this->proveedor_id,
            $this->id
        ]);
    }

    public function delete() {
        $query = "UPDATE " . $this->table_name . " SET es_activo = 0 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->id]);
    }
    
    // Check if stock is available
    public function checkStock($id, $cantidad) {
        $query = "SELECT stock_disponible FROM " . $this->table_name . " WHERE id = ? AND es_activo = 1 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && $row['stock_disponible'] >= $cantidad) {
            return true;
        }
        return false;
    }

    // Reduce stock
    public function reduceStock($id, $cantidad) {
        $query = "UPDATE " . $this->table_name . " SET stock_disponible = stock_disponible - ? WHERE id = ? AND stock_disponible >= ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $cantidad);
        $stmt->bindParam(2, $id);
        $stmt->bindParam(3, $cantidad);
        return $stmt->execute();
    }
}
