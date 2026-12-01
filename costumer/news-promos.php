<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | News &amp; Promos</title>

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
                        <h1 class="text-primary fw-bold">News &amp; Promos</h1>
                        <p class="text-primary mb-0">What's new at Pastil sa Daet.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Category filters and updates grid -->
        <section class="py-5">
            <div class="container">
                <fieldset class="mb-4">
                    <legend class="visually-hidden">Filter updates by type</legend>
                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="News and promos categories">
                        <input class="btn-check" type="radio" name="news-category" id="news-cat-all" value="all" autocomplete="off" checked>
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="news-cat-all">All</label>

                        <input class="btn-check" type="radio" name="news-category" id="news-cat-promos" value="promos" autocomplete="off">
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="news-cat-promos">Promos</label>

                        <input class="btn-check" type="radio" name="news-category" id="news-cat-news" value="news" autocomplete="off">
                        <label class="btn greenbutton-filter rounded-pill px-3 fw-bold" for="news-cat-news">News</label>
                    </div>
                </fieldset>

                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-4 news-item" data-news-category="promos">
                        <article class="card h-100">
                            <img class="card-img-top rounded-3" src="../assets/images/Foods/dailybundle.png" alt="Daily bundle promo">
                            <div class="card-body d-flex flex-column p-0 pt-3">
                                <div>
                                    <span class="badge bg-warning text-white rounded py-1 px-2">Promo</span>
                                </div>
                                <h2 class="card-title h5 fw-bold mt-2">Daily bundle</h2>
                                <p class="card-text text-grey">Our bundle promo, offered every day. Ask for today's bundle or order it ahead.</p>
                                <div class="mt-auto pt-2">
                                    <a href="menu.php" class="btn greenbutton fw-bold px-3 py-2 rounded-5">Order the bundle</a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4 news-item" data-news-category="promos">
                        <article class="card h-100">
                            <img class="card-img-top rounded-3" src="../assets/images/Foods/010a356d-44f0-47cf-bfce-4ae2a72e2767.jpg" alt="Promo photo">
                            <div class="card-body d-flex flex-column p-0 pt-3">
                                <div>
                                    <span class="badge bg-warning text-white rounded py-1 px-2">Promo</span>
                                </div>
                                <h2 class="card-title h5 fw-bold mt-2">Pastil sa Daet 6+1 Forever Promo</h2>
                                <p class="card-text text-grey">Buy 6 of any variety and get 1 for FREE</p>
                                <div class="mt-auto pt-2">
                                    <a href="menu.php" class="btn greenbutton fw-bold px-3 py-2 rounded-5">Order now</a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4 news-item" data-news-category="news">
                        <article class="card h-100">
                            <img class="card-img-top rounded-3" src="../assets/images/photoplaceholder.png" alt="News photo">
                            <div class="card-body d-flex flex-column p-0 pt-3">
                                <div>
                                    <span class="badge bg-secondary text-dark rounded py-1 px-2">News</span>
                                </div>
                                <h2 class="card-title h5 fw-bold mt-2">Extended Dining</h2>
                                <p class="card-text text-grey">The need for more space, gives new opportunities that’ll make our shop grow.</p>
                                <div class="mt-auto pt-2">
                                    <a href="about.html" class="btn greenbutton vfmenu fw-bold px-3 py-2 rounded-5">Read more</a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <p id="news-empty-state" class="col-12 text-center text-grey py-3" role="status" aria-live="polite" hidden>
                        No updates are available in this category yet.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <!-- Site footer -->
    <?php include '../include/footer-costumer.php'; ?>

</body>
</html>
