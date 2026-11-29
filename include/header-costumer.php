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

<header class="bg-white shadow-sm sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light ">
        <div class="container">
            <!-- Brand logo and name -->
            <a class="navbar-brand text-dark fw-bold me-xl-5" href="home.html">
                <img src="../assets/images/icon.jpg" alt="Logo"
                    class="me-2 icon d-inline-block align-text-center ">Pastil sa Daet</a>

            <!-- Compact search shown beside the brand on mobile. -->
            <form class="search-bar mobile-header-search d-lg-none" role="search">
                <span class="material-symbols-outlined search-icon">search</span>
                <input class="form-control search-input" type="search" placeholder="Search" aria-label="Search menu">
            </form>

            <!-- Mobile menu toggle -->
            <button class="navbar-toggler shadow-none border border-2 border-dark" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
                                            
            <!-- Offcanvas navigation panel -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">

                <!-- Offcanvas header with brand, mobile search, and close control -->
                <div class="offcanvas-header border-bottom mx-3 p-0">
                    <a class="navbar-brand fs-3 text-dark fw-bold" href="home.html">
                        <img src="../assets/images/icon.jpg" alt="Logo" width="50" height="50"
                            class="d-inline-block align-text-center">Pastil sa Daet</a>

                    <!-- Mobile search -->
                    <form class="search-bar off-can me-lg-3 ">
                        <span class="material-symbols-outlined search-icon">search</span>
                        <input class="form-control search-input " type="search" placeholder="Search"
                            aria-label="Search">
                    </form>

                    <!-- Close the offcanvas panel -->
                    <button type="button" class="btn-close border border-2 border-dark" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>

                </div>



                <!-- Offcanvas navigation and account actions -->
                <div class="offcanvas-body d-flex flex-column flex-lg-row px-xxl-5 pb-5 pb-lg-0">

                    <!-- Mobile-only page indicator -->
                    <div class="d-lg-none d-flex justify-content-between align-items-center mb-3">
                        <h1 id="offcanvasNavbarLabel" class="fw-bold">Navigation</h1>
                        <p class="my-2 text-grey">You're on Menu &amp; Order</p>
                    </div>

                    <!-- Main page navigation -->
                    <ul class="navbar-nav justify-content-center align-items-stretch">
                        <li class="nav-item d-flex flex-column">
                            <a class="nav-link text-nowrap my-lg-0 my-2 px-3 py-1 btn text-dark fw-bold"
                                href="home.html">Home</a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link text-nowrap my-lg-0 my-sm-2 px-3 py-1 btn active text-grey"
                                aria-current="page" href="menu.php">Menu &amp; Order</a>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link text-nowrap my-lg-0 my-sm-2 px-3 py-1 btn text-grey"
                                href="about.html">About us</a>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link text-nowrap my-lg-0 my-sm-2 px-3 py-1 btn text-grey"
                                href="contact.html">Contact</a>
                        </li>
                    </ul>

                    <hr class="d-block d-lg-none">
                    <!-- Search, sign-in, and order links -->
                    <div class="d-flex gap-lg-3 flex-lg-row flex-column ms-xxl-5 ">

                        <!-- Desktop search -->
                        <form class="search-bar d-none d-lg-flex" role="search">
                            <span class="material-symbols-outlined search-icon">search</span>
                            <input class="form-control search-input " type="search" placeholder="Search"
                                aria-label="Search menu, orders, or help...">
                        </form>
                        <a href="index.php"
                            class="nav-link sign-in-btn text-nowrap text-black btn fw-bold my-lg-0 my-2 px-3 py-1 rounded-5 text-decoration-none ">Sign-in</a>
                        <a href="#"
                            class="redbutton myorder-btn text-nowrap btn fw-bold px-4 py-1 rounded-5 text-decoration-none  ">My
                            Orders</a>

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