<?php
require_once 'config/database.php';

try {
    // Test connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "Database connected successfully!<br>";

    // Check if admin table exists
    $result = $conn->query("SHOW TABLES LIKE 'admin'");
    if ($result->num_rows > 0) {
        echo "Admin table exists!<br>";

        // Check if admin user exists
        $result = $conn->query("SELECT * FROM admin");
        if ($result->num_rows > 0) {
            echo "Admin users found: " . $result->num_rows . "<br>";
            while ($row = $result->fetch_assoc()) {
                echo "Username: " . $row['username'] . "<br>";
            }
        } else {
            echo "No admin users found!<br>";
        }
    } else {
        echo "Admin table does not exist!<br>";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>