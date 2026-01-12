-- Updated Database Schema for Studio Booking System with Admin Panel
-- database_schema_with_admin.sql

CREATE DATABASE IF NOT EXISTS studio;
USE studio;

-- Studios Table
CREATE TABLE IF NOT EXISTS studios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    location VARCHAR(255),
    image VARCHAR(500) DEFAULT 'https://via.placeholder.com/400x200?text=Studio',
    price DECIMAL(10, 2) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(50) UNIQUE NOT NULL,
    studio_id INT NOT NULL,
    customer_name VARCHAR(255),
    customer_email VARCHAR(255),
    customer_phone VARCHAR(20),
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    billplz_bill_id VARCHAR(100),
    transaction_id VARCHAR(100),
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE CASCADE,
    INDEX idx_booking_date (booking_date),
    INDEX idx_booking_time (booking_time),
    INDEX idx_status (status),
    INDEX idx_billplz (billplz_bill_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    role ENUM('admin', 'super_admin') DEFAULT 'admin',
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Sample Studios
INSERT INTO studios (name, description, location, image, price, status) VALUES
('Studio A - Classic', 'Studio klasik dengan pencahayaan profesional dan backdrop putih. Sesuai untuk portrait dan family photoshoot.', 'Kuala Lumpur', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400', 150.00, 'active'),
('Studio B - Modern', 'Studio moden dengan peralatan terkini dan set backdrop pelbagai warna. Ideal untuk fashion dan commercial shoot.', 'Petaling Jaya', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400', 200.00, 'active'),
('Studio C - Outdoor', 'Studio outdoor dengan konsep taman dan natural lighting. Perfect untuk pre-wedding dan lifestyle photography.', 'Shah Alam', 'https://images.unsplash.com/photo-1452780212940-6f5c0d14d848?w=400', 180.00, 'active'),
('Studio D - Premium', 'Studio premium dengan konsep luxury dan peralatan high-end. Termasuk makeup room dan changing area.', 'Mont Kiara', 'https://images.unsplash.com/photo-1560024966-039ad9fdacaa?w=400', 300.00, 'active'),
('Studio E - Minimalist', 'Studio minimalis dengan konsep clean dan simple. Sesuai untuk product photography dan portrait.', 'Subang Jaya', 'https://images.unsplash.com/photo-1597218868981-1b68e15f0065?w=400', 120.00, 'active'),
('Studio F - Creative', 'Studio kreatif dengan props dan backdrop unik. Ideal untuk creative photoshoot dan content creation.', 'Damansara', 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400', 220.00, 'active');

-- Insert Default Admin
-- Username: admin
-- Password: admin123
INSERT INTO admins (username, password, name, email, role, status) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@studiobooking.com', 'super_admin', 'active');

-- Note: Password is hashed using PHP password_hash('admin123', PASSWORD_DEFAULT)
-- To create new admin password hash, use: echo password_hash('your_password', PASSWORD_DEFAULT);

-- Insert Sample Bookings for Testing
INSERT INTO bookings (booking_id, studio_id, customer_name, customer_email, customer_phone, booking_date, booking_time, amount, status, payment_status) VALUES
('BK' + UNIX_TIMESTAMP() + 1001, 1, 'Ahmad bin Ali', 'ahmad@email.com', '60123456789', '2026-01-20', '10:00:00', 150.00, 'confirmed', 'paid'),
('BK' + UNIX_TIMESTAMP() + 1002, 2, 'Siti Nurhaliza', 'siti@email.com', '60129876543', '2026-01-22', '14:00:00', 200.00, 'pending', 'pending'),
('BK' + UNIX_TIMESTAMP() + 1003, 3, 'Muhammad Hafiz', 'hafiz@email.com', '60121234567', '2026-01-25', '11:00:00', 180.00, 'confirmed', 'paid'),
('BK' + UNIX_TIMESTAMP() + 1004, 4, 'Nurul Izzah', 'nurul@email.com', '60127654321', '2026-01-28', '15:00:00', 300.00, 'pending', 'pending'),
('BK' + UNIX_TIMESTAMP() + 1005, 5, 'Azlan Shah', 'azlan@email.com', '60126543210', '2026-02-01', '09:00:00', 120.00, 'confirmed', 'paid');

-- Create indexes for better performance
CREATE INDEX idx_studio_status ON studios(status);
CREATE INDEX idx_booking_studio ON bookings(studio_id, booking_date, booking_time);
CREATE INDEX idx_booking_customer ON bookings(customer_email);

-- View untuk melihat bookings dengan details
CREATE OR REPLACE VIEW booking_details AS
SELECT 
    b.id,
    b.booking_id,
    b.customer_name,
    b.customer_email,
    b.customer_phone,
    b.booking_date,
    b.booking_time,
    b.amount,
    b.status,
    b.payment_status,
    b.transaction_id,
    b.paid_at,
    b.created_at,
    s.name AS studio_name,
    s.location AS studio_location,
    s.price AS studio_price
FROM bookings b
INNER JOIN studios s ON b.studio_id = s.id
ORDER BY b.created_at DESC;

-- View untuk studio performance
CREATE OR REPLACE VIEW studio_performance AS
SELECT 
    s.id,
    s.name,
    s.location,
    s.price,
    COUNT(b.id) as total_bookings,
    SUM(CASE WHEN b.status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings,
    SUM(CASE WHEN b.payment_status = 'paid' THEN b.amount ELSE 0 END) as total_revenue
FROM studios s
LEFT JOIN bookings b ON s.id = b.studio_id
GROUP BY s.id, s.name, s.location, s.price
ORDER BY total_revenue DESC;