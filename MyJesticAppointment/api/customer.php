<?php
// File: api/customer.php
header('Content-Type: application/json');
require_once('config.php'); 

// Handle DELETE action via GET with ?delete_id=XX
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM customer WHERE cust_id = ?");
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Customer deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to delete customer']);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Handle CREATE action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get raw POST data
    $input = json_decode(file_get_contents('php://input'), true);

    // Check if JSON is valid
    if (!$input) {
        http_response_code(400);
        echo json_encode(['message' => 'Invalid JSON data']);
        exit;
    }

    // Extract and sanitize inputs
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = trim($input['password'] ?? '');
    $phone = trim($input['phone_num'] ?? '');
    $birth_date = trim($input['birth_date'] ?? '');
    $marital_status = trim($input['marital_status'] ?? '');
    $address = trim($input['address'] ?? '');

    // Validate required fields
    if (!$name || !$email || !$password || !$phone || !$birth_date || !$marital_status || !$address) {
        http_response_code(400);
        echo json_encode(['message' => 'All fields are required']);
        exit;
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert data
    $stmt = $conn->prepare("INSERT INTO customer (name, email, password, phone_num, birth_date, marital_status, address, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("sssssss", $name, $email, $hashedPassword, $phone, $birth_date, $marital_status, $address);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Customer created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'Error: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// Handle UPDATE/EDIT action
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['cust_id'])) {
        http_response_code(400);
        echo json_encode(['message' => 'Invalid request or missing customer ID']);
        exit;
    }

    $cust_id = intval($input['cust_id']);
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $phone = trim($input['phone_num'] ?? '');

    if (!$name || !$email || !$phone) {
        http_response_code(400);
        echo json_encode(['message' => 'Name, email and phone are required']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE customer SET name=?, email=?, phone_num=? WHERE cust_id=?");
    $stmt->bind_param("sssi", $name, $email, $phone, $cust_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Customer updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database update failed']);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// For any other requests
http_response_code(405);
echo json_encode(['message' => 'Method not allowed']);
exit;

