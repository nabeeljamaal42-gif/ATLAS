<?php
/**
 * Database Configuration
 * Atlas Hotel Arusha Booking System
 */

// Database Connection Details
define('DB_HOST', 'localhost');      // XAMPP default
define('DB_USER', 'root');           // XAMPP default
define('DB_PASS', '');              // XAMPP default (empty password)
define('DB_NAME', 'atlas_hotel');   // Database name

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Enable error reporting for development (disable in production)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Function to sanitize input
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate phone number (Tanzanian format)
function validatePhone($phone) {
    // Accept various Tanzania phone formats
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return (strlen($phone) >= 10 && strlen($phone) <= 13);
}

// Function to calculate booking price
function calculatePrice($roomType, $checkinDate, $checkoutDate) {
    $prices = [
        'Single Room' => 66752,
        'Double Room' => 67860,
        'Twin Room' => 113750
    ];

    $checkin = new DateTime($checkinDate);
    $checkout = new DateTime($checkoutDate);
    $interval = $checkin->diff($checkout);
    $nights = $interval->days;

    $pricePerNight = isset($prices[$roomType]) ? $prices[$roomType] : 0;
    return $pricePerNight * max($nights, 1);
}

// Function to send notification (can be enhanced with email/SMS)
function sendNotification($booking_data) {
    // This function can be extended to send emails or SMS notifications
    $message = "New Booking Received!\n";
    $message .= "Name: " . $booking_data['name'] . "\n";
    $message .= "Email: " . $booking_data['email'] . "\n";
    $message .= "Phone: " . $booking_data['phone'] . "\n";
    $message .= "Room Type: " . $booking_data['room_type'] . "\n";
    $message .= "Check-in: " . $booking_data['checkin_date'] . "\n";
    $message .= "Check-out: " . $booking_data['checkout_date'] . "\n";
    $message .= "Guests: " . $booking_data['guests'] . "\n";
    
    // Log notification (in production, send actual email/SMS)
    // error_log($message);
    
    return true;
}

// Define API Response Helper
function apiResponse($success, $message, $data = []) {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    return json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}
?>
