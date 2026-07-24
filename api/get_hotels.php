<?php
header('Content-Type: application/json');
require_once '../config/db.php';

try {
    $stmt = $conn->query("SELECT * FROM hotels");
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Decode features JSON for each hotel
    foreach ($hotels as &$hotel) {
        $hotel['features'] = json_decode($hotel['features']);
    }

    echo json_encode($hotels);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
