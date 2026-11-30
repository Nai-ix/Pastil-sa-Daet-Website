<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | FAQ</title>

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
                        <h1 class="text-primary fw-bold">FAQ</h1>
                        <p class="text-primary mb-0">Quick answers about ordering, pick-up and delivery.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ filters and accordion -->
        <section class="py-5">
            <div class="container">
                <fieldset class="mb-4">
                    <legend class="visually-hidden">Filter questions by topic</legend>
                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="FAQ categories">
                        <input class="btn-check" type="radio" name="faq-category" id="faq-cat-all" value="all" autocomplete="off" checked>
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="faq-cat-all">All</label>

                        <input class="btn-check" type="radio" name="faq-category" id="faq-cat-ordering" value="ordering" autocomplete="off">
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="faq-cat-ordering">Ordering</label>

                        <input class="btn-check" type="radio" name="faq-category" id="faq-cat-pickup" value="pickup" autocomplete="off">
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="faq-cat-pickup">Pick-up &amp; dine-in</label>

                        <input class="btn-check" type="radio" name="faq-category" id="faq-cat-delivery" value="delivery" autocomplete="off">
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="faq-cat-delivery">Delivery</label>

                        <input class="btn-check" type="radio" name="faq-category" id="faq-cat-account" value="account" autocomplete="off">
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="faq-cat-account">Account</label>
                    </div>
                </fieldset>

                <div class="accordion accordion-flush border rounded-4 overflow-hidden mb-4" id="faq-accordion">
                    <div class="accordion-item faq-item" data-faq-category="pickup">
                        <h2 class="accordion-header" id="faq-heading-1">
                            <button class="accordion-button text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-1" aria-expanded="true" aria-controls="faq-collapse-1">
                                Can I order ahead for pick-up?
                            </button>
                        </h2>
                        <div id="faq-collapse-1" class="accordion-collapse collapse show" aria-labelledby="faq-heading-1">
                            <div class="accordion-body text-grey">
                                Yes. Choose your items, set a pick-up time that fits your schedule, and we'll have your order ready.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-faq-category="delivery">
                        <h2 class="accordion-header" id="faq-heading-2">
                            <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-2" aria-expanded="false" aria-controls="faq-collapse-2">
                                Do you deliver?
                            </button>
                        </h2>
                        <div id="faq-collapse-2" class="accordion-collapse collapse" aria-labelledby="faq-heading-2">
                            <div class="accordion-body text-grey">
                                Yes. Our partner, Delive Ren, delivers. Message our Facebook page, Pastil sa Daet CNSC Branch, to arrange it. See the <a href="delivery-apps.php" class="text-danger text-decoration-underline">Delivery</a> page. You can also order ahead for pick-up or dine in at our shop.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-faq-category="ordering">
                        <h2 class="accordion-header" id="faq-heading-3">
                            <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-3" aria-expanded="false" aria-controls="faq-collapse-3">
                                What is the daily bundle?
                            </button>
                        </h2>
                        <div id="faq-collapse-3" class="accordion-collapse collapse" aria-labelledby="faq-heading-3">
                            <div class="accordion-body text-grey">
                                Our daily bundle is a value meal promo offered every day. Ask our staff for today's bundle inclusions or check the <a href="menu.php" class="text-danger text-decoration-underline">Menu &amp; Order</a> page.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-faq-category="ordering">
                        <h2 class="accordion-header" id="faq-heading-4">
                            <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-4" aria-expanded="false" aria-controls="faq-collapse-4">
                                Can I change or cancel my order?
                            </button>
                        </h2>
                        <div id="faq-collapse-4" class="accordion-collapse collapse" aria-labelledby="faq-heading-4">
                            <div class="accordion-body text-grey">
                                If your order has not started preparing yet, please <a href="contact.php" class="text-danger text-decoration-underline">contact us</a> right away with your order number so we can help update or cancel it.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-faq-category="account">
                        <h2 class="accordion-header" id="faq-heading-5">
                            <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-5" aria-expanded="false" aria-controls="faq-collapse-5">
                                Do I need an account to order?
                            </button>
                        </h2>
                        <div id="faq-collapse-5" class="accordion-collapse collapse" aria-labelledby="faq-heading-5">
                            <div class="accordion-body text-grey">
                                No. You can continue as a guest on the Menu &amp; Order page, though creating an account lets you save your details and view past orders in My Orders.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-faq-category="ordering">
                        <h2 class="accordion-header" id="faq-heading-6">
                            <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-6" aria-expanded="false" aria-controls="faq-collapse-6">
                                How do I pay?
                            </button>
                        </h2>
                        <div id="faq-collapse-6" class="accordion-collapse collapse" aria-labelledby="faq-heading-6">
                            <div class="accordion-body text-grey">
                                You can pay in person when you pick up or dine in at our shop. For delivery, the payment details are arranged with us and our delivery partner when you message our Facebook page.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item faq-item" data-faq-category="account">
                        <h2 class="accordion-header" id="faq-heading-7">
                            <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-7" aria-expanded="false" aria-controls="faq-collapse-7">
                                Where can I read your Privacy Policy?
                            </button>
                        </h2>
                        <div id="faq-collapse-7" class="accordion-collapse collapse" aria-labelledby="faq-heading-7">
                            <div class="accordion-body text-grey">
                                <p class="mb-2">Our Privacy Policy explains what information we collect and why.</p>
                                <a href="privacy-policy.php" class="btn greenbutton vfmenu rounded-pill fw-bold px-3">Read the Privacy Policy</a>
                            </div>
                        </div>
                    </div>
                </div>

                <p id="faq-empty-state" class="text-center text-grey py-3" role="status" aria-live="polite" hidden>
                    No questions found in this category yet.
                </p>

                <!-- Still need help callout -->
                <div class="card bg-whitegreen border-0 rounded-4 p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Still need help?</h2>
                        <p class="text-grey mb-0">Send us a message and we'll get back to you.</p>
                    </div>
                    <a href="contact.php" class="btn greenbutton vfmenu rounded-pill fw-bold px-4 text-nowrap">Contact us</a>
                </div>
            </div>
        </section>
    </main>

    <!-- Site footer -->
    <?php include '../include/footer-costumer.php'; ?>

</body>
</html>
