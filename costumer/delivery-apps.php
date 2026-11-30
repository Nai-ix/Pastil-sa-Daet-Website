<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | Delivery Apps</title>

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
                        <h1 class="text-primary fw-bold">Delivery apps</h1>
                        <p class="text-primary mb-0">Prefer delivery? Order through our partner apps.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partner delivery app cards and pick-up fallback -->
        <section class="py-5">
            <div class="container">
                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-6">
                        <article class="card h-100">
                            <div class="card-body p-3 p-md-4 d-flex flex-column align-items-start">
                                <span class="badge bg-whitegreen text-dark border rounded-3 px-3 py-2 mb-3">LOGO</span>
                                <h2 class="h5 fw-bold mb-2">[Delivery partner 1]</h2>
                                <p class="text-grey mb-4">Order Pastil sa Daet on [Delivery partner 1]. Delivery fees and times are set by the app.</p>
                                <a href="#" class="btn redbutton rounded-pill fw-bold px-4 mt-auto">Open [Delivery partner 1]</a>
                            </div>
                        </article>
                    </div>

                    <div class="col-12 col-md-6">
                        <article class="card h-100">
                            <div class="card-body p-3 p-md-4 d-flex flex-column align-items-start">
                                <span class="badge bg-whitegreen text-dark border rounded-3 px-3 py-2 mb-3">LOGO</span>
                                <h2 class="h5 fw-bold mb-2">[Delivery partner 2]</h2>
                                <p class="text-grey mb-4">Order Pastil sa Daet on [Delivery partner 2]. Delivery fees and times are set by the app.</p>
                                <a href="#" class="btn redbutton rounded-pill fw-bold px-4 mt-auto">Open [Delivery partner 2]</a>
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
