<?php
session_start();
require_once('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cust_id = $_POST['cust_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_num = $_POST['phone_num'];
    $birth_date = $_POST['birth_date'];
    $address = $_POST['address'];

    // OPTIONAL: Profile image upload handling can go here

    $updateQuery = "UPDATE customer SET name = ?, email = ?, phone_num = ?, birth_date = ?, address = ? WHERE cust_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("sssssi", $name, $email, $phone_num, $birth_date, $address, $cust_id);

    if ($stmt->execute()) {
        $_SESSION['customer_name'] = $name;
        $_SESSION['customer_email'] = $email;
        header("Location: cust_profile.php?success=1");
        exit();
    } else {
        echo "Error updating profile.";
    }
}
?>
