<?php
namespace app\config;

class Database {
    private $host = 'localhost';
    private $port = '3306';
    private $db_name = 'cv_ranker';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name}";
            $this->conn = new \PDO($dsn, $this->username, $this->password);
            
            // Set PDO attributes for proper error handling
            $this->conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            
            // Set character encoding
            $this->conn->exec("SET NAMES 'utf8'");
            $this->conn->exec("SET CHARACTER SET utf8");
            $this->conn->exec("SET SESSION sql_mode = 'STRICT_ALL_TABLES'");
            
        } catch(\PDOException $e) {
            // More detailed error message
            echo "Connection failed: " . $e->getMessage();
            error_log("Database error: " . $e->getMessage());
        }
        
        return $this->conn;
    }
}