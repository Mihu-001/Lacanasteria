<?php

class Proveedor {
    private $conn;
    private $table_name = "proveedores";

    public $id;
    public $nombre_empresa;
    public $contacto;
    public $telefono;
    public $email;
    public $es_activo;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE es_activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? AND es_activo = 1 LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                (nombre_empresa, contacto, telefono, email) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        $this->nombre_empresa = htmlspecialchars(strip_tags($this->nombre_empresa));
        $this->contacto = htmlspecialchars(strip_tags($this->contacto));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->email = htmlspecialchars(strip_tags($this->email));

        return $stmt->execute([
            $this->nombre_empresa,
            $this->contacto,
            $this->telefono,
            $this->email
        ]);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET 
                nombre_empresa = ?,
                contacto = ?,
                telefono = ?,
                email = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $this->nombre_empresa = htmlspecialchars(strip_tags($this->nombre_empresa));
        $this->contacto = htmlspecialchars(strip_tags($this->contacto));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->email = htmlspecialchars(strip_tags($this->email));

        return $stmt->execute([
            $this->nombre_empresa,
            $this->contacto,
            $this->telefono,
            $this->email,
            $this->id
        ]);
    }

    public function delete() {
        $query = "UPDATE " . $this->table_name . " SET es_activo = 0 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->id]);
    }
}
