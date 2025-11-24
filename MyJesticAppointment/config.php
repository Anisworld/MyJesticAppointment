<?php
$db_user = "root";
$db_pass = "";
$db_name = "myjesticappointment_db";

// Create MySQLi connection
$conn = new mysqli('localhost', $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>