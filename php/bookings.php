<?php
/**
 * Booking Handler
 * Atlas Hotel Arusha Booking System
 * Processes and stores booking requests
 */

header('Content-Type: application/json');
require_once 'config.php';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('HTTP/1.1 200 OK');
    exit();
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method Not Allowed'
    ]);
    exit();
}

// Validate required fields
$required_fields = ['name', 'email', 'phone', 'room_type', 'checkin_date', 'checkout_date', 'guests'];
$errors = [];

foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
    }
}

if (!empty($errors)) {
    http_response_code(400);
    echo apiResponse(false, 'Validation Error: ' . implode(', ', $errors));
    exit();
}

// Sanitize and validate inputs
$name = sanitize($_POST['name']);
$email = sanitize($_POST['email']);
$phone = sanitize($_POST['phone']);
$room_type = sanitize($_POST['room_type']);
$checkin_date = sanitize($_POST['checkin_date']);
$checkout_date = sanitize($_POST['checkout_date']);
$guests = intval($_POST['guests']);

// Validate email
if (!validateEmail($email)) {
    http_response_code(400);
    echo apiResponse(false, 'Invalid email address');
    exit();
}

// Validate phone
if (!validatePhone($phone)) {
    http_response_code(400);
    echo apiResponse(false, 'Invalid phone number. Please use Tanzanian format (e.g., +255755033530 or 0755033530)');
    exit();
}

// Validate room type
$valid_rooms = ['Single Room', 'Double Room', 'Twin Room'];
if (!in_array($room_type, $valid_rooms)) {
    http_response_code(400);
    echo apiResponse(false, 'Invalid room type selected');
    exit();
}

// Validate dates
$checkin = DateTime::createFromFormat('Y-m-d', $checkin_date);
$checkout = DateTime::createFromFormat('Y-m-d', $checkout_date);

if (!$checkin || !$checkout) {
    http_response_code(400);
    echo apiResponse(false, 'Invalid date format');
    exit();
}

// Check if checkout is after checkin
if ($checkout <= $checkin) {
    http_response_code(400);
    echo apiResponse(false, 'Check-out date must be after check-in date');
    exit();
}

// Check if checkin is not in the past
$today = new DateTime();
$today->setTime(0, 0, 0);
if ($checkin < $today) {
    http_response_code(400);
    echo apiResponse(false, 'Check-in date cannot be in the past');
    exit();
}

// Validate guests
if ($guests < 1 || $guests > 4) {
    http_response_code(400);
    echo apiResponse(false, 'Number of guests must be between 1 and 4');
    exit();
}

try {
    // Check for duplicate bookings (same guest, same dates)
    $check_query = "SELECT id FROM bookings WHERE email = ? AND checkin_date = ? AND checkout_date = ? AND room_type = ? AND status != 'cancelled'";
    $stmt = $conn->prepare($check_query);
    
    if (!$stmt) {
        throw new Exception('Database error: ' . $conn->error);
    }
    
    $stmt->bind_param('ssss', $email, $checkin_date, $checkout_date, $room_type);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(409);
        echo apiResponse(false, 'A booking with these details already exists');
        $stmt->close();
        exit();
    }
    $stmt->close();
    
    // Calculate price
    $total_price = calculatePrice($room_type, $checkin_date, $checkout_date);
    
    // Determine booking status
    $status = 'pending'; // Bookings are pending until confirmed
    $booking_reference = 'ATL-' . strtoupper(uniqid());
    
    // Insert new booking
    $insert_query = "INSERT INTO bookings (
        name, 
        email, 
        phone, 
        room_type, 
        checkin_date, 
        checkout_date, 
        guests, 
        total_price, 
        status, 
        booking_reference,
        created_at,
        source
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'website')";
    
    $stmt = $conn->prepare($insert_query);
    
    if (!$stmt) {
        throw new Exception('Database error: ' . $conn->error);
    }
    
    $stmt->bind_param(
        'ssssssids',
        $name,
        $email,
        $phone,
        $room_type,
        $checkin_date,
        $checkout_date,
        $guests,
        $total_price,
        $status,
        $booking_reference
    );
    
    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        
        // Send notifications
        sendNotification([
            'id' => $booking_id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'room_type' => $room_type,
            'checkin_date' => $checkin_date,
            'checkout_date' => $checkout_date,
            'guests' => $guests,
            'total_price' => $total_price,
            'booking_reference' => $booking_reference
        ]);
        
        // Calculate number of nights
        $nights = $checkout->diff($checkin)->days;
        
        http_response_code(201);
        echo apiResponse(true, 'Booking received successfully! We will contact you shortly.', [
            'booking_id' => $booking_id,
            'booking_reference' => $booking_reference,
            'name' => $name,
            'email' => $email,
            'room_type' => $room_type,
            'checkin_date' => $checkin_date,
            'checkout_date' => $checkout_date,
            'nights' => $nights,
            'total_price' => $total_price,
            'status' => $status
        ]);
        
        $stmt->close();
    } else {
        throw new Exception('Failed to create booking: ' . $stmt->error);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo apiResponse(false, 'An error occurred: ' . $e->getMessage());
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
