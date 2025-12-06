-- MediConnect Database Schema
-- Run this SQL in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS mediconnect;
USE mediconnect;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (password: admin123)
INSERT INTO admin (username, email, password) VALUES 
('admin', 'admin@mediconnect.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Hospitals Table
CREATE TABLE IF NOT EXISTS hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    category ENUM('General', 'Specialty', 'Clinic', 'Emergency', 'Diagnostic') NOT NULL,
    image VARCHAR(255) DEFAULT 'default-hospital.jpg',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Hospitals
INSERT INTO hospitals (name, address, city, phone, category) VALUES
('City General Hospital', '123 Main Street', 'New York', '555-0101', 'General'),
('Heart Care Center', '456 Oak Avenue', 'Los Angeles', '555-0102', 'Specialty'),
('Quick Care Clinic', '789 Pine Road', 'Chicago', '555-0103', 'Clinic'),
('Emergency Medical Center', '321 Elm Street', 'Houston', '555-0104', 'Emergency'),
('DiagnoLab Diagnostics', '654 Maple Drive', 'Phoenix', '555-0105', 'Diagnostic'),
('Metro Health Hospital', '987 Cedar Lane', 'New York', '555-0106', 'General'),
('Children\'s Specialty Center', '147 Birch Way', 'Los Angeles', '555-0107', 'Specialty'),
('Wellness Clinic Plus', '258 Spruce Court', 'Chicago', '555-0108', 'Clinic');

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    hospital_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Medical Reports Table
CREATE TABLE IF NOT EXISTS medical_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    report_name VARCHAR(200) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size INT NOT NULL,
    description TEXT,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Health Tips Table
CREATE TABLE IF NOT EXISTS health_tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(100),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Health Tips
INSERT INTO health_tips (title, content, category) VALUES
('Stay Hydrated', 'Drink at least 8 glasses of water daily. Proper hydration helps maintain body temperature, removes waste, and lubricates joints.', 'General Health'),
('Regular Exercise', 'Aim for at least 30 minutes of moderate exercise daily. Walking, swimming, or cycling can improve cardiovascular health.', 'Fitness'),
('Healthy Diet', 'Include fruits, vegetables, whole grains, and lean proteins in your diet. Limit processed foods and sugary drinks.', 'Nutrition'),
('Quality Sleep', 'Adults need 7-9 hours of sleep per night. Good sleep improves memory, mood, and immune function.', 'Wellness'),
('Stress Management', 'Practice relaxation techniques like deep breathing, meditation, or yoga to manage stress effectively.', 'Mental Health'),
('Regular Check-ups', 'Schedule annual health check-ups to detect potential health issues early and maintain optimal health.', 'Prevention');

-- Contact Messages Table (Optional)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_hospitals_city ON hospitals(city);
CREATE INDEX idx_appointments_user ON appointments(user_id);
CREATE INDEX idx_appointments_date ON appointments(appointment_date);
CREATE INDEX idx_reports_user ON medical_reports(user_id);
