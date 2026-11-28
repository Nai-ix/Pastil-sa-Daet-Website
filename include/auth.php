<?php
/**
 * auth.php — Session guard for admin pages.
 * Include this at the top of every admin page.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: ../admin-login.php");
    exit;
}
