<?php
    // My Orders: shows only the signed-in customer's own orders.
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    header('Cache-Control: no-store');

    $user_id = $_SESSION['user_id'] ?? null;
    $orders  = [];

    if ($user_id) {
        require __DIR__ . '/../db/pastil_db.php';

        // UNIX_TIMESTAMP keeps the time correct whatever timezone PHP uses.
        $stmt = $pdo->prepare('SELECT id, order_number, customer_name, customer_phone, service_type, pickup_time,
                                      total_amount, status, UNIX_TIMESTAMP(created_at) AS placed
                               FROM orders WHERE user_id = ? ORDER BY created_at DESC, id DESC');
        $stmt->execute([$user_id]);
        foreach ($stmt->fetchAll() as $order) {
            $orders[$order['id']] = $order + ['items' => []];
        }

        $stmt = $pdo->prepare('SELECT i.order_id, i.item_name, i.quantity, i.unit_price, i.subtotal
                               FROM order_items i JOIN orders o ON o.id = i.order_id
                               WHERE o.user_id = ? ORDER BY i.id');
        $stmt->execute([$user_id]);
        foreach ($stmt->fetchAll() as $item) {
            if (isset($orders[$item['order_id']])) {
                $orders[$item['order_id']]['items'][] = $item;
            }
        }
    }

    $statuses = ['new' => 'Order placed', 'preparing' => 'Preparing', 'ready' => 'Ready for pick-up',
                 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
    $steps    = ['new' => 'Order placed', 'preparing' => 'Preparing', 'ready' => 'Ready for pick-up', 'completed' => 'Picked up'];

    function e($text): string { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
    function peso($amount): string { return '₱' . number_format((float)$amount, 2); }

    function placed_label(int $time): string {
        $zone   = new DateTimeZone('Asia/Manila');
        $placed = (new DateTime('@' . $time))->setTimezone($zone);
        $today  = new DateTime('now', $zone);
        $clock  = $placed->format('g:i A');
        if ($placed->format('Y-m-d') === $today->format('Y-m-d')) return "Today · placed $clock";
        if ($placed->format('Y-m-d') === (clone $today)->modify('-1 day')->format('Y-m-d')) return "Yesterday · $clock";
        $format = $placed->format('Y') === $today->format('Y') ? 'D, M j' : 'D, M j, Y';
        return $placed->format($format) . " · $clock";
    }

    // The order form saves times like 13:05; show them as 1:05 PM.
    function pickup_label(string $text): string {
        return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $text) ? date('g:i A', strtotime($text)) : $text;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | My Orders</title>

    <!-- External fonts and icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alegreya:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />

    <!-- Bootstrap framework and page scripts -->
    <script src="../assets/bootstrap/bootstrap.min.js"></script>
    <script src="../assets/js/script.js" defer></script>
    <link rel="stylesheet" href="../assets/styles/bootstrap-custom-prefixed.css">

    <!-- Shared site styles -->
    <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body id="top">

    <?php include '../include/header-costumer.php';?>

    <main class="my-orders-page">

        <section class="bg-warning py-4">
            <div class="container">
                <div class="row">
                    <h1 class="text-primary fw-bold">My Orders</h1>
                    <p class="text-primary">Track your orders and see what you ordered.</p>
                </div>
            </div>
        </section>

        <section class="py-4">
            <div class="container">
            <?php if (!$user_id): ?>
                <div class="card text-center p-4">
                    <h2 class="h5 fw-bold">Sign in to see your orders</h2>
                    <p class="text-grey">Orders you place while signed in will appear here.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="index.php" class="btn greenbutton vfmenu rounded-pill px-4">Sign in</a>
                        <a href="menu.php" class="btn greenbutton rounded-pill px-4">View the menu</a>
                    </div>
                </div>
            <?php elseif (!$orders): ?>
                <div class="card text-center p-4">
                    <h2 class="h5 fw-bold">No orders yet</h2>
                    <p class="text-grey">Orders you place while signed in will appear here.</p>
                    <div><a href="menu.php" class="btn greenbutton vfmenu rounded-pill px-4">Start ordering</a></div>
                </div>
            <?php else: ?>
                <fieldset class="mb-3">
                    <legend class="visually-hidden">Filter orders by status</legend>
                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="Order status filters">
                        <?php foreach (['all' => 'All'] + $statuses as $value => $label): ?>
                            <input class="btn-check" type="radio" name="order-status" id="orders-<?= $value ?>" value="<?= $value ?>" autocomplete="off" <?= $value === 'all' ? 'checked' : '' ?>>
                            <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="orders-<?= $value ?>"><?= $label ?></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="row g-3" id="order-list">
                <?php foreach ($orders as $order):
                    $status = $order['status'];
                    $active = in_array($status, ['new', 'preparing', 'ready'], true);
                ?>
                    <div class="order-record col-12" data-order-status="<?= e($status) ?>">
                        <article class="card">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex justify-content-between align-items-start gap-3 pb-3 border-bottom">
                                    <div>
                                        <h2 class="h5 fw-bold mb-1">Order #<?= e($order['order_number']) ?></h2>
                                        <p class="text-grey small mb-0"><?= e(placed_label((int)$order['placed'])) ?></p>
                                    </div>
                                    <span class="badge rounded-pill <?= $active ? 'bg-secondary' : 'bg-body-secondary' ?> text-dark"><?= e($statuses[$status] ?? $status) ?></span>
                                </div>

                                <div class="row g-3 py-3">
                                    <div class="col-6 col-lg-4">
                                        <span class="d-block text-grey small">Items</span>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <span class="d-block"><?= e($item['item_name']) ?> × <?= (int)$item['quantity'] ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="col-6 col-lg-2">
                                        <span class="d-block text-grey small">Service</span>
                                        <span><?= e(ucfirst($order['service_type'])) ?></span>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <span class="d-block text-grey small">Pick-up time</span>
                                        <span><?= e(pickup_label($order['pickup_time'])) ?></span>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <span class="d-block text-grey small">Total</span>
                                        <span class="fw-bold"><?= peso($order['total_amount']) ?></span>
                                    </div>
                                </div>

                                <?php if ($active): ?>
                                    <ol class="row g-2 mb-3 p-0 list-unstyled" aria-label="Order progress">
                                        <?php foreach ($steps as $step => $label):
                                            $position = array_search($step, array_keys($steps), true);
                                            $now      = array_search($status, array_keys($steps), true);
                                            $look     = $position === $now ? 'border-dark bg-secondary text-dark fw-bold'
                                                      : ($position < $now ? 'bg-body-secondary' : 'text-grey');
                                        ?>
                                            <li class="col-6 col-lg-3" <?= $position === $now ? 'aria-current="step"' : '' ?>><div class="border rounded p-2 small <?= $look ?>">● <?= $label ?></div></li>
                                        <?php endforeach; ?>
                                    </ol>
                                <?php endif; ?>

                                <details class="mb-3">
                                    <summary class="fw-bold">View details</summary>
                                    <div class="mt-2 border rounded p-3">
                                        <?php foreach ($order['items'] as $item): ?>
                                            <div class="d-flex justify-content-between gap-3">
                                                <span><?= e($item['item_name']) ?> — <?= (int)$item['quantity'] ?> × <?= peso($item['unit_price']) ?></span>
                                                <span class="text-nowrap"><?= peso($item['subtotal']) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                        <p class="text-grey small mt-2 mb-0">Name: <?= e($order['customer_name']) ?><br>Mobile: <?= e($order['customer_phone']) ?></p>
                                    </div>
                                </details>

                                <a href="menu.php?reorder=<?= (int)$order['id'] ?>" class="btn greenbutton rounded-pill px-3">Order again</a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
                    <p id="orders-empty-state" class="col-12 text-center text-grey py-3" role="status" aria-live="polite" hidden>
                        No orders are available in this status yet.
                    </p>
                </div>
            <?php endif; ?>
            </div>
        </section>

        <section class="py-3">
            <div class="container">
                <div class="bg-whitegreen rounded p-3 d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Question about an order?</h2>
                        <p class="text-grey mb-0">Send us a message and we'll get back to you.</p>
                    </div>
                    <a href="contact.html" class="btn greenbutton vfmenu rounded-pill px-3 text-nowrap">Contact us</a>
                </div>
            </div>
        </section>
    </main>

    <!-- Site footer -->
    <footer class="bg-dark py-4">
        <div class="container-fluid ">
            <div class="row px-lg-5">
                <!-- Footer brand and service note -->
                <div class="col-lg-9">
                    <h5 class="text-white">
                        <img src="../assets/images/icon.jpg" alt="Icon" height="40" width="40" class="rounded-circle">
                        Pastil sa Daet
                    </h5>
                    <p class="text-grey">Serving students in Daet since 2023.</p>
                </div>
                <!-- Footer navigation links -->
                <div class="col-lg-3">
                    <div class="container-fluid">
                        <div class="row">
                            <ul class="col-6">
                                <li><p class="text-primary m-0 fw-bold">Explore</p></li>
                                <li><a href="home.html" class="footer-link text-grey">Home</a></li>
                                <li><a href="menu.php" class="footer-link text-grey">Menu & Order</a></li>
                                <li><a href="about.html" class="footer-link text-grey">About us</a></li>
                                <li><a href="contact.html" class="footer-link text-grey">News & Promos</a></li>
                            </ul>
                            <ul class="col-6">
                                <li><p class="text-primary m-0 fw-bold">Help</p></li>
                                <li><a href="#" class="footer-link text-grey">Contact</a></li>
                                <li><a href="#" class="footer-link text-grey">FAQ</a></li>
                                <li><a href="#" class="footer-link text-grey">Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
                <!-- Copyright notice -->
                <hr class="text-white mt-2">
                <div class="col-lg-12" ><p class="text-grey fw-light">© 2026 Pastil sa Daet. All rights reserved.</p></div>
            </div>
        </div>
   </footer>
</body>
</html>
