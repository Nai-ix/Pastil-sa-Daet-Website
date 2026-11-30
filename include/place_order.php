<?php
// Saves a customer's order. Prices and names always come from the database.
ini_set('display_errors', '0');   // keep PHP warnings out of the JSON reply
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) session_start();

function fail(string $message, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

// Only accept JSON sent by our own pages (blocks forms posted from other sites).
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
    fail('Invalid request.', 400);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) fail('Invalid request.', 400);

$text = fn(string $key): string => is_string($input[$key] ?? null) ? trim($input[$key]) : '';

$name       = $text('name');
$mobile     = $text('mobile');
$pickupTime = $text('pickup_time');

if ($name === '' || mb_strlen($name) > 100) fail('Enter your name (up to 100 characters).');
if (!preg_match('/^[0-9+()\- ]{7,20}$/', $mobile)) fail('Enter a valid mobile number.');
if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $pickupTime)) fail('Choose a pick-up time.');

// Fix service value to match DB enum
$serviceMap = ['takeout' => 'take-out', 'dine-in' => 'dine-in'];
$service = $serviceMap[$text('service')] ?? 'take-out';

// From the browser we only use each product's id and quantity.
$items = $input['items'] ?? null;
if (!is_array($items) || !$items || count($items) > 50) fail('Your order is empty or too large.');

$quantities = [];
foreach ($items as $item) {
    $id  = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
    if ($id === false || $qty === false) fail('Check your order. Each item can have 1 to 99 pieces.');
    $quantities[$id] = ($quantities[$id] ?? 0) + $qty;
    if ($quantities[$id] > 99) fail('Check your order. Each item can have 1 to 99 pieces.');
}

require __DIR__ . '/../db/pastil_db.php';

try {
    $marks = implode(',', array_fill(0, count($quantities), '?'));
    $stmt  = $pdo->prepare("SELECT id, name, price, is_available FROM products WHERE id IN ($marks)");
    $stmt->execute(array_keys($quantities));

    $products = [];
    foreach ($stmt->fetchAll() as $product) {
        $products[(int)$product['id']] = $product;
    }

    $lines = [];
    $totalCents = 0;
    foreach ($quantities as $id => $qty) {
        if (!isset($products[$id])) {
            fail('An item is no longer on the menu. Refresh the page and try again.');
        }
        if (!$products[$id]['is_available']) {
            fail($products[$id]['name'] . ' is not available right now. Refresh the page and try again.');
        }
        $cents = (int)round($products[$id]['price'] * 100);   // whole centavos avoid rounding errors
        $totalCents += $cents * $qty;
        $lines[] = [$id, $products[$id]['name'], $qty, $cents / 100, $cents * $qty / 100];
    }
    $total = $totalCents / 100;

    // Link the order to the signed-in customer, if that account still exists.
    $userId = null;
    if (!empty($_SESSION['user_id'])) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $userId = $stmt->fetchColumn() ?: null;
    }

    // Try again if another order took the same number at the same moment.
    for ($attempt = 1; ; $attempt++) {
        try {
            $pdo->beginTransaction();

            $last = (int)$pdo->query("SELECT MAX(CAST(SUBSTRING(order_number, 4) AS UNSIGNED)) FROM orders")->fetchColumn();
            $orderNumber = 'PD-' . ($last ? $last + 1 : 1048);

            $pdo->prepare('INSERT INTO orders (order_number, user_id, customer_name, customer_phone, service_type, pickup_time, total_amount)
                           VALUES (?, ?, ?, ?, ?, ?, ?)')
                ->execute([$orderNumber, $userId, $name, $mobile, $service, $pickupTime, $total]);
            $orderId = (int)$pdo->lastInsertId();

            $stmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, item_name, quantity, unit_price, subtotal)
                                   VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($lines as $line) {
                $stmt->execute(array_merge([$orderId], $line));
            }

            $pdo->commit();
            break;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($e->getCode() !== '23000' || $attempt >= 3) throw $e;
        }
    }

    // Remember this order for this browser, so guests can open Order Placed / Order Details.
    $_SESSION['last_order_id']  = $orderId;
    $_SESSION['placed_orders']  = array_slice(array_merge($_SESSION['placed_orders'] ?? [], [$orderId]), -20);

    echo json_encode(['success' => true, 'redirect' => 'order-placed.php', 'order_number' => $orderNumber, 'total' => $total, 'signed_in' => $userId !== null]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    fail('Something went wrong. Please try again.', 500);
}
