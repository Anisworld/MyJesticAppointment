<?php
session_start();
require_once('config.php');
require_once('staff_functions.php');

$response = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $response = ['status' => 'error', 'message' => 'Please enter both email and password'];
    } else {
        $sql = "SELECT staff_id, name, email, password, role, phone_num FROM staff WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            error_log("Prepare failed: " . mysqli_error($conn));
            $response = ['status' => 'error', 'message' => 'Database error'];
        } else {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result->num_rows === 1) {
                $staff = mysqli_fetch_assoc($result);

                if (password_verify($password, $staff['password'])) {
                    $_SESSION['staff_id'] = $staff['staff_id'];
                    $_SESSION['staff_email'] = $staff['email'];
                    $_SESSION['staff_name'] = $staff['name'];
                    $_SESSION['staff_role'] = $staff['role'];
                    $_SESSION['staff_phone'] = $staff['phone_num'];
                    $_SESSION['staff_logged_in'] = true;
                    
                    // Regenerate session ID for security
                    session_regenerate_id(true);

                    $response = ['status' => 'success', 'message' => 'Login successful! Welcome Back!'];
                } else {
                    $response = ['status' => 'error', 'message' => 'Invalid email or password'];
                }
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Account not found. Please contact MyJestic Medispa Staff'
                ];
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyJestic - Staff Login</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2B1347;
            display: flex;
            min-height: 100vh;
            align-items: center;
            font-family: "Times New Roman", Times, serif;
            
        }
        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .form-control:focus {
            border-color: #2B1347;
            box-shadow: 0 0 0 0.25rem rgba(43, 19, 71, 0.25);
        }
        .btn-primary {
            background-color: #2B1347;
            border: none;
        }
        .btn-primary:hover {
            background-color: #3a1a5e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card login-card">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <img src="image/myjestic_logo.png" width="120" alt="MyJestic Logo">
                            <h3 class="mt-3">Staff Login</h3>
                            <p>Login with your registered account</p>
                        </div>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form action="staff_login.php" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (isset($response)): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                icon: '<?php echo $response["status"]; ?>',
                title: '<?php echo $response["status"] === "success" ? "Success" : "Oops!"; ?>',
                text: '<?php echo $response["message"]; ?>',
                confirmButtonColor: '#6f42c1'
            }).then((result) => {
                <?php if ($response["status"] === "success"): ?>
                    window.location.href = "dashboard.php";
                <?php endif; ?>
            });
        });
    </script>
    <?php endif; ?>

</body>
</html>