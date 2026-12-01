<?php
    // Contact page: the form posts to include/send_message.php.
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['contact_token'])) {
        $_SESSION['contact_token'] = bin2hex(random_bytes(16));
    }
    $error = $_SESSION['contact_error'] ?? '';
    $old   = $_SESSION['contact_old'] ?? [];
    unset($_SESSION['contact_error']);   // show the error only once
    function e($text): string { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet | Contact</title>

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

    <!-- Menu page content -->
    <main>
        <!--Page headers-->
        <section class="bg-warning py-4">
            <div class="container">
                <div class="row">
                    <h1 class="text-primary fw-bold">Contact</h1>
                    <p class="text-primary">Got a question? Let’s talk about your next pastil meal.</p>
                </div>
            </div>
        </section>

        <!--Contact-->
        <section class="py-5">
            <div class="container">
                <div class="row px-lg-5">
                    <div class="col-lg-6">
                        <h2 class="fw-bold mb-3 ms-0">We’re here to help.</h2>
                        <p class="text-grey my-2 ms-0">Ask about visiting the shop, the daily bundle, or share feedback on your meal.</p>

                        <p class="card-text text-grey m-0">Phone</p>
                        <p class="card-text">09083428205</p>
                        <p class="card-text text-grey m-0">Email</p>
                        <p class="card-text ">ericocta2424@gmail.com</p>
                        <p class="card-text text-grey m-0">Social</p>
                        <p class="card-text ">Facebook / Messenger: <a href="https://www.facebook.com/profile.php?id=100084821563219" class="card-text text-grey m-0">Pastil sa Daet CNSC Branch</a></p>
                        <div class="bg-whitegreen p-3 rounded">
                            <h5 class="fw-bold">Ready to order?</h5>
                            <p>Choose your meal and set a pick-up time on our Menu & Order page.</p>
                            <a class="greenbutton vfmenu tbundle btn fw-bold px-4 py-2 rounded-5 text-decoration-none" href="menu.php">Menu & Order</a>
                        </div>
                        
                   </div>
                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <form id="contact-form" class="card p-3 p-md-4" method="post" action="../include/send_message.php" aria-labelledby="contact-form-heading">
                            <input type="hidden" name="token" value="<?= e($_SESSION['contact_token']) ?>">
                            <h4 id="contact-form-heading" class="fw-bold mb-2">Send us a message</h4>
                            <p class="text-grey mb-4">Questions, feedback, or a visit in mind? Leave us a note. All fields are required.</p>

                            <div class="mb-3">
                                <label for="contact-name" class="form-label fw-bold">Name <span aria-hidden="true">*</span></label>
                                <input class="form-control" type="text" id="contact-name" name="name" autocomplete="name" placeholder="Your name" maxlength="100" value="<?= e($old['name'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="contact-email" class="form-label fw-bold">Email <span aria-hidden="true">*</span></label>
                                <input class="form-control" type="email" id="contact-email" name="email" autocomplete="email" placeholder="you@example.com" maxlength="255" value="<?= e($old['email'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="contact-topic" class="form-label fw-bold">What's this about? <span aria-hidden="true">*</span></label>
                                <select class="form-select" id="contact-topic" name="topic" required>
                                    <option value="" <?= empty($old['topic']) ? 'selected' : '' ?> disabled>Choose a topic</option>
                                    <option value="menu" <?= ($old['topic'] ?? '') === 'menu' ? 'selected' : '' ?>>Menu or daily bundle</option>
                                    <option value="visit" <?= ($old['topic'] ?? '') === 'visit' ? 'selected' : '' ?>>Visiting the shop</option>
                                    <option value="feedback" <?= ($old['topic'] ?? '') === 'feedback' ? 'selected' : '' ?>>Feedback</option>
                                    <option value="other" <?= ($old['topic'] ?? '') === 'other' ? 'selected' : '' ?>>Something else</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="contact-message" class="form-label fw-bold">Message <span aria-hidden="true">*</span></label>
                                <textarea class="form-control" id="contact-message" name="message" rows="5" placeholder="How can we help?" maxlength="2000" required><?= e($old['message'] ?? '') ?></textarea>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="contact-consent" name="consent" required>
                                <label class="form-check-label" for="contact-consent">
                                    I agree to the <a href="privacy-policy.php" class="text-danger text-decoration-underline">Privacy Policy</a> and to being contacted about my message. <span aria-hidden="true">*</span>
                                </label>
                            </div>
                            <button type="submit" class="btn redbutton rounded-pill w-100">Send message</button>
                            <?php if ($error !== ''): ?>
                            <p class="text-danger small mt-2 mb-0" role="alert"><?= e($error) ?></p>
                            <?php endif; ?>
                            <p class="text-grey small mt-2 mb-0">For food orders, please use <a href="menu.php" class="text-danger text-decoration-underline">Menu &amp; Order</a>. This form is for inquiries, not order confirmation.</p>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Visit information -->
        <section class="bg-whitegreen py-5">
            <div class="container">
                <div class="row justify-content-center px-lg-5">
                    <div class="col-lg-10">
                        <h2 class="fw-bold mb-2">Find us in Daet.</h2>
                        <p class="text-grey mb-4">Stop by for dine-in or take-out. Planning a visit? Check the shop details before you head over.</p>
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-6">
                                <div class="card h-100 p-3 p-md-4">
                                    <h3 class="h5 card-title fw-bold">Plan your visit</h3>
                                    <p class="card-text text-grey m-0">Address</p>
                                    <p class="card-text">F. Pimentel Avenue, Barangay 2, in front of the CNSC waiting shed, behind Pet’s N Hooman, Daet, Camarines Norte</p>
                                    <p class="card-text text-grey m-0">Hours</p>
                                    <p class="card-text">8:00 AM – 8:00 PM</p>
                                    <p class="card-text text-grey m-0">Services</p>
                                    <p class="card-text mb-0">Dine-in · Take-out</p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <iframe class="rounded visit-us-map" src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d592.8006834145576!2d122.9557893481202!3d14.109057498396417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sen!2sph!4v1793367032269!5m2!1sen!2sph" 
                                allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" ></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Order-ahead call to action -->
        <section class="bg-secondary py-4">
            <div class="container">
                <div class="row justify-content-center align-items-center px-lg-5">
                    <div class="col-lg-9">
                        <h2 class="fw-bold mb-2">A meal that fits your day.</h2>
                        <p class="mb-0">Dine in, take it to go, or Order Now for pick-up. For delivery, message our Facebook page.</p>
                    </div>
                    <div class="col-lg-3 d-flex justify-content-lg-end mt-3 mt-lg-0">
                        <a href="menu.php" class="btn redbutton fw-bold px-4 py-2 rounded-pill text-decoration-none">Order Now</a>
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