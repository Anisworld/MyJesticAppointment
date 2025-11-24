<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <title>List of Services</title>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <!-- Consolidated CSS imports -->
  <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
  <link href="css/styles.css" rel="stylesheet">
  <link href="css/globastyle.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #b30059;
      --secondary-color: #fff0f5;
      --hover-color: #99004d;
      --text-color: #333;
    }
    
    .services-section {
      background-color: var(--secondary-color);
      padding: 60px 0;
    }

    .services-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .services-header h2 {
      font-size: 2.5rem;
      font-weight: bold;
      color: var(--primary-color);
      margin-bottom: 1rem;
    }

    .services-header p {
      color: var(--text-color);
      font-size: 1.1rem;
    }

    .card-service {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 10px 15px rgba(0,0,0,0.1);
      height: 100%;
    }

    .card-service:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 20px rgba(0,0,0,0.15);
    }

    .card-service img {
      height: 250px;
      object-fit: cover;
      width: 100%;
    }

    .card-body {
      padding: 1.5rem;
    }

    .card-body h5 {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 1rem;
    }

    .card-text {
      color: var(--text-color);
      margin-bottom: 1.5rem;
      min-height: 60px;
    }

    .service-meta {
      margin-bottom: 1.5rem;
    }

    .service-meta p {
      margin-bottom: 0.5rem;
      color: var(--text-color);
    }

    .service-meta i {
      margin-right: 8px;
      color: var(--primary-color);
    }

    .btn-book {
      background-color: var(--primary-color);
      color: white;
      border: none;
      padding: 10px 0;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-book:hover {
      background-color: var(--hover-color);
      color: white;
      transform: translateY(-2px);
    }

    .hero-image {
      width: 100%;
      height: auto;
      max-height: 450px;
      object-fit: cover;
    }

    @media (max-width: 768px) {
      .services-header h2 {
        font-size: 2rem;
      }
      
      .card-service {
        margin-bottom: 30px;
      }
    }
  </style>
</head>

<body style="font-family: 'Times New Roman', Times, serif;">
<div class="wrapper">
  <div class="main" style="background-color: #ffe6f2;">
    <?php include('cust_nav_header.php'); ?>
    <header class="w3-display-container w3-content w3-wide" style="max-width:100%;" id="home">
      <div class="w3-display-container w3-center">
        <img src="image/service.png" alt="MyJestic Medispa Services" class="hero-image">
      </div>
    </header>

    <!-- Services Section -->
    <section class="services-section">
          <div class="container">
            <div class="services-header">
              <h2>Senarai Perkhidmatan</h2>
              <p class="text-muted">Rawatan yang ditawarkan oleh MyJestic Medispa</p>
            </div>
                <div class="row">
                  <?php
                    require_once 'config.php';

                    $sql = "SELECT 
                              st.type_id,
                              st.st_name,
                              st.description,
                              MIN(sv.price) AS min_price,
                              MAX(sv.price) AS max_price,
                              GROUP_CONCAT(sv.sv_name ORDER BY sv.price ASC SEPARATOR ', ') AS durations
                            FROM servicetype st
                            JOIN servicevariant sv ON st.type_id = sv.type_id
                            GROUP BY st.type_id, st.st_name, st.description";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0):
                      while ($row = $result->fetch_assoc()):
                  ?>
                    <div class="col-md-4 mb-4">
                      <div class="card h-100 shadow-sm">
                        <img src="image/image1.jpg ?>" class="card-img-top" alt="<?php echo $row['st_name']; ?>" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                          <h5 class="card-title"><b><?php echo $row['st_name']; ?></b></h5>
                          <p class="card-text"><?php echo $row['description']; ?></p>
                                    <?php if ($row['min_price'] == $row['max_price']): ?>
                          <p class="text-muted"><i class="fas fa-clock"></i> Duration/Length: <?php echo $row['durations']; ?></p>
                          <p class="text-muted"><i class="fas fa-tags"></i> Harga: RM <?php echo number_format($row['min_price'], 2); ?></p>
                          <?php else: ?>
                          <p class="text-muted"><i class="fas fa-clock"></i> Duration/Length: <?php echo $row['durations']; ?></p>
                          <p class="text-muted"><i class="fas fa-tags"></i> Harga: RM <?php echo number_format($row['min_price'], 2); ?> - RM <?php echo number_format($row['max_price'], 2); ?></p>
                          <?php endif; ?>
                          <a href="appointment_form.php?type_id=<?php echo $row['type_id']; ?>" class="btn btn-book w-100">Book Now</a>
                        </div>
                      </div>
                    </div>
                  <?php
                      endwhile;
                    else:
                      echo "<p class='text-center'>Tiada perkhidmatan ditemui.</p>";
                    endif;
                  ?>
                </div>
              </div>
            </section>

    <?php include('cust_footer.php'); ?>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>