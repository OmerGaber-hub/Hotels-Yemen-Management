<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

// Enable error reporting for debugging (log to file, not output)
ini_set('log_errors', 1);
ini_set('error_log', '../php-error.log');

$data = json_decode(file_get_contents('php://input'), true);

// Log the request
error_log("Booking Request Received: " . print_r($data, true));
error_log("Session User ID: " . ($_SESSION['user_id'] ?? 'Not Set'));

$userId = $_SESSION['user_id'] ?? ($data['userId'] ?? null);

if (!$userId) {
    error_log("Booking Failed: User not logged in");
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if (!isset($data['hotelId']) || !isset($data['checkIn'])) {
    error_log("Booking Failed: Missing data");
    echo json_encode(['success' => false, 'message' => 'Missing booking data']);
    exit;
}

$id = 'BKG-' . rand(1000, 9999);

try {
    $stmt = $conn->prepare("INSERT INTO bookings (id, user_id, hotel_id, hotel_name, customer_name, phone, check_in, check_out, guests, room_type, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $result = $stmt->execute([
        $id,
        $userId,
        $data['hotelId'],
        $data['hotelName'],
        $data['fullName'],
        $data['phone'],
        $data['checkIn'],
        $data['checkOut'],
        $data['guests'],
        $data['roomType'],
        $data['totalPrice'] ?? 0.00
    ]);
    
    if ($result) {
        error_log("Booking Success: $id");
        echo json_encode(['success' => true, 'id' => $id]);
    } else {
        error_log("Booking Failed: Execute returned false");
        echo json_encode(['success' => false, 'message' => 'Failed to insert booking']);
    }
} catch(PDOException $e) {
    error_log("Booking DB Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
