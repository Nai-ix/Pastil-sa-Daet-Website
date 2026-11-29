<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_logged_in'])) {
    header("Location: admin/admin-dashboard.php"); 
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === 'admin@pastilsadaet.com' && $pass === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $user;
        header("Location: admin/admin-dashboard.php"); exit;
    } else {
        $error = "Invalid username or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet – Admin Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/styles/admin.css?v=<?= time() ?>">
    <link rel="stylesheet" href="assets/styles/admin-login.css">
</head>
<body>

<div class="login-wrapper">

    <!-- Brand -->
    <div class="login-brand">
        <div class="login-brand-name">
            <img src="assets/images/logo2-removebg-preview.png" alt="Pastil sa Daet Logo" class="logo-image">
            Pastil sa Daet
        </div>
    </div>

    <!-- Card -->
    <div class="login-card mt-7">
        <div class="mb-3">
            <span class="admin-badge-login">Admin Dashboard</span>
        </div>
        <h2>Admin sign in</h2>
        <p class="login-desc">For Pastil sa Daet staff only.</p>

        <?php if ($error): ?>
        <div class="d-flex align-items-start gap-2 p-3 rounded-3 mb-3 login-error">
            <span></span>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <form action="admin-login.php" method="POST">

            <div class="mb-3 email-field">
                <label for="username" class="form-label login-label"><b>Email</b></label>
                <input type="text"
                       id="username"
                       name="username"
                       class="form-control"
                       placeholder="admin@example.com"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       required
                       autofocus>
            </div>
            <div class="mb-4">
                <div class="label-row d-flex justify-content-between align-items-center">
                    <label for="password" class="form-label">
                        <b>Password</b>
                    </label>
                    <a href="" class="redline">Forgot Password?</a>
                </div>
                    <div class="passField">
                        <input type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required>
                        <button type="button" class="clickToggle" id="toggleText">Show</button>
                    </div>

                    <script>
                        const input  = document.getElementById('password');
                        const toggle = document.getElementById('toggleText');

                        toggle.addEventListener('click', () => {
                            const isHidden = input.type === 'password';
                            input.type = isHidden ? 'text' : 'password';
                            toggle.textContent = isHidden ? 'Hide' : 'Show';
                        });
                    </script>
            </div>
            <button type="submit" class="btn-login">Sign in</button>
            <a href="#" class="redline text-center d-block pt-3">Back to  website</a>
        </form>
    </div>

    <div class="login-footer">
        © 2026 Pastil sa Daet · Admin Panel
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
