<?php
/**
 * Helper Functions File
 * MediConnect - Smart Health Assistance Portal
 */

require_once 'database.php';
require_once 'session.php';

// Sanitize input
function sanitize($data) {
    $conn = getDBConnection();
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    if ($conn) {
        $data = $conn->real_escape_string($data);
    }
    return $data;
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate phone
function validatePhone($phone) {
    return preg_match('/^[0-9]{10,15}$/', preg_replace('/[^0-9]/', '', $phone));
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Generate random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Format date
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

// Format time
function formatTime($time, $format = 'h:i A') {
    return date($format, strtotime($time));
}

// Get user by ID
function getUserById($id) {
    $conn = getDBConnection();
    if (!$conn) return null;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    if (!$stmt) return null;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get user by email
function getUserByEmail($email) {
    $conn = getDBConnection();
    if (!$conn) return null;
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    if (!$stmt) return null;
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get all hospitals
function getAllHospitals($status = 'active') {
    $conn = getDBConnection();
    if (!$conn) return null;
    $stmt = $conn->prepare("SELECT * FROM hospitals WHERE status = ? ORDER BY name");
    if (!$stmt) return null;
    $stmt->bind_param("s", $status);
    $stmt->execute();
    return $stmt->get_result();
}

// Get hospitals by city
function getHospitalsByCity($city) {
    $conn = getDBConnection();
    if (!$conn) return null;
    $city = "%$city%";
    $stmt = $conn->prepare("SELECT * FROM hospitals WHERE city LIKE ? AND status = 'active' ORDER BY name");
    if (!$stmt) return null;
    $stmt->bind_param("s", $city);
    $stmt->execute();
    return $stmt->get_result();
}

// Get hospital by ID
function getHospitalById($id) {
    $conn = getDBConnection();
    if (!$conn) return null;
    $stmt = $conn->prepare("SELECT * FROM hospitals WHERE id = ?");
    if (!$stmt) return null;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get user appointments
function getUserAppointments($userId) {
    $conn = getDBConnection();
    if (!$conn) return null;
    $stmt = $conn->prepare("
        SELECT a.*, h.name as hospital_name, h.address as hospital_address, h.phone as hospital_phone 
        FROM appointments a 
        JOIN hospitals h ON a.hospital_id = h.id 
        WHERE a.user_id = ? 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    if (!$stmt) return null;
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result();
}

// Get user reports
function getUserReports($userId) {
    $conn = getDBConnection();
    if (!$conn) return null;
    $stmt = $conn->prepare("SELECT * FROM medical_reports WHERE user_id = ? ORDER BY upload_date DESC");
    if (!$stmt) return null;
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result();
}

// Get health tips
function getHealthTips($limit = null) {
    $conn = getDBConnection();
    if (!$conn) return null;
    $sql = "SELECT * FROM health_tips ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    $result = $conn->query($sql);
    return $result;
}

// Upload file
function uploadFile($file, $targetDir, $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png']) {
    $fileName = basename($file['name']);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $fileSize = $file['size'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    // Check file type
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Check file size
    if ($fileSize > $maxSize) {
        return ['success' => false, 'error' => 'File too large. Maximum size: 5MB'];
    }
    
    // Generate unique filename
    $newFileName = uniqid() . '_' . time() . '.' . $fileType;
    $targetPath = $targetDir . $newFileName;
    
    // Create directory if not exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return [
            'success' => true,
            'fileName' => $newFileName,
            'filePath' => $targetPath,
            'fileType' => $fileType,
            'fileSize' => $fileSize
        ];
    }
    
    return ['success' => false, 'error' => 'Failed to upload file'];
}

// Get status badge class
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'approved':
        case 'completed':
        case 'active':
            return 'bg-success';
        case 'pending':
            return 'bg-warning';
        case 'rejected':
        case 'inactive':
            return 'bg-danger';
        default:
            return 'bg-secondary';
    }
}

// Count records
function countRecords($table, $condition = '') {
    $conn = getDBConnection();
    if (!$conn) return 0;
    $sql = "SELECT COUNT(*) as count FROM $table";
    if ($condition) {
        $sql .= " WHERE $condition";
    }
    $result = $conn->query($sql);
    if (!$result) return 0;
    $row = $result->fetch_assoc();
    return $row['count'] ?? 0;
}
?>
