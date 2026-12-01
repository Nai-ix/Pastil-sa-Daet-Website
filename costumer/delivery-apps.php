<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | Delivery</title>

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
        <!-- Page header -->
        <section class="bg-warning py-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h1 class="text-primary fw-bold">Delivery</h1>
                        <p class="text-primary mb-0">Prefer delivery? Arrange it through our Facebook page with our partner, Delive Ren.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partner delivery app cards and pick-up fallback -->
        <section class="py-5">
            <div class="container">
                <div class="row g-4 mb-4 justify-content-center">
                    <div class="col-12 col-md-8 col-lg-6">
                        <article class="card h-100">
                            <div class="card-body p-3 p-md-4 d-flex flex-column align-items-start">
                                <img src="../assets/images/Delive_Ren.jpg" alt="Delive Ren Services logo" width="140" height="140" class="rounded-circle border mb-3">
                                <h2 class="h5 fw-bold mb-2">Delive Ren</h2>
                                <p class="text-grey mb-2">Delive Ren delivers Pastil sa Daet orders.</p>
                                <ol class="text-grey mb-4 ps-3">
                                    <li>Message our Facebook page, <b>Pastil sa Daet CNSC Branch</b>, on Messenger.</li>
                                    <li>Tell us what you want to order and where to deliver it.</li>
                                    <li>We confirm your order and arrange the delivery with Delive Ren.</li>
                                </ol>
                                <dl class="row w-100 small mb-4">
                                    <dt class="col-5 text-grey fw-normal">Delive Ren contact</dt>
                                    <dd class="col-7 fw-bold">0963 028 3936</dd>
                                    <dt class="col-5 text-grey fw-normal mb-0">Payment</dt>
                                    <dd class="col-7 fw-bold mb-0">GCash or cash on delivery (COD)</dd>
                                </dl>
                                <a href="https://www.facebook.com/messages/t/100070679665906" class="btn redbutton rounded-pill fw-bold px-4 mt-auto">Message us on Messenger</a>
                            </div>
                        </article>
                    </div>
                </div>

                <div class="card bg-whitegreen border-0 rounded-4 p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <p class="mb-0 fw-bold">Prefer to pick up? Order ahead on Menu &amp; Order and skip the wait.</p>
                    <a href="menu.php" class="btn greenbutton vfmenu rounded-pill fw-bold px-4 text-nowrap">Menu &amp; Order</a>
                </div>
            </div>
        </section>
    </main>

    <!-- Site footer -->
    <?php include '../include/footer-costumer.php'; ?>

</body>
</html>
