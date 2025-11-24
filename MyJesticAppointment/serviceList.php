<?php
require_once('staff_auth.php'); // this handles the session check
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Services</title>
        <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet"> 
        <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="css/globastyle.css" rel="stylesheet">
    </head>
    <body> 
       <div class="wrapper">
        <? include "sidebar.php"; ?>
        <div class="main" style="background-color: #ced4da;">
            <? include "navigation_header.php"; ?>
            <main class="content px-3 py-2">
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Services</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php" style="font-size: 16px;">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Services</li>
                    </ol>
                  
                </div>
            </main>
        </div>
       </div>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
       <script src="js/scripts.js"></script>
    </body>
</html>
