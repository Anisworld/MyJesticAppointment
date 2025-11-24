<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    header("Location: staff_login.php");
    exit;
}

