<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_logged_in'])) {
    header("Location: ../costumer/index.php");
    exit;
}

if (empty($_SESSION[""])) {

header("");

}