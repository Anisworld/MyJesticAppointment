<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <title>MyJestic Medispa</title>
  <style>
    body {
      margin: 0;
      font-family: 'Times New Roman', Times, serif;
    }

    footer {
      background-color: #3a1a5e;
      color: #fff;
      padding: 40px 20px 10px;
      border-top: 1px solid #ddd;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
    }

    .footer-section {
      flex: 1 1 250px;
    }

    .footer-brand img {
      width: 160px;
      margin-bottom: 15px;
    }

    .footer-contact p,
    .footer-address p {
      margin: 6px 0;
      font-size: 18px;
    }

    .footer-links a {
      display: block;
      color: #fff;
      text-decoration: none;
      margin-bottom: 10px;
      font-size: 18px;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: #7c3aed;
    }

    .footer-title {
      font-weight: bold;
      font-size: 20px;
      margin-bottom: 15px;
    }

    .footer-social {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }

    .footer-social a {
      width: 30px;
      height: 30px;
      background-color: #ddd;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      color: #444;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    .footer-social a:hover {
      background-color: #7c3aed;
      color: white;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      font-size: 13px;
      color: #fff;
      border-top: 1px solid #ddd;
      padding-top: 20px;
    }

    @media (max-width: 768px) {
      .footer-container {
        flex-direction: column;
        align-items: flex-start;
      }

      .footer-section {
        margin-bottom: 30px;
      }
    }
  </style>
</head>
<body>

<footer>
  <div class="footer-container">
    <!-- Branding & Slogan -->
    <div class="footer-section footer-brand">
      <a href="homepage.php">
        <img src="image/myjestic_logo.png" alt="MyJestic Logo" />
      </a>
      <div class="footer-contact">
        <p><strong>Redefine Your Beauty</strong>,</p>
        <p>Spa kami dibina dengan matlamat</p>
        <p>untuk memberi makna baharu kepada kecantikan anda.</p>
      </div>
    </div>

    <!-- Navigation Links -->
    <div class="footer-section">
      <div class="footer-title">Quick Links</div>
      <div class="footer-links">
        <a href="homepage.php">Home</a>
        <a href="cust_services.php">Services</a>
        <a href="cust_about.php">About Us</a>
      </div>
    </div>

    <!-- Contact Info -->
    <div class="footer-section">
      <div class="footer-title">Contact</div>
      <div class="footer-address">
        <p>019-729-6191</p>
        <p>myjesticmedispa@gmail.com</p>
        <p>No 65A, Jalan Universiti 1,</p>
        <p>Taman Universiti,</p>
        <p>86400, Parit Raja, Johor</p>
      </div>
      <div class="footer-social">
        <a href="https://www.facebook.com/MyJesticmedispa/"><i class="fa-brands fa-facebook"></i></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></i></a>
        <a href="https://www.tiktok.com/@myjesticmedispa?is_from_webapp=1&sender_device=pc"><i class="fa-brands fa-tiktok"></i></i></a>
        
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    © 2025 MyJestic Medispa. All rights reserved.
  </div>
</footer>

</body>
</html>
