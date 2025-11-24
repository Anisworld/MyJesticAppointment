<?php
session_start();
require_once 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$cust_id = $_SESSION['customer_id'];
$type_id = isset($_GET['type_id']) ? (int)$_GET['type_id'] : 0;

if ($type_id <= 0) {
    die("Invalid or missing service type.");
}

$success = false;
$errors = [];

// Get service name
$type_stmt = $conn->prepare("SELECT st_name FROM servicetype WHERE type_id = ?");
$type_stmt->bind_param("i", $type_id);
$type_stmt->execute();
$type_info = $type_stmt->get_result()->fetch_assoc();
$service_name = $type_info['st_name'] ?? '';

// Get service variants
$variant_stmt = $conn->prepare("SELECT * FROM servicevariant WHERE type_id = ?");
$variant_stmt->bind_param("i", $type_id);
$variant_stmt->execute();
$variants = $variant_stmt->get_result();
$variant_count = $variants->num_rows;

$single_variant = null;
if ($variant_count === 1) {
    $single_variant = $variants->fetch_assoc();
    $variant_id = $single_variant['variant_id'];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $variant_id = $_POST['variant_id'] ?? null;
    $description = $_POST['description'] ?? '';
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';

    if (!$variant_id || !$date || !$time) {
        $errors[] = "Please fill in all required fields.";
    } else {
        $datetime = date("Y-m-d H:i:s", strtotime("$date $time"));

        // Check if variant belongs to the service type
        $check = $conn->prepare("SELECT price FROM servicevariant WHERE variant_id = ? AND type_id = ?");
        $check->bind_param("ii", $variant_id, $type_id);
        $check->execute();
        $variant_data = $check->get_result()->fetch_assoc();

        if (!$variant_data) {
            $errors[] = "Invalid service variant selected.";
        } else {
            $price = $variant_data['price'];
            $staff_id = 3; // Static or dynamic assignment

            // Insert into appointment
            $stmt1 = $conn->prepare("INSERT INTO appointment (cust_id, staff_id, date_time, status, total_price, description) VALUES (?, ?, ?, 'Booked', ?, ?)");
            $stmt1->bind_param("iisds", $cust_id, $staff_id, $datetime, $price, $description);
            $stmt1->execute();
            $appointment_id = $stmt1->insert_id;

            // Insert into appointment_service
            $stmt2 = $conn->prepare("INSERT INTO appointment_service (appointment_id, type_id, variant_id) VALUES (?, ?, ?)");
            $stmt2->bind_param("iii", $appointment_id, $type_id, $variant_id);
            $stmt2->execute();

            $success = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <title>Booking Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>

  <!-- CSS links -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
  <link href="css/styles.css" rel="stylesheet">
  <link href="css/globastyle.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>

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

    .hero-image {
      width: 100%;
      height: auto;
      max-height: 450px;
      object-fit: cover;
    }

    .btn-appointment {
      background-color: var(--primary-color);
      color: white;
      border: none;
      padding: 10px 0;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-appointment:hover {
      background-color: var(--hover-color);
      color: white;
      transform: translateY(-2px);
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

    <!-- ✅ Booking Section -->
    <div class="booking-section">
      <h2 class="text-center mb-4">Book Appointment : <?= htmlspecialchars($service_name) ?></h2>

      <?php if ($success): ?>
        <div class="alert alert-success">Your appointment was successfully booked!</div>
      <?php elseif (!empty($errors)): ?>
        <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
      <?php endif; ?>

      <form method="POST" class="bg-white p-4 rounded shadow-sm">
        <?php if ($variant_count > 1): ?>
          <div class="mb-3">
            <label class="form-label">Service Variant</label>
            <select name="variant_id" class="form-select" required>
              <option value="">-- Select Variant --</option>
              <?php $variants->data_seek(0); while ($variant = $variants->fetch_assoc()): ?>
                <option value="<?= $variant['variant_id'] ?>">
                  <?= $variant['sv_name'] ?> – RM<?= number_format($variant['price'], 2) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        <?php elseif ($variant_count === 1): ?>
          <input type="hidden" name="variant_id" value="<?= $single_variant['variant_id'] ?>">
          <div class="alert alert-info">
            <strong>Service:</strong> <?= $single_variant['sv_name'] ?> – RM<?= number_format($single_variant['price'], 2) ?>
          </div>
        <?php else: ?>
          <div class="alert alert-danger">No variants available for this service.</div>
        <?php endif; ?>

        <div class="mb-3">
          <label class="form-label">Appointment Date</label>
          <input type="date" name="appointment_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Appointment Time</label>
          <input type="time" name="appointment_time" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Notes (optional)</label>
          <textarea name="description" class="form-control" placeholder="Optional..."></textarea>
        </div>

        <button type="submit" class="btn btn-appointment w-100">Confirm Booking</button>
      </form>
    </div>

    <?php include('cust_footer.php'); ?>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
