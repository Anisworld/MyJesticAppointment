<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>About Us</title>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
  <link href="css/styles.css" rel="stylesheet">
  <link href="css/globastyle.css" rel="stylesheet">

  <!-- FontAwesome -->
  <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>

  <style>
    .about-section {
      background-color: #fff0f5;
      padding: 60px 0;
    }
    .about-image {
      max-width: 100%;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    .section-title {
      font-weight: bold;
      font-size: 2.5rem;
      color: #d63384;
    }
    .highlight-text {
      font-size: 1.2rem;
      font-style: italic;
      color: #6c757d;
    }
    .hero-image {
      width: 100%;
      height: auto;
      max-height: 450px;
      object-fit: cover;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="main" style="background-color: #ffe6f2;">
      <?php include('cust_nav_header.php'); ?>
      <header class="w3-display-container w3-content w3-wide" style="max-width:100%;" id="home">
      <div class="w3-display-container w3-center">
        <img src="image/service.png" alt="MyJestic Medispa Services" class="hero-image">
      </div>
    </header>

      <!-- About Us Section -->
      <section class="about-section">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-lg-0">
              <img src="image/myjestic.jpg" alt="MyJestic Medispa" class="about-image">
            </div>
            <div class="col-lg-6">
              <h2 class="section-title">Tentang Kami</h2>
              <p class="highlight-text">MyJestic Medispa ialah sebuah spa kesihatan dan kecantikan yang diasaskan oleh <strong>Dr. Maisarah binti Zainal Abidin</strong> pada Mac 2022.</p>
              <p>Spa kami menjalankan perkhidmatan spa khusus untuk wanita, dengan rawatan kecantikan dari hujung rambut hingga ke hujung kaki. Ini termasuk rawatan kulit muka, urutan badan, rawatan rambut, rawatan kuku, dan banyak lagi.</p>
              <p>Kami percaya bahawa <strong>setiap wanita berhak untuk cantik</strong>. Dengan matlamat ini, MyJestic Medispa dibina untuk menyakinkan anda bahawa kecantikan sebenar boleh diserlahkan dengan penjagaan yang betul. Mari kami bantu anda tampil yakin dan menawan.</p>
            </div>
          </div>
        </div>
      </section>

      <?php include('cust_footer.php'); ?>
    </div>
  </div>

  <!-- JS Includes -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
