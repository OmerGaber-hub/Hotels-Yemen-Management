<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

$userId = $_SESSION['user_id'] ?? ($_GET['userId'] ?? null);
$role = $_SESSION['user_role'] ?? ($_GET['role'] ?? 'user');

try {
    if ($role === 'admin') {
        $stmt = $conn->query("
            SELECT b.*, h.name as hotel_name, u.full_name as customer_name 
            FROM bookings b
            LEFT JOIN hotels h ON b.hotel_id = h.id
            LEFT JOIN users u ON b.user_id = u.id
            ORDER BY b.created_at DESC
        ");
        $stmt->execute();
    } else {
        if (!$userId) {
            echo json_encode([]);
            exit;
        }
        $stmt = $conn->prepare("
            SELECT b.*, h.name as hotel_name 
            FROM bookings b
            LEFT JOIN hotels h ON b.hotel_id = h.id
            WHERE b.user_id = ? 
            ORDER BY b.created_at DESC
        ");
        $stmt->execute([$userId]);
    }
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($bookings);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
