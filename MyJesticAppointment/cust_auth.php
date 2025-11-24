<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['cust_logged_in']) || $_SESSION['cust_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
