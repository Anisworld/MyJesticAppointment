<?php
require_once('config.php'); 

function getAllStaff() {
    global $conn;
    
    $staff = [];
    $query = "SELECT staff_id, name, email, role, phone_num FROM staff";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $staff[] = $row;
        }
    }
    
    return $staff;
}

function getStaffById($id) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM staff WHERE staff_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    return mysqli_fetch_assoc($result);
}

function isEmailExists($email) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT staff_id FROM staff WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

function isPhoneExists($phone) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT staff_id FROM staff WHERE phone_num = ?");
    mysqli_stmt_bind_param($stmt, "s", $phone);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

function addStaff($name, $email, $password, $role, $phone_num) {
    global $conn;
    
    if (isEmailExists($email)) {
        $_SESSION['error'] = "Email already exists";
        return false;
    }
    
    if (isPhoneExists($phone_num)) {
        $_SESSION['error'] = "Phone number already exists";
        return false;
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO staff (name, email, password, role, phone_num) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        error_log("Prepare failed: " . mysqli_error($conn));
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $hashed_password, $role, $phone_num);
    $result = mysqli_stmt_execute($stmt);
    
    if (!$result) {
        error_log("Execute failed: " . mysqli_stmt_error($stmt));
    }
    
    mysqli_stmt_close($stmt);
    return $result;
}

function updateStaff($id, $name, $email, $role, $phone_num) {
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE staff SET name=?, email=?, role=? , phone_num=? WHERE staff_id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $role, $phone_num, $id);
    return mysqli_stmt_execute($stmt);
}

function deleteStaff($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "DELETE FROM staff WHERE staff_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    return mysqli_stmt_execute($stmt);
}
?>