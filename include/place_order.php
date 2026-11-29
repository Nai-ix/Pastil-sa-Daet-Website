<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) session_start();
require __DIR__ . '/../db/pastil_db.php';   

$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$name       = $input['name'];
$mobile     = $input['mobile'];
$pickupTime = $input['pickup_time'];
$service    = $input['service'];
$items      = $input['items'];

// Fix service value to match DB enum
$serviceMap = ['takeout' => 'take-out', 'dine-in' => 'dine-in'];
$service = $serviceMap[$service] ?? 'take-out';

// Generate order number (matching your existing PD-XXXX format)
$nextNum = 1048; // or query for max + 1
$stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING(order_number, 4) AS UNSIGNED)) + 1 FROM orders");
$nextNum = (int)$stmt->fetchColumn();
$orderNumber = 'PD-' . $nextNum;

// Calculate total
$total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));

// Insert order
$stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, customer_name, customer_phone, service_type, pickup_time, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$orderNumber, $_SESSION['user_id'] ?? null, $name, $mobile, $service, $pickupTime, $total]);

// Get the auto-increment ID for the FK
$orderId = (int)$pdo->lastInsertId();

// Insert order items
$stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, item_name, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($items as $item) {
    $stmt->execute([
        $orderId,
        $item['id'],
        $item['name'],
        $item['qty'],
        $item['price'],
        $item['price'] * $item['qty']
    ]);
}

echo json_encode(['success' => true, 'order_number' => $orderNumber]);   