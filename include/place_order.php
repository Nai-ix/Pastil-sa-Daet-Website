<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require __DIR__ . '/../db/pastil_db.php';   

$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$name       = htmlspecialchars($input['name']);
$mobile     = htmlspecialchars($input['mobile']);
$pickupTime = htmlspecialchars($input['pickup_time']);
$service    = htmlspecialchars($input['service']);
$items      = $input['items'];

// Generate order number
$orderId = date('Ymd') . '-' . rand(1000, 9999);

// Calculate total
$total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));

// Insert order
$stmt = $pdo->prepare("INSERT INTO orders (order_id, customer_name, mobile, pickup_time, service, total) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$orderId, $name, $mobile, $pickupTime, $service, $total]);

// Insert order items
$stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)");
foreach ($items as $item) {
    $stmt->execute([$orderId, $item['id'], $item['qty'], $item['price']]);
}

echo json_encode(['success' => true, 'order_id' => $orderId]);   