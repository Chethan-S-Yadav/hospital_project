<?php
/**
 * Database Configuration File
 * MediConnect - Smart Health Assistance Portal
 */

// Database credentials - Localhost (XAMPP)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mediconnect');

// Create database connection
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    
    private $conn = null;
    private $error = null;
    private $connected = false;
    
    public function __construct() {
        // Don't connect automatically - use lazy loading
    }
    
    // Connect to database
    public function connect() {
        if ($this->connected && $this->conn !== null) {
            return $this->conn;
        }
        
        // Suppress warnings and handle errors gracefully
        $oldErrorReporting = error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
        
        try {
            // Use @ to suppress mysqli constructor warnings
            $this->conn = @new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            
            // Restore error reporting
            error_reporting($oldErrorReporting);
            
            if ($this->conn->connect_error) {
                $this->error = "Connection failed: " . $this->conn->connect_error;
                $this->conn = null;
                $this->connected = false;
                return null;
            }
            
            // Set charset to utf8mb4
            $this->conn->set_charset("utf8mb4");
            $this->connected = true;
            $this->error = null;
            
            return $this->conn;
            
        } catch (Exception $e) {
            // Restore error reporting
            error_reporting($oldErrorReporting);
            $this->error = "Database connection error: " . $e->getMessage();
            $this->conn = null;
            $this->connected = false;
            return null;
        }
    }
    
    // Get connection (lazy load)
    public function getConnection() {
        if ($this->conn === null || !$this->connected) {
            return $this->connect();
        }
        return $this->conn;
    }
    
    // Check if connected
    public function isConnected() {
        return $this->connected && $this->conn !== null;
    }
    
    // Get error message
    public function getError() {
        return $this->error;
    }
    
    // Close connection
    public function closeConnection() {
        if ($this->conn && $this->connected) {
            $this->conn->close();
            $this->conn = null;
            $this->connected = false;
        }
    }
}

// Initialize database connection (lazy loading - won't connect until first use)
$database = new Database();
$conn = null; // Will be set when connection is needed

// Helper function to get database connection
function getDBConnection() {
    global $database, $conn;
    if ($conn === null) {
        $conn = $database->getConnection();
    }
    return $conn;
}

// Helper function to check if database is available
function isDatabaseAvailable() {
    global $database;
    return $database->isConnected();
}
?>
