<?php
/**
 * Debug Admin Login
 * MediConnect - Smart Health Assistance Portal
 */
require_once '../config/functions.php';

echo "<h2>Admin Login Debug</h2>";

// Test database connection
echo "<h3>1. Database Connection</h3>";
if ($conn) {
    echo "✓ Database connected successfully<br>";
} else {
    echo "✗ Database connection failed<br>";
    die();
}

// Check if admin table exists
echo "<h3>2. Admin Table Check</h3>";
$result = $conn->query("SHOW TABLES LIKE 'admin'");
if ($result && $result->num_rows > 0) {
    echo "✓ Admin table exists<br>";
} else {
    echo "✗ Admin table does not exist<br>";
    echo "Please run the database.sql file in phpMyAdmin<br>";
    die();
}

// Check admin records
echo "<h3>3. Admin Records</h3>";
$result = $conn->query("SELECT id, username, email, password FROM admin");
if ($result && $result->num_rows > 0) {
    echo "✓ Found " . $result->num_rows . " admin record(s)<br>";
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Username: " . $row['username'] . " | Email: " . $row['email'] . "<br>";
        echo "Password Hash: " . substr($row['password'], 0, 20) . "...<br>";
    }
} else {
    echo "✗ No admin records found<br>";
    die();
}

// Test password verification
echo "<h3>4. Password Verification Test</h3>";
$testPassword = 'admin123';
$result = $conn->query("SELECT * FROM admin WHERE username = 'admin'");
if ($result && $result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "Testing password: 'admin123'<br>";
    echo "Stored hash: " . $admin['password'] . "<br>";
    
    // Test with password_verify
    if (password_verify($testPassword, $admin['password'])) {
        echo "✓ Password verification successful with password_verify()<br>";
    } else {
        echo "✗ Password verification failed with password_verify()<br>";
        
        // Try creating a new hash
        echo "<br><strong>Creating new hash for 'admin123':</strong><br>";
        $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
        echo "New hash: " . $newHash . "<br>";
        
        // Update the admin password
        $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = 'admin'");
        $stmt->bind_param("s", $newHash);
        if ($stmt->execute()) {
            echo "✓ Password updated successfully! Please try logging in again.<br>";
        } else {
            echo "✗ Failed to update password<br>";
        }
    }
    
    // Test with verifyPassword function
    if (verifyPassword($testPassword, $admin['password'])) {
        echo "✓ Password verification successful with verifyPassword()<br>";
    } else {
        echo "✗ Password verification failed with verifyPassword()<br>";
    }
} else {
    echo "✗ Admin user not found<br>";
}

// Test session
echo "<h3>5. Session Test</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✓ Session is active<br>";
    echo "Session ID: " . session_id() . "<br>";
} else {
    echo "✗ Session is not active<br>";
}

echo "<br><hr><br>";
echo "<a href='login.php'>Go to Admin Login</a>";
?>