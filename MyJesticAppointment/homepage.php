<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Homepage</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet"> 
    <link href="css/globastyle.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <style>
        .mySlides {
          display:none;
        }
        
        .service-card {
          position: relative;
          overflow: hidden;
          border-radius: 10px;
          height: 500px;
          background-size: cover;
          background-position: center;
          color: white;
          transition: transform 0.3s ease;
        }

        .service-card:hover {
          transform: scale(1.03);
        }

        .service-overlay {
          position: absolute;
          bottom: 0;
          background: rgba(0, 0, 0, 0.6);
          width: 100%;
          padding: 20px;
          height: 100%;
          display: flex;
          flex-direction: column;
          justify-content: flex-end;
          opacity: 0;
          transition: opacity 0.4s ease-in-out;
        }

        .service-card:hover .service-overlay {
          opacity: 1;
        }

        .service-title {
          font-size: 1.5rem;
          font-weight: bold;
        }

        .service-desc {
          font-size: 0.95rem;
          margin-top: 10px;
        }

        .btn-book {
          margin-top: 50px;
        }

        .btn-appointment {
          background-color: #ff3385;
          color: white;
          border: none;
          transition: all 0.3s ease;
          padding: 0.5rem 2rem;
          font-size: 1.25rem;
        }
        
        .btn-appointment:hover {
          background-color: #e60073;
          color: white;
          transform: translateY(-2px);
          box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .btn-outline-custom {
          color: #ff80bf; 
          background-color: transparent;
          border: 2px solid #ff80bf;
          transition: all 0.3s ease;
          padding: 0.375rem 1.5rem;
        }
        
        .btn-outline-custom:hover {
          color: white;
          background-color:#ff99cc;
          border-color: #ff99cc;
          transform: translateY(-2px);
          box-shadow: 0 4px 8px rgba(179, 0, 89, 0.1);
        }

    </style>
</head>
<body> 
    <div class="wrapper">
        <div class="main" style="background-color: #ffe6f2;">
            <?php include('cust_nav_header.php'); ?>

            <!-- Slideshow Starts Here -->
            <div class="w3-content w3-display-container" style="max-width:100%">
                <div class="mySlides w3-display-container w3-center">
                    <img src="image/homepage1.png" width="1265">
                </div>
                <div class="mySlides w3-display-container w3-center">
                    <img src="image/homepage2.png" width="1265">
                </div>
                <div class="mySlides w3-display-container w3-center">
                    <img src="image/homepage3.png" width="1265">
                </div>
            </div>

            <!-- The About Section -->
            <div class="w3-container w3-content w3-center w3-padding-64" style="max-width:800px" id="about">
                <h2 class="w3-wide">Redefine Your Beauty</h2>
                <p class="w3-opacity"><i>Expertise Areas</i></p>
                <p class="w3-justify">MyJestic Medispa ialah sebuah organisasi yang menjalankan perkhidmatan spa khusus untuk wanita. Perkhidmatan spa yang meliputi rawatan kecantikan dari hujung rambut hingga hujung kaki seperti rawatan kulit muka, rawatan kulit muka yang bermasalah, urutan badan, sauna, rendaman kaki, rawatan rambut serta rawatan kuku.</p>

                <p class="w3-justify">Bersesuaian dengan slogan kami; Redefine Your Beauty, spa kami dibina dengan matlamat untuk memberi makna baharu kepada kecantikan anda. Maka, kami di MyJestic Medispa akan membantu dan memastikan masalah anda dapat diatasi dan sentiasa memuaskan anda.</p>

                <div class="w3-row w3-padding-32">
                    <div class="w3-third">
                        <p><b>Kesihatan</b></p>
                        <img src="image/wellness.png" class="w3-round w3-margin-bottom" alt="Kesihatan" style="width:60%">
                    </div>
                    <div class="w3-third">
                        <p><b>Kecantikan</b></p>
                        <img src="image/wellness.png" class="w3-round w3-margin-bottom" alt="Kecantikan" style="width:60%">
                    </div>
                    <div class="w3-third">
                        <p><b>Urutan</b></p>
                        <img src="image/wellness.png" class="w3-round" alt="Urutan" style="width:60%">
                    </div>
                </div>
            </div>

            <!-- Services Section -->
            <section id="more-services" class="py-5" style="background-color: #fff0f5;">
              <div class="container">
                <h2 class="text-center mb-5 w3-wide">Perkhidmatan Kami</h2>
                <div class="row g-4">
                  
                  <!-- Rawatan Badan -->
                  <div class="col-md-4">
                    <div class="service-card"> <img src="image/urutanbadan.jpg" class="card-img-top" alt="Urutan Badan" style="height:550px;">
                      <div class="service-overlay">
                        <div class="service-title">Urutan Badan</div>
                        <div class="service-desc">
                          - Urutan Tradisional<br>
                          - Aromaterapi<br>
                        </div>
                        <a href="#" class="stretched-link"></a>
                      </div>
                    </div>
                  </div>

                  <!-- Rawatan Rambut -->
                  <div class="col-md-4">
                    <div class="service-card"><img src="image/rawatanrambut.jpg" class="card-img-top" alt="Urutan Badan">
                      <div class="service-overlay">
                        <div class="service-title">Rawatan Rambut</div>
                        <div class="service-desc">
                          - Hair Cut & Wash<br>
                        </div>
                        <a href="#" class="stretched-link"></a>
                      </div>
                    </div>
                  </div>

                  <!-- Rawatan Kuku -->
                  <div class="col-md-4">
                    <div class="service-card"><img src="image/rawatankuku.jpg" class="card-img-top" alt="Urutan Badan">
                      <div class="service-overlay">
                        <div class="service-title">Rawatan Kuku</div>
                        <div class="service-desc">
                          - Basic & Classic Mani/Pedi<br>
                        </div>
                        <a href="#" class="stretched-link"></a>
                      </div>
                    </div>
                  </div>

                </div>

                <!-- Book Appointment Button -->
                <div class="text-center mt-5">
                  <a class="btn btn-appointment btn-lg px-5" href="cust_services.php" target="_blank">
                    Book Appointment Now
                  </a>
                </div>
              </div>
            </section>

            <!-- Service Details Section -->
            <section id="service-details" class="py-5" style="background-color: #fffafc;">
              <div class="container">
                <h2 class="text-center mb-5 w3-wide">Senarai Perkhidmatan</h2>
                <div class="row" id="service-list">
                  <?php
                    require_once 'config.php';

                    $sql = "SELECT * FROM servicetype";
                    $result = $conn->query($sql);

                    $count = 0; // counter to track number of cards displayed
                    if ($result->num_rows > 0):
                      while ($row = $result->fetch_assoc()):
                        $count++;
                        // Add a class to hide extra cards after 3
                        $extraClass = ($count > 3) ? 'd-none more-service' : '';
                  ?>
                    <div class="col-md-4 mb-4 <?php echo $extraClass; ?>">
                      <div class="card h-100 shadow-sm">
                        <img src="image/image1.jpg" class="card-img-top" alt="<?php echo $row['st_name']; ?>" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                          <h5 class="card-title"><b><?php echo $row['st_name']; ?></b></h5>
                          <p class="card-text"><?php echo $row['description']; ?></p>
                          <a href="appointment_form.php?type_id=<?php echo $row['type_id']; ?>" class="btn btn-outline-custom">Book Now</a>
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

                <?php if ($count > 3): ?>
                  <div class="text-center mt-4">
                    <a href="cust_services.php" class="btn btn-appointment btn-lg px-5">
                      View All Services
                    </a>
                  </div>
                <?php endif; ?>
              </div>
            </section>
            </main>
        </div>
    </div>

    <?php include('cust_footer.php'); ?>

    <!-- JS Includes -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>

    <!-- Slideshow Script -->
    <script>
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let i;
            const slides = document.getElementsByClassName("mySlides");
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";  
            }
            slideIndex++;
            if (slideIndex > slides.length) {slideIndex = 1}    
            slides[slideIndex-1].style.display = "block";  
            setTimeout(showSlides, 4000); // Change image every 4 seconds
        }
    </script>
</body>
</html>
