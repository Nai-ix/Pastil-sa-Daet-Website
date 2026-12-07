<?php
    // Order Placed

    if (session_status() === PHP_SESSION_NONE) session_start();
    header('Cache-Control: no-store');
    require __DIR__ . '/../db/pastil_db.php';
    require __DIR__ . '/../include/order-helpers.php';

    $order = !empty($_SESSION['last_order_id']) ? load_order($pdo, (int)$_SESSION['last_order_id']) : null;
    if (!$order) {            // opened without placing an order
        header('Location: menu.php');
        exit;
    }
    $signed_in = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | Order Placed</title>

    <!-- External fonts and icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alegreya:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />

    <!-- Bootstrap framework -->
    <script src="../assets/bootstrap/bootstrap.min.js"></script>
    <script src="../assets/js/script.js" defer></script>
    <link rel="stylesheet" href="../assets/styles/bootstrap-custom-prefixed.css">

    <!-- Shared site styles -->
    <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body id="top">

    <!-- Site header and responsive navigation -->
    <?php include '../include/header-costumer.php'; ?>

    <main>
        <section class="signin-section" aria-labelledby="order-placed-title">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 col-lg-5">
                        <div class="signin-card text-center">
                            <span class="badge oasbadge bg-secondary text-dark rounded-circle fs-5 mb-3" aria-hidden="true">✓</span>
                            <h1 id="order-placed-title" class="h3 fw-bold mb-2">Order placed</h1>
                            <p class="text-grey mb-4">Thank you, <?= e($order['customer_name']) ?>! Your order #<?= e($order['order_number']) ?> is placed. <?= $order['service_type'] === 'dine-in' ? "We'll have your table and order ready when you arrive." : "We'll have it ready at your pick-up time." ?></p>

                            <div class="bg-whitegreen rounded-3 p-3 text-start mb-4 small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-grey">Service</span>
                                    <span class="fw-bold"><?= e(ucfirst($order['service_type'])) ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-grey"><?= time_label($order['service_type']) ?></span>
                                    <span class="fw-bold"><?= e(pickup_label($order['pickup_time'])) ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-grey">Total</span>
                                    <span class="fw-bold"><?= peso($order['total_amount']) ?></span>
                                </div>
                            </div>

                            <?php if (!$signed_in): ?>
                                <p class="text-grey small mb-3">Tip: <a href="sign-in.php" class="text-danger text-decoration-underline">sign in</a> next time to keep all your orders in My Orders.</p>
                            <?php endif; ?>

                            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                                <?php if ($signed_in): ?>
                                    <a href="myorders.php" class="btn redbutton rounded-pill fw-bold px-4">View my orders</a>
                                <?php else: ?>
                                    <a href="order-details.php?id=<?= (int)$order['id'] ?>" class="btn redbutton rounded-pill fw-bold px-4">Track my order</a>
                                <?php endif; ?>
                                <a href="menu.php" class="btn greenbutton vfmenu rounded-pill fw-bold px-4">Back to menu</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Site footer -->
    <?php include '../include/footer-costumer.php'; ?>

</body>
</html>
