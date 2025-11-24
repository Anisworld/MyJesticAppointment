<?php
session_start();
require_once 'config.php'; 
//only process the form if its a POST request 
if($_SERVER['REQUEST_METHOD']== 'POST'){
    //to get POST data
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    //validate inputs
    if(empty($email) || empty($password)){
        $response = ['status' => 'error', 'message' => 'Please fill in your email and password!'];
    }else{
        //to check if email exist 
        $stmt = $conn->prepare("SELECT * FROM customer WHERE email = ?");
        $stmt ->bind_param("s", $email);    // "s" = string , data type of variable (first parameter)
        $stmt ->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 0){
            $response = ['status' => 'error', 'message' => 'Email not found. Please register first'];
        }else{
            $customer = $result->fetch_assoc();

            //verify password 
            if(!password_verify($password, $customer['password'])){
                $response = ['status' => 'error', 'message' => 'Incorrect password. Please try again.'];
            }else{
                //set session variable 
                $_SESSION['customer_id'] = $customer['cust_id'];
                $_SESSION['customer_email'] = $customer['email'];
                $_SESSION['customer_name'] = $customer['name'];
                $_SESSION['logged_in'] = true;
                session_regenerate_id(true);

                $response = ['status' => 'success', 'message' => 'Login successful! Welcome Back!'];
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>MyJestic Medispa & Hair Salon</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body{
            font-family: "Times New Roman", Times, serif;
            background-image: url(image/background_login.png);
        }
       
        .img_logo{
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        .card{
            background: rgba(255, 255, 255, 0.60);
            margin-top: 2px;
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
    </style>
</head>
<body>
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row">
                        <div class="d-flex justify-content-between pt-5">
                            <div class="col-lg-4">
                                <img class="img_logo" src="image/myjestic_logo.png">
                            </div>
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mb-5">
                                <div class="card-body">
                                    <h1 class="text-center my-2">Login</h1>
                                    <p class="text-center mb-3">Login with your registered account</p>
                                    <form id="loginForm" method="POST" class="needs-validation" novalidate>
                                        <div class="mb-3">
                                            <label for="inputEmail" class="form-label">Email</label>
                                            <div class="input-group has-validation">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                <input class="form-control" id="email" type="email" name="email" placeholder="example@gmail.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" />
                                                <div class="invalid-feedback">Please enter a valid email.</div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="inputPassword" class="form-label">Password</label>
                                            <div class="input-group has-validation">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                <input class="form-control" id="password" type="password" name="password" required />
                                                <div class="invalid-feedback">Please enter a password.</div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-4 mb-0">
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-purple w-100 py-2">Login</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <!-- <div class="d-flex justify-content-center mb-2">
                                    <div class="small"><p>Don't have account? <a href="register.php">Register</a></p></div>
                                </div> -->
                                <div class="text-center my-3">
                                    Don't have an account? <a href="register.php" class="text-purple">Register</a>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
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
                    window.location.href = "homepage.php";
                <?php endif; ?>
            });
        });
    </script>
    <?php endif; ?>

    <!-- Form Script -->
    <script>
    $(document).ready(function() {
        // Handle form submission
        $('#loginForm').on('submit', function(e) {
            // Check form validity
            if (this.checkValidity() === false) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('was-validated');
                return;
            }
        });
    });
    </script>
</body>
</html>