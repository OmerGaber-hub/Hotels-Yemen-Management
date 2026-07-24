<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing booking ID']);
    exit;
}

$id = $data['id'];
$updates = [];
$params = [];

// Fields allowed to be updated
$allowed_fields = ['check_in', 'check_out', 'guests', 'room_type', 'status'];

foreach ($allowed_fields as $field) {
    if (isset($data[$field])) {
        $updates[] = "$field = ?";
        $params[] = $data[$field];
    }
}

if (empty($updates)) {
    echo json_encode(['success' => false, 'message' => 'No fields to update']);
    exit;
}

$sql = "UPDATE bookings SET " . implode(', ', $updates) . " WHERE id = ?";
$params[] = $id;

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['success' => true]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
