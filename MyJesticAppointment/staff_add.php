<?php
require_once('staff_auth.php');
require_once('staff_functions.php');

// Clear previous errors
unset($_SESSION['form_errors']);
unset($_SESSION['form_data']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $phone_num = trim($_POST['phone_num']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors['name'] = "Please enter name";
    } elseif (is_numeric($name)) {
        $errors['name'] = "Invalid name";
    }
    
    if (empty($email)) {
        $errors['email'] = "Please enter email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email";
    }
    
    if (empty($password)) {
        $errors['password'] = "Please enter a password";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Invalid password. At least 8 character";
    }
    
    if (empty($phone_num)) {
        $errors['phone_num'] = "Please enter phone number";
    } elseif (strpos($phone_num, '-') !== false) {
        $errors['phone_num'] = "Invalid phone number. Please enter phone number without '-'";
    }
    
    if (empty($errors)) {
    if (addStaff($name, $email, $password, $role, $phone_num)) {
        $_SESSION['success'] = "Staff added successfully";
        header("Location: staffManagement.php");
        exit();
    } else {
        // The error message is now set in the addStaff() function
        header("Location: staff_add.php");
        exit();
    }
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Staff Management</title>
        <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet"> 
        <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="css/globastyle.css" rel="stylesheet">
        <style>
            .is-invalid {
                border-color: #dc3545;
            }
            .invalid-feedback {
                color: #dc3545;
                font-size: 0.875em;
            }
        </style>
    </head>
    <body> 
       <div class="wrapper">
        <? include "sidebar.php"; ?>
        <div class="main" style="background-color: #f0f0f0;">
            <? include "navigation_header.php"; ?>
            <main class="content px-3 py-2">
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Staff Management</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php" style="font-size: 16px;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="staffManagement.php" style="font-size: 16px;">Staff Management List</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add New Staff</li>
                    </ol>
                    <div class="d-flex justify-content-start mb-2">
                        <a href="staffManagement.php" class="btn btn-secondary">Back</a>
                    </div>
                    
                    <div class="card mb-3">
                        <div class="card-body">
                            <h3 class="card-title">Add New Staff</h3>
                            <small style="color: red; font-style: italic;">* is Required</small>
                            <form method="POST" id="staffForm" novalidate>
                                <div class="form-group row my-2">
                                    <label class="col-sm-2 col-form-label">Name<small style="color: red; font-style: italic;">*</small></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="name" 
                                            value="<?= $_SESSION['form_data']['name'] ?? '' ?>" required>
                                        <div class="invalid-feedback" style="display: none;"></div>
                                    </div>
                                </div>

                                <div class="form-group row mb-2">
                                    <label class="col-sm-2 col-form-label">Phone Number<small style="color: red; font-style: italic;">*</small></label>
                                    <div class="col-sm-10">
                                        <input type="tel" class="form-control" name="phone_num" 
                                            value="<?= $_SESSION['form_data']['phone_num'] ?? '' ?>" 
                                            placeholder="eg:0101234567" required>
                                        <div class="invalid-feedback" style="display: none;"></div>
                                    </div>
                                </div>

                                <div class="form-group row mb-2">
                                    <label class="col-sm-2 col-form-label">Email<small style="color: red; font-style: italic;">*</small></label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control" name="email" 
                                            value="<?= $_SESSION['form_data']['email'] ?? '' ?>" 
                                            placeholder="example@gmail.com" required>
                                        <div class="invalid-feedback" style="display: none;"></div>
                                    </div>
                                </div>

                                <div class="form-group row mb-2">
                                    <label class="col-sm-2 col-form-label">Password<small style="color: red; font-style: italic;">*</small></label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" name="password" required>
                                        <div class="invalid-feedback" style="display: none;"></div>
                                    </div>
                                </div>
                                
                                <fieldset class="form-group mt-1">
                                    <div class="row">
                                        <legend class="col-form-label col-sm-2 pt-0">Role</legend>
                                        <div class="col-sm-10">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="role" 
                                                       value="Manager" <?= (isset($_SESSION['form_data']['role']) && $_SESSION['form_data']['role'] == 'Manager') ? 'checked' : '' ?>>
                                                <label class="form-check-label">Manager</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="role" 
                                                       value="Staff" <?= (isset($_SESSION['form_data']['role']) && $_SESSION['form_data']['role'] == 'Staff') ? 'checked' : '' ?>>
                                                <label class="form-check-label">Staff</label>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                
                                <div class="row my-4">
                                    <div class="col-12 d-flex justify-content-center">
                                        <button type="submit" class="btn btn-primary px-4">Add</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/scripts.js"></script>
    
    <script>
    $(document).ready(function() {
        // Show SweetAlert for duplicate staff error
        <?php if (isset($_SESSION['error'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '<?= $_SESSION['error'] ?>',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        // Show validation errors on page load
        <?php if (isset($_SESSION['form_errors'])): ?>
            <?php foreach ($_SESSION['form_errors'] as $field => $error): ?>
                $('[name="<?= $field ?>"]').addClass('is-invalid');
                $('[name="<?= $field ?>"]').next('.invalid-feedback').text('<?= $error ?>').show();
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?= $_SESSION['success'] ?>',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        // Client-side validation
        $('#staffForm').on('submit', function(e) {
            // Clear previous errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('').hide();
            
            let isValid = true;
            
            // Name validation
            const name = $('[name="name"]').val().trim();
            if (!name) {
                showError($('[name="name"]'), 'Please enter name');
                isValid = false;
            } else if (!isNaN(name)) {
                showError($('[name="name"]'), 'Invalid name');
                isValid = false;
            }
            
            // Email validation
            const email = $('[name="email"]').val().trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email) {
                showError($('[name="email"]'), 'Please enter email');
                isValid = false;
            } else if (!emailRegex.test(email)) {
                showError($('[name="email"]'), 'Invalid email');
                isValid = false;
            }
            
            // Password validation
            const password = $('[name="password"]').val();
            if (!password) {
                showError($('[name="password"]'), 'Please enter a password');
                isValid = false;
            } else if (password.length < 8) {
                showError($('[name="password"]'), 'Invalid password. At least 8 character');
                isValid = false;
            }
            
            // Phone validation
            const phone = $('[name="phone_num"]').val().trim();
            if (!phone) {
                showError($('[name="phone_num"]'), 'Please enter phone number');
                isValid = false;
            } else if (phone.includes('-')) {
                showError($('[name="phone_num"]'), 'Invalid phone number. Please enter phone number without "-"');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
        
        function showError(element, message) {
            element.addClass('is-invalid');
            element.next('.invalid-feedback').text(message).show();
        }
    });
    </script>
    </body>
</html>