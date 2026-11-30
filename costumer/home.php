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
    <header class="bg-white shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light ">
            <div class="container">
                <!-- Brand logo and name -->
                <a class="navbar-brand text-dark fw-bold me-xl-5" href="home.php">
                    <img src="../assets/images/icon.jpg" alt="Logo" class="me-2 icon d-inline-block align-text-center ">Pastil sa Daet</a>

                <!-- Compact search shown beside the brand on mobile. -->
                <form class="search-bar mobile-header-search d-lg-none" role="search">
                    <span class="material-symbols-outlined search-icon">search</span>
                    <input class="form-control search-input" type="search" placeholder="Search" aria-label="Search menu">
                </form>

                <!-- Mobile menu toggle -->
                <button class="navbar-toggler shadow-none border border-2 border-dark"
                type="button" data-bs-toggle="offcanvas" 
                data-bs-target="#offcanvasNavbar" 
                aria-controls="offcanvasNavbar" 
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Offcanvas navigation panel -->
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                
                    <!-- Offcanvas header with brand, mobile search, and close control -->
                    <div class="offcanvas-header border-bottom mx-xxl-3 mx-lg-0 p-0">
                        <a class="navbar-brand fs-3 text-dark fw-bold" href="home.php">
                        <img src="../assets/images/icon.jpg" alt="Logo" width="50" height="50" 
                        class="d-inline-block align-text-center">Pastil sa Daet</a>

                        <!-- Mobile search -->
                        <form class="search-bar off-can me-lg-3">
                            <span class="material-symbols-outlined search-icon">search</span>
                            <input class="form-control search-input " type="search" placeholder="Search" aria-label="Search">
                        </form>

                        <!-- Close the offcanvas panel -->
                        <button type="button" class="btn-close ms-0 border border-2 border-dark" data-bs-dismiss="offcanvas" aria-label="Close"></button>

                    </div>

                    

                    <!-- Offcanvas navigation and account actions -->
                    <div class="offcanvas-body d-flex flex-column flex-lg-row px-5 pb-5 pb-lg-0 ">

                        <!-- Mobile-only page indicator -->
                         <div class="d-lg-none d-flex justify-content-between align-items-center mb-3">
                            <h1 id="offcanvasNavbarLabel" class="fw-bold">Navigation</h1>
                            <p class="my-2 text-grey">You're on Home</p>
                        </div>

                        <!-- Main page navigation -->
                        <ul class="navbar-nav justify-content-center align-items-stretch">
                            <li class="nav-item d-flex flex-column">
                                <a class="nav-link text-nowrap my-lg-0 my-2 px-3 py-1 btn active text-dark fw-bold" aria-current="page" href="home.php">Home</a>
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link text-nowrap my-lg-0 my-sm-2 px-3 py-1 btn text-grey " href="menu.php">Menu & Order</a>
                            </li>
                            <li class="nav-item  ">
                                <a class="nav-link text-nowrap my-lg-0 my-sm-2 px-3 py-1 btn text-grey" href="about.html">About us</a>
                            </li>
                            <li class="nav-item  ">
                                <a class="nav-link text-nowrap my-lg-0 my-sm-2 px-3 py-1 btn text-grey" href="contact.html">Contact</a>
                            </li>
                        </ul>

                        <hr class="d-block d-lg-none">
                        <!-- Search, sign-in, and order links -->
                        <div class="d-flex gap-lg-3 flex-lg-row flex-column ms-xxl-5 ">

                            <!-- Desktop search -->
                            <form class="search-bar d-none d-lg-flex" role="search">
                                <span class="material-symbols-outlined search-icon">search</span>
                                <input class="form-control search-input " type="search" placeholder="Search" aria-label="Search menu, orders, or help...">
                            </form>
                            
                            <a href="index.php" class="nav-link sign-in-btn text-nowrap text-black btn fw-bold my-lg-0 my-2 px-3 py-1 rounded-5 text-decoration-none ">Sign-in</a>
                            <a href="myorders.php" class="redbutton myorder-btn text-nowrap btn fw-bold px-4 py-1 rounded-5 text-decoration-none  ">My Orders</a>

                       </div>
                        <!-- Mobile-only service note -->
                        <div class="d-lg-none d-flex flex-column justify-content-center align-items-center mt-auto">
                            <img src="../assets/images/redpill.png" alt="redpill" width="35" height="7">
                            <p class="my-2 text-grey">Serving Daet since 2023.</p>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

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
                            <p class="text-white">Order ahead for pick-up, dine in at our shop, or get it delivered through our partner apps.</p>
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
                            <img src="../assets/images/circle.png" alt="circle" height="20" width="20">
                            <p class="m-0 "><b>Dine-in & take-out</b><br><span class="text-grey">Eat in our shop or grab it to go.</span></p>
                        </div>
                    </div>
                    <div class="col-lg-4 ">
                        <div class="d-flex gap-2">
                            <img src="../assets/images/triangle.png" alt="triangle" height="20" width="20">
                            <p class="m-0"><b>Delivery via partners</b><br><span class="text-grey">Order on our partner delivery apps.</span></p>
                        </div>
                    </div>
                    <div class="col-lg-4 ">
                        <div class="d-flex gap-2">
                            <img src="../assets/images/square.png" alt="square" height="20" width="20">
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
                                <p class="text-grey">Take-out and dine-in at our shop. For delivery, order through our partner apps.</p>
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
                                <p class="card-text">[Street address, Daet, Camarines Norte]</p>
                                <p class="card-text text-grey m-0">Hours</p>
                                <p class="card-text ">[Opening hours: to be confirmed with the owner]</p>
                                <p class="card-text text-grey m-0">Services</p>
                                <p class="card-text ">Dine-in · Take-out · Delivery through partner apps</p>
                                <div class="card-button d-flex flex-column" id="delivery-apps">
                                    <a href="#" class="greenbutton vfmenu btn fw-bold px-4 py-2 m-2 rounded-5 text-decoration-none  ">Get directions</a>
                                    <a href="#" class="greenbutton vfmenu btn fw-bold px-4 py-2 m-2 rounded-5 text-decoration-none  ">Order on [Delivery partner 1]</a>
                                    <a href="#" class="greenbutton vfmenu btn fw-bold px-4 py-2 m-2 rounded-5 text-decoration-none  ">Order on [Delivery partner 2]</a>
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
                                    Yes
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
                                    Di ko rin alam, ikaw alam mo?    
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
                                <li><a href="home.php" class="footer-link text-grey">Home</a></li>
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
                <div class="col-lg-12">
                    <p class="text-grey fw-light m-0">© 2026 Pastil sa Daet. All rights reserved.</p>
                </div>
            </div>
        </div>
   </footer>

   <!-- Fixed link to return to the top of the page -->
   <a href="#top" class="back-to-top redbutton btn fw-bold px-3 py-2 rounded-5 text-decoration-none d-none" aria-label="Back to top">Back to top</a>

   <!-- =========================================== -->

</body>
</html>