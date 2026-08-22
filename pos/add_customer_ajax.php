<?php
require_once __DIR__ . '/../includes/header.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['name']) || empty($data['phone'])) {
    echo json_encode(['success' => false, 'error' => 'Name and Phone are required.']);
    exit;
}

try {
    $db = Database::getConnection();
    
    $check = $db->prepare("SELECT id FROM customers WHERE phone = ?");
    $check->execute([$data['phone']]);
    if ($check->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Phone number already registered.']);
        exit;
    }

    $stmt = $db->prepare("INSERT INTO customers (name, phone, email, loyalty_points, status) VALUES (?, ?, ?, 0, 'active')");
    $stmt->execute([$data['name'], $data['phone'], $data['email'] ?? '']);
    
    $customerId = $db->lastInsertId();

    echo json_encode([
        'success' => true,
        'customer' => [
            'id' => $customerId,
            'name' => $data['name'],
            'phone' => $data['phone']
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}