


<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | Sign-in</title>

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
    
    <!-- Site header and responsive navigation -->
    <?php include '../include/header-costumer.php'; ?>

    <!-- Sign-in page content -->
    <main>
        <section class="signin-section" aria-labelledby="signin-title">
            <div class="container">
                <div class="row align-items-start justify-content-center g-4">
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="signin-intro">
                            <span class="signin-badge">● Pastil sa Daet</span>
                            <h1 id="signin-title" class="signin-title">Welcome back.</h1>
                            <p class="signin-description">Sign in to order ahead, keep your details, and skip the wait.</p>
                            <ul class="signin-benefits">
                                <li><img class="signin-benefit-icon" src="../assets/images/circle.png" alt="" width="16" height="16">Order ahead and pick up when it suits you</li>
                                <li><img class="signin-benefit-icon" src="../assets/images/circle.png" alt="" width="16" height="16">Keep your details for faster checkout</li>
                                <li><img class="signin-benefit-icon" src="../assets/images/circle.png" alt="" width="16" height="16">See today's bundle first</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <form class="signin-card" id="signin-form" aria-labelledby="signin-card-title">
                            <h2 id="signin-card-title">Sign in</h2>
                            <p class="signin-card-description">Use your email or mobile number.</p>

                            <div class="mb-3">
                                <label class="form-label" for="signin-identity">Email or mobile number</label>
                                <input
                                    class="form-control signin-control"
                                    type="text"
                                    id="signin-identity"
                                    name="identity"
                                    placeholder="you@example.com"
                                    autocomplete="username"
                                    required>
                            </div>

                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <label class="form-label mb-1" for="signin-password">Password</label>
                                    <a class="signin-text-link" href="forgot-password.html">Forgot password?</a>
                                </div>
                                <div class="signin-password-control">
                                    <input
                                        class="form-control"
                                        type="password"
                                        id="signin-password"
                                        name="password"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required>
                                    <button
                                        class="signin-password-toggle"
                                        type="button"
                                        id="signin-password-toggle"
                                        data-password-target="signin-password"
                                        aria-label="Show password"
                                        aria-pressed="false">Show</button>
                                </div>
                            </div>

                            <div class="form-check signin-remember">
                                <input class="form-check-input" type="checkbox" id="signin-remember" name="remember">
                                <label class="form-check-label" for="signin-remember">Keep me signed in</label>
                            </div>

                            <button class="signin-submit" type="submit">Sign in</button>
                            <p class="signin-status" id="signin-status" role="status" aria-live="polite" hidden></p>
                            <a class="signin-guest" href="home.php">Continue as guest</a>
                            <p class="signin-secondary-link">New to Pastil sa Daet? <a class="signin-text-link" href="createAccount.html">Create account</a></p>
                        </form>
                    </div>

                    <div class="col-lg-5 d-block d-lg-none">
                        <div class="signin-intro">
                            <span class="signin-badge">● Pastil sa Daet</span>
                            <h1 class="signin-title">Welcome back.</h1>
                            <p class="signin-description">Sign in to order ahead, keep your details, and skip the wait.</p>
                            <ul class="signin-benefits">
                                <li><img class="signin-benefit-icon" src="../assets/images/circle.png" alt="" width="16" height="16">Order ahead and pick up when it suits you</li>
                                <li><img class="signin-benefit-icon" src="../assets/images/circle.png" alt="" width="16" height="16">Keep your details for faster checkout</li>
                                <li><img class="signin-benefit-icon" src="../assets/images/circle.png" alt="" width="16" height="16">See today's bundle first</li>
                            </ul>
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