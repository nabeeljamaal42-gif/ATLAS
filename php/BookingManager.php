<?php
/**
 * Admin Booking Management Helper
 * Atlas Hotel Arusha Booking System
 * Provides functions for managing bookings via database
 */

require_once 'config.php';

class BookingManager {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    /**
     * Get all bookings with optional filters
     */
    public function getBookings($filters = []) {
        $query = "SELECT * FROM bookings WHERE 1=1";
        $types = "";
        $values = [];

        // Filter by status
        if (!empty($filters['status'])) {
            $query .= " AND status = ?";
            $types .= "s";
            $values[] = $filters['status'];
        }

        // Filter by date range
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query .= " AND created_at BETWEEN ? AND ?";
            $types .= "ss";
            $values[] = $filters['start_date'] . " 00:00:00";
            $values[] = $filters['end_date'] . " 23:59:59";
        }

        // Filter by room type
        if (!empty($filters['room_type'])) {
            $query .= " AND room_type = ?";
            $types .= "s";
            $values[] = $filters['room_type'];
        }

        // Search by email or name
        if (!empty($filters['search'])) {
            $query .= " AND (name LIKE ? OR email LIKE ?)";
            $types .= "ss";
            $search_term = "%" . $filters['search'] . "%";
            $values[] = $search_term;
            $values[] = $search_term;
        }

        $query .= " ORDER BY created_at DESC LIMIT 100";

        $stmt = $this->conn->prepare($query);

        if (!empty($values)) {
            $stmt->bind_param($types, ...$values);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get single booking by reference
     */
    public function getBookingByReference($reference) {
        $query = "SELECT * FROM bookings WHERE booking_reference = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $reference);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Update booking status
     */
    public function updateBookingStatus($booking_id, $new_status) {
        $valid_statuses = ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'];
        
        if (!in_array($new_status, $valid_statuses)) {
            return false;
        }

        $query = "UPDATE bookings SET status = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $new_status, $booking_id);
        return $stmt->execute();
    }

    /**
     * Get booking statistics
     */
    public function getStatistics($start_date = null, $end_date = null) {
        if (!$start_date) {
            $start_date = date('Y-m-d', strtotime('-30 days'));
        }
        if (!$end_date) {
            $end_date = date('Y-m-d');
        }

        $stats = [];

        // Total bookings
        $query = "SELECT COUNT(*) as total FROM bookings 
                 WHERE Date(created_at) BETWEEN ? AND ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $stats['total_bookings'] = $stmt->get_result()->fetch_assoc()['total'];

        // Revenue
        $query = "SELECT SUM(total_price) as revenue FROM bookings 
                 WHERE Date(created_at) BETWEEN ? AND ? AND status != 'cancelled'";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $revenue = $stmt->get_result()->fetch_assoc();
        $stats['total_revenue'] = $revenue['revenue'] ?: 0;

        // Bookings by status
        $query = "SELECT status, COUNT(*) as count FROM bookings 
                 WHERE Date(created_at) BETWEEN ? AND ? 
                 GROUP BY status";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $stats['by_status'][$row['status']] = $row['count'];
        }

        // Bookings by room type
        $query = "SELECT room_type, COUNT(*) as count FROM bookings 
                 WHERE Date(created_at) BETWEEN ? AND ? 
                 GROUP BY room_type";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $stats['by_room'][$row['room_type']] = $row['count'];
        }

        // Average booking price
        $query = "SELECT AVG(total_price) as average FROM bookings 
                 WHERE Date(created_at) BETWEEN ? AND ? AND status != 'cancelled'";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $avg = $stmt->get_result()->fetch_assoc();
        $stats['average_price'] = $avg['average'] ?: 0;

        return $stats;
    }

    /**
     * Check room availability for date range
     */
    public function checkAvailability($room_type, $checkin, $checkout) {
        $query = "SELECT COUNT(*) as count FROM bookings 
                 WHERE room_type = ? 
                 AND status IN ('confirmed', 'checked_in')
                 AND NOT (checkout_date <= ? OR checkin_date >= ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $room_type, $checkin, $checkout);
        $stmt->execute();
        
        $result = $stmt->get_result()->fetch_assoc();
        return $result['count'] === 0; // Available if no conflicts
    }

    /**
     * Get upcoming check-ins
     */
    public function getUpcomingCheckIns($days = 7) {
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d', strtotime("+$days days"));

        $query = "SELECT * FROM bookings 
                 WHERE checkin_date BETWEEN ? AND ?
                 AND status IN ('pending', 'confirmed')
                 ORDER BY checkin_date ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Cancel booking
     */
    public function cancelBooking($booking_id, $reason = "") {
        $status = 'cancelled';
        $query = "UPDATE bookings SET status = ?, 
                 notes = CONCAT(COALESCE(notes, ''), '\nCancellation reason: ', ?),
                 updated_at = NOW() 
                 WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssi", $status, $reason, $booking_id);
        return $stmt->execute();
    }

    /**
     * Export bookings to CSV
     */
    public function exportToCSV($filters = []) {
        $bookings = $this->getBookings($filters);
        
        $csv = "Booking Reference,Name,Email,Phone,Room Type,Check-in,Check-out,Guests,Total Price,Status,Created At\n";
        
        foreach ($bookings as $booking) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%d,%.2f,%s,%s\n",
                $booking['booking_reference'],
                $booking['name'],
                $booking['email'],
                $booking['phone'],
                $booking['room_type'],
                $booking['checkin_date'],
                $booking['checkout_date'],
                $booking['guests'],
                $booking['total_price'],
                $booking['status'],
                $booking['created_at']
            );
        }
        
        return $csv;
    }
}

// Example usage (uncomment to test):
/*
$manager = new BookingManager($conn);

// Get all bookings
$bookings = $manager->getBookings();

// Get bookings by status
$confirmed = $manager->getBookings(['status' => 'confirmed']);

// Get statistics
$stats = $manager->getStatistics('2024-01-01', '2024-04-06');

// Check availability
$available = $manager->checkAvailability('Double Room', '2024-04-15', '2024-04-17');

// Get upcoming check-ins
$upcoming = $manager->getUpcomingCheckIns(7);
*/
?>
