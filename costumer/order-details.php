<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | Order #PD-1046</title>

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
                        <h1 class="text-primary fw-bold">Order #PD-1046</h1>
                        <p class="text-primary mb-0">Placed today at 11:40 AM</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Order status, items, progress, and pick-up details -->
        <section class="py-5">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <span class="badge rounded-pill bg-secondary text-dark px-3 py-2">Preparing</span>
                    <a href="myorders.php" class="btn greenbutton vfmenu rounded-pill fw-bold px-3">Back to My Orders</a>
                </div>

                <div class="row g-4 align-items-start">
                    <!-- Items & progress timeline -->
                    <div class="col-12 col-lg-7 d-grid gap-4">
                        <article class="card">
                            <div class="card-body p-3 p-md-4">
                                <h2 class="h5 fw-bold mb-3">Items</h2>
                                <div class="order-summary mb-3">
                                    <div class="order-item">
                                        <span>Pastil × 2</span>
                                        <span>₱58</span>
                                    </div>
                                    <div class="order-item">
                                        <span>Daily bundle × 1</span>
                                        <span>₱69</span>
                                    </div>
                                </div>
                                <div class="order-total d-flex justify-content-between align-items-center">
                                    <span>Total</span>
                                    <span>₱127</span>
                                </div>
                            </div>
                        </article>

                        <article class="card">
                            <div class="card-body p-3 p-md-4">
                                <h2 class="h5 fw-bold mb-3">Order progress</h2>
                                <div class="d-grid gap-2" aria-label="Order progress steps">
                                    <div class="d-flex justify-content-between align-items-center border rounded p-2 px-3 bg-body-secondary small">
                                        <span>● Order placed</span>
                                        <span class="text-grey">11:40 AM</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center border border-dark rounded p-2 px-3 bg-secondary text-dark fw-bold small">
                                        <span>● Preparing</span>
                                        <span>Now</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center border rounded p-2 px-3 text-grey small">
                                        <span>● Ready for pick-up</span>
                                        <span>Next</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center border rounded p-2 px-3 text-grey small">
                                        <span>● Picked up</span>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Pick-up details & actions -->
                    <aside class="col-12 col-lg-5">
                        <article class="card">
                            <div class="card-body p-3 p-md-4">
                                <h2 class="h5 fw-bold mb-3">Pick-up details</h2>
                                <dl class="row mb-4 small">
                                    <dt class="col-5 text-grey fw-normal mb-2">Service</dt>
                                    <dd class="col-7 fw-bold mb-2">Take-out</dd>

                                    <dt class="col-5 text-grey fw-normal mb-2">Pick-up time</dt>
                                    <dd class="col-7 fw-bold mb-2">12:30 PM</dd>

                                    <dt class="col-5 text-grey fw-normal mb-2">Name</dt>
                                    <dd class="col-7 fw-bold mb-2">Maria S.</dd>

                                    <dt class="col-5 text-grey fw-normal mb-0">Mobile number</dt>
                                    <dd class="col-7 fw-bold mb-0">09XX XXX XXXX</dd>
                                </dl>

                                <div class="d-grid gap-2">
                                    <a href="menu.php" class="btn greenbutton rounded-pill fw-bold">Order again</a>
                                    <a href="contact.php" class="btn greenbutton vfmenu rounded-pill fw-bold">Contact us</a>
                                </div>
                            </div>
                        </article>
                    </aside>
                </div>
            </div>
        </section>
    </main>

    <!-- Site footer -->
    <?php include '../include/footer-costumer.php'; ?>

</body>
</html>
