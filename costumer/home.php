<?php
    // Home page. The product sections follow what is set in Admin > Products.
    require __DIR__ . '/../db/pastil_db.php';

    $products = $pdo->query('SELECT p.*, c.slug AS category
                             FROM products p LEFT JOIN categories c ON c.id = p.category_id
                             ORDER BY p.id DESC')->fetchAll();

    // Customer favorites: the products switched on in admin (up to 3).
    $favorites = array_slice(array_values(array_filter($products, fn($p) => !empty($p['is_favorite']))), 0, 3);

    // First available product with a label; the preferred category goes first.
    function pick_product(array $products, string $label, string $preferred): ?array {
        $matches = array_values(array_filter($products, fn($p) => $p[$label] && $p['is_available']));
        foreach ($matches as $product) {
            if ($product['category'] === $preferred) return $product;
        }
        return $matches[0] ?? null;
    }
    $bundle      = pick_product($products, 'is_daily_promo', 'bundles');   // Today's bundle
    $best_seller = pick_product($products, 'is_best_seller', 'pastil');    // Best seller feature

    function e($text): string { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
    function photo(?array $product): string { return e(($product['image'] ?? '') ?: '../assets/images/photoplaceholder.png'); }
    function peso($amount): string { return '₱' . number_format((float)$amount, 2); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | Home</title>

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

    <!-- Homepage content -->
    <main>
        <!-- Hero section: brand message, order links, and featured image -->
        <section class="bg-warning py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-sm-12">
                        <span class="badge bg-secondary text-dark rounded ">
                           <p class="m-0 p-0"><span class="fs-6">•</span>  Pastil sa Daet · since 2023</p>
                        </span>
                        
                        <div class="titlebar">
                            <h1 class="my-4 hero-title">Pastil made fresh, ready when you are.</h1>
                            <p class="text-white">Order ahead for pick-up, dine in at our shop, or get it delivered by our partner, Delive Ren.</p>
                        </div>

                        <div class="hero-btn mb-4">
                            <a href="menu.php" class="greenbutton btn fw-bold px-3 py-2 rounded-5 text-decoration-none ">Orders ahead</a>
                            <a href="menu.php" class="stmbutton btn fw-bold px-3 py-2 rounded-5 text-decoration-none   ">See the menu</a>
                        </div>
                        
                    </div>

                    <div class="col-lg-6 col-sm-12">
                        <img class="rounded hero-img" src="../assets/images/photoplaceholder.png" alt="Hero food image" >
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick service highlights -->
        <section class="py-4">
            <div class="container px-lg-5">
                <div class="row px-lg-4">
                    <div class="col-lg-4 ">
                        <div class="d-flex gap-2">
                            <img src="../assets/images/Dine_in_Take_out.png" alt="Dine-in" height="50" width="50">
                            <p class="m-0 "><b>Dine-in & take-out</b><br><span class="text-grey">Eat in our shop or grab it to go.</span></p>
                        </div>
                    </div>
                    <div class="col-lg-4 ">
                        <div class="d-flex gap-2">
                            <img src="../assets/images/feature-delivery.png" alt="Delivery" height="50" width="50">
                            <p class="m-0"><b>Delivery via Delive Ren</b><br><span class="text-grey">Arrange delivery through our Facebook page.</span></p>
                        </div>
                    </div>
                    <div class="col-lg-4 ">
                        <div class="d-flex gap-2">
                            <img src="../assets/images/feature-bundle.png" alt="Daily bundle" height="50" width="50">
                            <p class="m-0"><b>Daily bundle</b><br><span class="text-grey">A bundle promo, every single day.</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr>

        <!-- Customer favorites and menu link -->
        <section class="py-5">
            <div class="container">
                <div class="row px-lg-4">
                    <!-- Favorites section heading -->
                    <div class="col-lg-12 px-lg-5">
                        <div class="sfheader d-flex justify-content-between align-items-center">
                            <h2 class="fw-bold text-start">Customer favorites</h2>
                            <a href="menu.php" class="d-none d-sm-none d-lg-block greenbutton vfmenu btn fw-bold px-4 py-2 rounded-5 text-decoration-none  ">View full menu</a>
                        </div>
                        
                    </div>
                </div>
                
                    <!-- Product cards: chosen in Admin > Products -->
                <div class="row py-lg-4 px-lg-5">
                    <?php foreach ($favorites as $product): ?>
                    <div class=" col-lg-4 p-2">
                        <div class="card occupied h-100">
                            <img class="card-img-top rounded-3 menu" src="<?= photo($product) ?>" alt="<?= e($product['name']) ?>">
                            <div class="card-body p-0 pt-2">
                                <?php if ($product['is_best_seller']): ?>
                                    <span class="badge bg-secondary text-dark rounded py-1">● Best seller</span>
                                <?php elseif ($product['is_daily_promo']): ?>
                                    <span class="badge bg-warning text-white rounded py-1 px-2 mb-2">■ Daily promo</span>
                                <?php endif; ?>
                                <h3 class="card-title fw-bold mt-2"><?= e($product['name']) ?></h3>
                                <p class="card-text text-grey"><?= nl2br(e($product['description'])) ?></p>
                            </div>
                            <div class="pricerow d-flex justify-content-between align-items-center px-3 my-2">
                                <p class="fw-bold m-0"><?= peso($product['price']) ?></p>
                                <?php if ($product['is_available']): ?>
                                    <a href="menu.php?add=<?= (int)$product['id'] ?>" class="greenbutton add btn fw-bold px-3 py-2 rounded-5 text-decoration-none ">Add</a>
                                <?php else: ?>
                                    <button type="button" class="greenbutton btn fw-bold px-3 py-2 rounded-5" disabled>Sold out</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (!$favorites): ?>
                        <p class="col-12 text-center text-grey py-3">Our customer favorites are coming soon. See the full menu for what we have today.</p>
                    <?php endif; ?>
                </div>
                <a href="menu.php" class="d-block d-lg-none d-sm-block greenbutton vfmenu btn fw-bold px-4 py-2 mt-3 rounded-5 text-decoration-none  ">View full menu</a>
            </div>

        </section>
        
        <!-- Daily bundle promotion -->
        <section class="bg-secondary py-5">
            <div class="container">
                <div class="row d-flex justify-content-center align-items-center px-lg-5">
                    <div class="col-lg-6 p-lg-2">
                        <img class="rounded todaybundle-img" alt="<?= e($bundle['name'] ?? 'Bundle image') ?>" src="<?= photo($bundle) ?>">
                    </div>
                    <div class="col-lg-6 pt-3 pt-lg-0 px-lg-5">
                        <h2 class="fw-bold">Today's bundle</h2>
                        <?php if ($bundle): ?>
                            <h3 class="h4 fw-bold"><?= e($bundle['name']) ?> · <?= peso($bundle['price']) ?></h3>
                            <p><?= nl2br(e($bundle['description'] ?: 'Order today’s bundle ahead.')) ?></p>
                            <a class="redbutton tbundle btn fw-bold px-4 py-2 rounded-5 text-decoration-none" href="menu.php?add=<?= (int)$bundle['id'] ?>">Order the bundle</a>
                        <?php else: ?>
                            <p>Our bundle promo is offered every day. Ask for today’s bundle or order it ahead.</p>
                            <a class="redbutton tbundle btn fw-bold px-4 py-2 rounded-5 text-decoration-none" href="menu.php">See the menu</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Three-step order-ahead guide -->
        <section class="bg-whitegreen py-5">
            <div class="container">
                <div class="row px-lg-5">
                    <div class="col-lg-12">
                        <h2 class="fw-bold ">Order ahead in three steps</h2>
                        <p class="text-grey m-0">Skip the wait. Choose your items, set a pick-up time, and we’ll have it ready.</p>
                    </div>
                </div>

                <div class="row py-4 px-lg-5">
                    <div class="col-lg-4 p-2 d-flex align-self-stretch">
                        <div class="card">
                            <div class="card-body">
                                <span class="badge oasbadge bg-secondary text-dark  rounded-circle">1</span>
                                <h5 class="card-title fw-bold mt-3"> Choose your pastil</h5>
                                <p class="text-grey">Pick your pastil, the daily bundle, or add-ons from the menu.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 p-2 d-flex align-self-stretch">
                        <div class="card">
                            <div class="card-body">
                                <span class="badge oasbadge bg-secondary text-dark  rounded-circle">2</span>
                                <h5 class="card-title fw-bold mt-3"> Set a time that fits your day</h5>
                                <p class="text-grey">Choose a pick-up time that suits you so your order is ready when you arrive.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 p-2 d-flex align-self-stretch">
                        <div class="card">
                            <div class="card-body">
                                <span class="badge oasbadge bg-secondary text-dark  rounded-circle">3</span>
                                <h5 class="card-title fw-bold mt-3">Pick up, dine in, or get it delivered</h5>
                                <p class="text-grey">Take-out and dine-in at our shop. For delivery, message our Facebook page.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pastil brand story -->
        <section class="py-5">
            <div class="container">
                <div class="row px-lg-5">
                    <div class="col-lg-6">
                        <img class="rounded home-story d-block d-lg-none" src="<?= photo($best_seller) ?>" alt="<?= e($best_seller['name'] ?? 'Pastil') ?>" >
                        <span class="badge bg-secondary text-dark rounded py-1 px-2 mt-4">● Best seller</span> 
                        <h2 class="fw-bold my-3 ms-0">Pastil, our first and still our favorite</h2>
                        <p class="text-grey my-2 ms-0">We started in 2023 with just pastil, and it is still the dish our customers come back for. We have since expanded our space so more of you can dine in.</p>
                        <a class="redbutton tbundle btn fw-bold px-4 py-2 my-2 rounded-5 text-decoration-none" href="menu.php<?= $best_seller ? '?add=' . (int)$best_seller['id'] : '' ?>">Add <?= e($best_seller['name'] ?? 'pastil') ?> to my order</a>
                    </div>
                    <div class="col-lg-6">
                        <img class="rounded home-story d-none d-lg-block" src="<?= photo($best_seller) ?>" alt="<?= e($best_seller['name'] ?? 'Pastil') ?>" >
                    </div>
                </div>
            </div>
        </section>

        <!-- Store details and map -->
        <section class=" py-5">
            <div class="container">
                <div class="row px-lg-5">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title fw-bold">Visit Us</h4>
                                <p class="card-text text-grey m-0">Address</p>
                                <p class="card-text">F. Pimentel Avenue, Barangay 2, in front of the CNSC waiting shed, behind Pet’s N Hooman, Daet, Camarines Norte</p>
                                <p class="card-text text-grey m-0">Hours</p>
                                <p class="card-text ">8:00 AM – 8:00 PM</p>
                                <p class="card-text text-grey m-0">Services</p>
                                <p class="card-text ">Dine-in · Take-out · Delivery through Delive Ren</p>
                                <div class="card-button d-flex flex-column" id="delivery-apps">
                                    <a href="#" class="greenbutton vfmenu btn fw-bold px-4 py-2 m-2 rounded-5 text-decoration-none  ">Get directions</a>
                                    <a href="delivery-apps.php" class="greenbutton vfmenu btn fw-bold px-4 py-2 m-2 rounded-5 text-decoration-none  ">Arrange delivery</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <iframe class="rounded visit-us-map" src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d592.8006834145576!2d122.9557893481202!3d14.109057498396417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sen!2sph!4v1793367032269!5m2!1sen!2sph" 
                         style="border:1.2px solid #FFFFFF;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" ></iframe>
                    </div>
                </div>
            </div>

        </section>

        <!-- Frequently asked questions -->
        <section class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 px-5">
                        <h2 class="fw-bold ">Frequently asked questions</h2>
                        <div class="accordion accordion-flush">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq-heading-one">
                                <button class="accordion-button text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-one" aria-expanded="true" aria-controls="faq-one">
                                    Can I order ahead for pick-up?
                                </button>
                                </h2>
                                <div id="faq-one" class="accordion-collapse collapse show" aria-labelledby="faq-heading-one">
                                <div class="accordion-body text-grey">
                                    Yes. Choose your items, set a pick-up time that fits your schedule, and we’ll have your order ready.
                                </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq-heading-two">
                                <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-two" aria-expanded="false" aria-controls="faq-two">
                                    Do you deliver?
                                </button>
                                </h2>
                                <div id="faq-two" class="accordion-collapse collapse" aria-labelledby="faq-heading-two">
                                <div class="accordion-body text-grey">
                                    Yes. We offer delivery through our partner delivery apps. You can also order ahead for pick-up or dine in at our shop.
                                </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq-heading-three">
                                <button class="accordion-button collapsed text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-three" aria-expanded="false" aria-controls="faq-three">
                                    What is the daily bundle?
                                </button>
                                </h2>
                                <div id="faq-three" class="accordion-collapse collapse" aria-labelledby="faq-heading-three">
                                <div class="accordion-body text-grey">
                                    The daily bundle is our everyday promo meal deal. Ask our staff for today's bundle inclusions or check the Menu & Order page for the latest offer.    
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>

        </section>

    </main>

    <!-- Site footer -->
    <?php include '../include/footer-costumer.php'; ?>

   <!-- =========================================== -->

</body>
</html>