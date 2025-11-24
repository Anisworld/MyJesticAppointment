<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once('config.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_num = $_POST['phone_num'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Initialize response array
    $response = [
        'status' => '',
        'message' => '',
        'errors' => []
    ];

    // Validate inputs
    if (empty($name)) {
        $response['errors']['name'] = "Name is required";
    }
    if (empty($email)) {
        $response['errors']['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['errors']['email'] = "Invalid email format";
    }
    if (empty($phone_num)) {
        $response['errors']['phone'] = "Phone number is required";
    }
    if (empty($password)) {
        $response['errors']['password'] = "Password is required";
    } elseif (strlen($password) < 8) {
        $response['errors']['password'] = "Password must be at least 8 characters";
    }
    if ($password !== $cpassword) {
        $response['errors']['cpassword'] = "Passwords do not match";
    }

    // Only proceed if no validation errors
    if (empty($response['errors'])) {
        // Check if email already exists
        $checkSql = "SELECT cust_id FROM customer WHERE email = ?";
        $checkStmt = $conn->prepare($checkSql);
        
        if ($checkStmt) {
            $checkStmt->bind_param("s", $email);
            $checkStmt->execute();
            $checkStmt->store_result();

            if ($checkStmt->num_rows > 0) {
                $response['status'] = 'error';
                $response['message'] = "Account with this email already exists";
            } else {
                // Insert new customer
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insertSql = "INSERT INTO customer (name, email, phone_num, password) VALUES (?, ?, ?, ?)";
                $insertStmt = $conn->prepare($insertSql);
                
                if ($insertStmt) {
                    $insertStmt->bind_param("ssss", $name, $email, $phone_num, $hashed_password);
                    
                    if ($insertStmt->execute()) {
                        $response['status'] = 'success';
                        $response['message'] = "Registration successful!";
                    } else {
                        $response['status'] = 'error';
                        $response['message'] = "Database error: " . $insertStmt->error;
                    }
                    $insertStmt->close();
                } else {
                    $response['status'] = 'error';
                    $response['message'] = "Database preparation error";
                }
            }
            $checkStmt->close();
        } else {
            $response['status'] = 'error';
            $response['message'] = "Database connection error";
        }
    } else {
        $response['status'] = 'validation_error';
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>MyJestic Medispa & Hair Salon - Customer Registration</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            /* background-color:#F7CCBB; */
            background-image: url(image/background_register.png);
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            color: #333;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(138, 43, 226, 0.1);
        }
        
        .btn-purple {
            background-color:  #2B1347;
            color: white;
            border: none;
        }
        
        .btn-purple:hover {
            background-color: #3a1a5e;
            color: white;
        }
        .form-control:focus {
            border-color: #8A2BE2;
            box-shadow: 0 0 0 0.2rem rgba(138, 43, 226, 0.25);
        }
        
        .error-message {
            color: red;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }
        /* #left-panel {
        background-image: url('image/background_register.png');
        background-size: cover;
        background-position: center;
        position: relative;
    } */

    .overlay-text {
        position: absolute;
        top: 45%;
        left: 10%;
        transform: translateY(-50%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        max-width: 80%;
        text-shadow: 1px 1px 2px black;
    }

    @media (max-width: 767px) {
        #left-panel {
            display: none;
        }
    }
    </style>
 
</head>  
<body>
    <div class="container-fluid g-0">
    <div class="row min-vh-100 g-0">
        <!-- Left Panel with background image and overlay text -->
        <div class="col-md-6 d-none d-md-block position-relative" id="left-panel">
            <div class="overlay-text">
                <h1 style="font-size: 50px;">Welcome to MyJestic Medispa</h1>
                <p>Relax, Rejuvenate, and Redefine Your Beauty</p>
            </div>
        </div>
         <!-- Right Panel with form -->
        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="card shadow w-75 my-5">
                <div class="card-body">
                    <div class="text-center logo-container mb-1">
                        <img src="image/myjestic_logo.png" width="120" alt="MyJestic Logo">
                    </div>
                    <h2 class="text-center mb-2">Create Your Account</h2>
                    <p class="text-center text-muted mb-2">Please enter your personal details to get started.</p>
                    <form id="registerForm" method="POST" novalidate>
                        <!-- Name Field -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="error-message" id="nameError"></div>
                        </div>
                        
                        <!-- Email Field -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" name="email" placeholder="example@gmail.com" required>
                            </div>
                            <div class="error-message" id="emailError"></div>
                        </div>
                        
                        <!-- Phone Field -->
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="tel" class="form-control" name="phone_num" placeholder="eg:0101234567" required>
                            </div>
                            <div class="error-message" id="phoneError"></div>
                        </div>
                        
                        <!-- Password Field -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="error-message" id="passwordError"></div>
                        </div>
                        
                        <!-- Confirm Password Field -->
                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" name="cpassword" required>
                            </div>
                            <div class="error-message" id="cpasswordError"></div>
                        </div>
                        
                        <button type="submit" class="btn btn-purple w-100 py-2"> Register Now</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        Already have an account? <a href="login.php" class="text-purple">Login here</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Form Validation Script -->
    <script>
    $(document).ready(function() {
        $('#registerForm').on('submit', function(e) {
            e.preventDefault();
            
            // Reset error messages
            $('.error-message').text('');
            
            // Client-side validation
            let isValid = true;
            const formData = $(this).serializeArray();
            
            // Check required fields
            formData.forEach(function(field) {
                if (!field.value.trim()) {
                    $(`#${field.name}Error`).text('This field is required');
                    isValid = false;
                }
            });
            
            // Validate email format
            const email = $('[name="email"]').val();
            if (email && !/^\S+@\S+\.\S+$/.test(email)) {
                $('#emailError').text('Please enter a valid email address');
                isValid = false;
            }
            
            // Validate password length
            const password = $('[name="password"]').val();
            if (password && password.length < 8) {
                $('#passwordError').text('Password must be at least 8 characters');
                isValid = false;
            }
            
            // Validate password match
            const cpassword = $('[name="cpassword"]').val();
            if (password !== cpassword) {
                $('#cpasswordError').text('Passwords do not match');
                isValid = false;
            }
            
            if (isValid) {
                // Show loading indicator
                Swal.fire({
                    title: 'Processing...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Submit form via AJAX
                $.ajax({
                    url: 'register.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                confirmButtonColor: '#8A2BE2'
                            }).then(() => {
                                window.location.href = 'login.php';
                            });
                        } else if (response.status === 'validation_error') {
                            // Show field-specific errors
                            for (const field in response.errors) {
                                $(`#${field}Error`).text(response.errors[field]);
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message,
                                confirmButtonColor: '#8A2BE2'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred while processing your request',
                            confirmButtonColor: '#8A2BE2'
                        });
                    }
                });
            }
        });
        
        // Clear error when typing
        $('input').on('input', function() {
            const fieldName = $(this).attr('name');
            $(`#${fieldName}Error`).text('');
        });
    });
    </script>
</body>
</html>