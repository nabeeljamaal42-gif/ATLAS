-- Atlas Hotel Arusha - Database Setup
-- Create database and tables for booking system

-- Create Database
CREATE DATABASE IF NOT EXISTS atlas_hotel;
USE atlas_hotel;

-- Drop existing tables if they exist (for fresh setup)
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;

-- Create Users Table (for future admin use)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'user') DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Rooms Table
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_type VARCHAR(50) NOT NULL,
    description TEXT,
    base_price DECIMAL(10, 2) NOT NULL,
    capacity INT DEFAULT 1,
    amenities JSON,
    image_url VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Bookings Table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_reference VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    guests INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled') DEFAULT 'pending',
    special_requests TEXT,
    source VARCHAR(50),
    payment_status ENUM('unpaid', 'partially_paid', 'paid') DEFAULT 'unpaid',
    payment_method VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes for better query performance
    INDEX idx_email (email),
    INDEX idx_checkin (checkin_date),
    INDEX idx_checkout (checkout_date),
    INDEX idx_status (status),
    INDEX idx_reference (booking_reference),
    INDEX idx_created (created_at)
);

-- Insert Sample Room Data
INSERT INTO rooms (room_type, description, base_price, capacity, amenities, is_available) VALUES
(
    'Single Room',
    'Cozy room perfect for solo travelers. Includes air conditioning, private bathroom, and complimentary Wi-Fi.',
    66752,
    1,
    '["Air Conditioning", "Private Bathroom", "Free Wi-Fi", "Flat-screen TV", "Work Desk"]',
    TRUE
),
(
    'Double Room',
    'Ideal for couples seeking comfort and romance. Spacious room with queen bed and premium amenities.',
    67860,
    2,
    '["Air Conditioning", "Private Bathroom", "Free Wi-Fi", "Flat-screen TV", "King Bed", "Room Service"]',
    TRUE
),
(
    'Twin Room',
    'Great for friends or business travelers. Two comfortable beds with all modern amenities.',
    113750,
    3,
    '["Air Conditioning", "Private Bathroom", "Free Wi-Fi", "Flat-screen TV", "Twin Beds", "Workspace"]',
    TRUE
);

-- Create a View for Booking Statistics
CREATE VIEW booking_stats AS
SELECT 
    DATE(created_at) as booking_date,
    COUNT(*) as total_bookings,
    SUM(total_price) as total_revenue,
    room_type,
    status
FROM bookings
GROUP BY DATE(created_at), room_type, status;

-- Create a View for Occupancy
CREATE VIEW room_occupancy AS
SELECT 
    room_type,
    COUNT(CASE WHEN status IN ('confirmed', 'checked_in') THEN 1 END) as occupied,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
    COUNT(CASE WHEN status = 'checked_out' THEN 1 END) as completed,
    COUNT(*) as total_bookings
FROM bookings
WHERE DATE(checkin_date) = CURDATE()
GROUP BY room_type;

-- Stored Procedure: Get Available Rooms
DELIMITER //
CREATE PROCEDURE GetAvailableRooms(IN check_in DATE, IN check_out DATE)
BEGIN
    SELECT 
        r.id,
        r.room_type,
        r.base_price,
        r.capacity,
        r.amenities,
        COUNT(b.id) as bookings_in_range
    FROM rooms r
    LEFT JOIN bookings b ON r.room_type = b.room_type 
        AND b.status != 'cancelled'
        AND NOT (b.checkout_date < check_in OR b.checkin_date > check_out)
    GROUP BY r.id, r.room_type, r.base_price, r.capacity, r.amenities
    HAVING bookings_in_range = 0
    ORDER BY r.base_price;
END //
DELIMITER ;

-- Stored Procedure: Get Booking Details
DELIMITER //
CREATE PROCEDURE GetBookingByReference(IN ref VARCHAR(50))
BEGIN
    SELECT * FROM bookings WHERE booking_reference = ref LIMIT 1;
END //
DELIMITER ;

-- Stored Procedure: Update Booking Status
DELIMITER //
CREATE PROCEDURE UpdateBookingStatus(IN booking_id INT, IN new_status VARCHAR(50))
BEGIN
    UPDATE bookings 
    SET status = new_status, updated_at = NOW()
    WHERE id = booking_id;
END //
DELIMITER ;

-- Sample Data Inserts (Optional - for testing)
-- Uncomment to insert sample bookings for testing

/*
INSERT INTO bookings (
    booking_reference, 
    name, 
    email, 
    phone, 
    room_type, 
    checkin_date, 
    checkout_date, 
    guests, 
    total_price, 
    status,
    source
) VALUES
(
    'ATL-001',
    'John Doe',
    'john@example.com',
    '+255755033530',
    'Double Room',
    DATE_ADD(CURDATE(), INTERVAL 7 DAY),
    DATE_ADD(CURDATE(), INTERVAL 9 DAY),
    2,
    135720,
    'confirmed',
    'website'
);
*/

-- Create Admin User (Optional - for future dashboard)
-- Password should be hashed in production using PHP password_hash()
/*
INSERT INTO users (username, email, password_hash, role) VALUES
(
    'admin',
    'admin@atlashotel.com',
    '$2y$10$...hash...',
    'admin'
);
*/

-- Display confirmation
SELECT "Database setup completed successfully!" as status;
SELECT COUNT(*) as total_rooms FROM rooms;
SELECT COUNT(*) as total_bookings FROM bookings;
