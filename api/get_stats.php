<?php
header('Content-Type: application/json');
require_once '../config/db.php';

try {
    $stats = [];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM bookings");
    $stats['totalBookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'Confirmed'");
    $stats['confirmedBookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM users");
    $stats['totalUsers'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode($stats);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
