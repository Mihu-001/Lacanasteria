<?php

class Database {
    // Database credentials. These could be moved to env vars in production.
    private $host = "158.23.164.46";
    private $db_name = "la_canasteria_beta";
    private $username = "administradorBD";
    private $password = "BD_lacanasteria";
    public $conn; 

    // Get the database connection
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            // For production, log error instead of outputting
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
