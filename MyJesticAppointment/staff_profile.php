<?php
require_once('staff_auth.php');
require_once('config.php');

$staff_id = $_SESSION['staff_id'];

// Fetch staff details
$query = "SELECT * FROM staff WHERE staff_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();

// Fetch appointments with customer name and services
$appointment_query = "
    SELECT 
        a.appointment_id,
        a.date_time,
        a.status,
        a.description,
        a.total_price,
        c.name AS customer_name,
        GROUP_CONCAT(CONCAT(st.st_name, ' (', sv.sv_name, ')') SEPARATOR ', ') AS services
    FROM appointment a
    JOIN customer c ON a.cust_id = c.cust_id
    JOIN appointment_service aps ON a.appointment_id = aps.appointment_id
    JOIN servicetype st ON aps.type_id = st.type_id
    JOIN servicevariant sv ON aps.variant_id = sv.variant_id
    WHERE a.staff_id = ?
    GROUP BY a.appointment_id
    ORDER BY a.date_time DESC
";
$appt_stmt = $conn->prepare($appointment_query);
$appt_stmt->bind_param("i", $staff_id);
$appt_stmt->execute();
$appointments = $appt_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Staff Profile</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/globastyle.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>

    <style>
        body { 
            background-color: #f0f0f0; 
            font-family: 'Times New Roman', Times, serif; }

        .profile-card { 
            border-radius: 15px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .profile-img { 
            width: 150px; 
            height: 150px; 
            object-fit: cover; 
            border: 5px solid white; }

        .appointment-card {
            border-left: 5px solid #ff4da6;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fdfdfd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 8px;
        }

        .status-Booked { background-color: #cfe2ff; color: #084298; }
        .status-Completed { background-color: #d1e7dd; color: #0f5132; }
        .status-Cancelled { background-color: #f8d7da; color: #842029; }

        .badge-status {
            padding: 5px 10px;
            border-radius: 10px;
            font-weight: 500;
        }

        .btn-primary {
            background-color: #ff4da6;
            border-color: #ff4da6;
        }
        .btn-primary:hover {
            background-color: #cc0077;
            border-color: #cc0077;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <?php include "sidebar.php"; ?>
    <div class="main">
        <?php include "navigation_header.php"; ?>

        <main class="content px-3 py-4" style="background-color: #f0f0f0;">

            <div class="container">
                <h2 class="mb-4">Staff Profile</h2>
                <div class="row g-4">
                    <!-- Profile Info -->
                    <div class="col-lg-4">
                        <div class="card profile-card p-4 text-center">
                            <img src="image/profile.png" class="profile-img rounded-circle mx-auto mb-3" alt="Profile">
                            <h4><?php echo htmlspecialchars($staff['name']); ?></h4>
                            <p class="text-muted"><?php echo htmlspecialchars($staff['role']); ?></p>
                            <hr>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($staff['email']); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($staff['phone_num']); ?></p>
                        </div>
                    </div>

                    <!-- Appointment Info -->
                    <div class="col-lg-8">
                        <div class="card p-4">
                            <h5 class="mb-3">Appointments Assigned</h5>

                            <?php if ($appointments->num_rows > 0): ?>
                                <?php while ($appt = $appointments->fetch_assoc()): ?>
                                    <?php
                                        $dt = new DateTime($appt['date_time']);
                                        $date = $dt->format('d M Y');
                                        $time = $dt->format('h:i A');
                                        $statusClass = 'status-' . $appt['status'];
                                    ?>
                                    <div class="appointment-card <?php echo $statusClass; ?>">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <p class="mb-1"><strong>Customer:</strong> <?php echo htmlspecialchars($appt['customer_name']); ?></p>
                                                <p class="mb-1"><strong>Service(s):</strong> <?php echo htmlspecialchars($appt['services']); ?></p>
                                                <p class="mb-1"><strong>Date:</strong> <?php echo $date; ?></p>
                                                <p class="mb-1"><strong>Time:</strong> <?php echo $time; ?></p>
                                                <p class="mb-1"><strong>Description:</strong> <?php echo !empty($appt['description']) ? htmlspecialchars($appt['description']) : 'No description'; ?></p>
                                                <p class="mb-1"><strong>Total Price:</strong> RM<?php echo number_format($appt['total_price'], 2); ?></p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge-status <?php echo $statusClass; ?>"><?php echo $appt['status']; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-muted">No appointments assigned.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
