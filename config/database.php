<?php
/**
 * Database Connection Class
 * 
 * This class uses the centralized configuration system to connect to the database.
 * Environment-specific settings are automatically loaded from config/config.php
 * 
 * To change database credentials:
 * - Local: Edit .env file in project root
 * - Production: Upload .env file with production credentials to server
 */

// Load centralized configuration
require_once __DIR__ . '/config.php';

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn;

    public function __construct() {
        // Use configuration constants from config.php
        $this->host = DB_HOST;
        $this->db_name = DB_NAME;
        $this->username = DB_USER;
        $this->password = DB_PASS;
    }

    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=".$this->host.";dbname=".$this->db_name.";charset=utf8mb4",
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                )
            );
        } catch(PDOException $e) {
            die("Database connection error: " . $e->getMessage());
        }

        return $this->conn;
    }
}
?>