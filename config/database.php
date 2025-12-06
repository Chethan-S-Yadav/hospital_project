<?php
/**
 * Database Configuration File
 * MediConnect - Smart Health Assistance Portal
 */

// Database credentials
define('DB_HOST', 'sql102.infinityfree.com');
define('DB_USER', 'if0_38710829');
define('DB_PASS', 'BTZTreAodd6Wl');
define('DB_NAME', 'if0_38710829_mediconnect');

// Create database connection
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    
    private $conn;
    private $error;
    
    public function __construct() {
        $this->connect();
    }
    
    // Connect to database
    private function connect() {
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            // Set charset to utf8mb4
            $this->conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            die("Database Error: " . $this->error);
        }
    }
    
    // Get connection
    public function getConnection() {
        return $this->conn;
    }
    
    // Close connection
    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Initialize database connection
$database = new Database();
$conn = $database->getConnection();
?>
