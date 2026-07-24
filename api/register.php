<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email']) || !isset($data['password']) || !isset($data['fullName'])) {
    echo json_encode(['success' => false, 'message' => 'Missing data']);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $data['fullName'],
        $data['email'],
        $data['phone'],
        $data['password'] // plain text for demo
    ]);
    echo json_encode(['success' => true]);
} catch(PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'البريد الإلكتروني مسجل مسبقاً']);
    } else {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
