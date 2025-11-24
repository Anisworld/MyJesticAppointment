<?php
session_start();
require_once('config.php');

$customerId = isset($_SESSION['customer_id']) ? intval($_SESSION['customer_id']) : 0;

// Fetch customer profile
$customerQuery = "SELECT * FROM customer WHERE cust_id = ?";
$stmt = $conn->prepare($customerQuery);
$stmt->bind_param("i", $customerId);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

// Fetch appointments with service type, variant, time, and notes (description)
$appointmentQuery = "
    SELECT 
        a.appointment_id, a.date_time, a.status,
        TIME(a.date_time) AS time,
        a.description AS notes,
        st.st_name AS service_type,
        sv.sv_name AS variant_name
    FROM appointment a
    LEFT JOIN appointment_service aps ON a.appointment_id = aps.appointment_id
    LEFT JOIN servicetype st ON aps.type_id = st.type_id
    LEFT JOIN servicevariant sv ON aps.variant_id = sv.variant_id
    WHERE a.cust_id = ?
    ORDER BY a.date_time DESC, a.appointment_id DESC
";
$appointmentStmt = $conn->prepare($appointmentQuery);
$appointmentStmt->bind_param("i", $customerId);
$appointmentStmt->execute();
$appointments = $appointmentStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>My Profile</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <!-- Bootstrap CSS - Load only once -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="css/styles.css" rel="stylesheet"> 
    <link href="css/globastyle.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    
    <style>
        :root {
            --primary-color: #ff4da6;
            --secondary-color: #b30059;
            --light-bg: #fff0f5;
        }
        
        body {
            background-color: var(--light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .profile-card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: none;
            position: sticky;
            top: 20px;
            height: fit-content;
        }
        
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .service-badge {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 20px;
            padding: 5px 10px;
            margin-right: 5px;
            margin-bottom: 5px;
            display: inline-block;
            font-size: 0.85rem;
        }
        
        .status-badge {
            font-size: 0.85rem;
            padding: 5px 10px;
            border-radius: 10px;
            font-weight: 500;
        }
        
        .badge-completed {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        
        .badge-confirmed {
            background-color: #cfe2ff;
            color: #084298;
        }
        
        .badge-pending {
            background-color: #fff3cd;
            color: #664d03;
        }
        
        .badge-cancelled {
            background-color: #f8d7da;
            color: #842029;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #b30059;
            border-color: #8a6a58;
        }
        
        .nav-pills .nav-link.active {
            background-color: var(--primary-color);
        }
        
        .appointment-card {
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary-color);
        }
        
        .appointment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        /* Fixed layout styles */
        .profile-container {
            display: flex;
            gap: 20px;
        }
        
        .profile-sidebar {
            flex: 0 0 350px;
        }
        
        .profile-content {
            flex: 1;
            min-width: 0; /* Prevent flex item from overflowing */
        }
        
        @media (max-width: 992px) {
            .profile-container {
                flex-direction: column;
            }
            
            .profile-sidebar {
                flex: 1;
            }
            
            .profile-card {
                position: relative;
                top: 0;
            }
        }
    </style>
</head>
<body>
    <?php include('cust_nav_header.php'); ?>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="profile-container">
            <!-- Profile Sidebar - Fixed Card -->
            <div class="profile-sidebar">
                <div class="card profile-card">
                    <div class="card-body text-center">
                        <img src="image/profile.png" alt="Profile Image" class="profile-img rounded-circle mb-3">
                        <h3 class="mb-1"><?php echo htmlspecialchars($_SESSION['customer_name']); ?></h3>
                        <p class="text-muted mb-3">Member since <?php echo date('Y', strtotime($customer['registration_date'])); ?></p>
                        
                        <div class="d-flex justify-content-center mb-3">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="bi bi-pencil-square"></i> Edit Profile
                            </button>
                        </div>
                        
                        <hr>
                        
                        <div class="text-start">
                            <h5 class="mb-3">Contact Information</h5>
                            <p><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($customer['email']); ?></p>
                            <p><i class="bi bi-telephone me-2"></i><?php echo htmlspecialchars($customer['phone_num']); ?></p>
                            <p><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($customer['address'] ?? 'Not specified'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profile Content - Scrollable Area -->
            <div class="profile-content">
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="card-title">My Appointments</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Service Type</th>
                                        <th>Service Variant</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $hasAppointments = false;
                                    while ($row = $appointments->fetch_assoc()): 
                                        $hasAppointments = true;
                                    ?>
                                        <tr>
                                            <td><?php echo date('F d, Y', strtotime($row['date_time'])); ?></td>
                                            <td><?php echo htmlspecialchars($row['service_type'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($row['variant_name'] ?? 'N/A'); ?></td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                switch ($row['status']) {
                                                    case 'Booked':
                                                        $statusClass = 'badge-confirmed';
                                                        break;
                                                    case 'Completed':
                                                        $statusClass = 'badge-completed';
                                                        break;
                                                    case 'Cancelled':
                                                        $statusClass = 'badge-cancelled';
                                                        break;
                                                    default:
                                                        $statusClass = 'badge-pending';
                                                }
                                                ?>
                                                <span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                                            </td>
                                            <td>
                                                <button 
                                                    class="btn btn-sm btn-outline-primary view-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#appointmentDetailModal"
                                                    data-id="<?php echo $row['appointment_id']; ?>"
                                                    data-date="<?php echo date('F d, Y', strtotime($row['date_time'])); ?>"
                                                    data-time="<?php echo date('h:i A', strtotime($row['time'])); ?>" 
                                                    data-services="<?php echo htmlspecialchars(($row['service_type'] ?? 'N/A') . ' - ' . ($row['variant_name'] ?? 'N/A')); ?>"
                                                    data-status="<?php echo htmlspecialchars($row['status']); ?>"
                                                    data-notes="<?php echo htmlspecialchars($row['notes'] ?? 'No notes'); ?>"
                                                >View</button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    
                                    <?php if (!$hasAppointments): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No appointments found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="update_cust_profile.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="cust_id" value="<?php echo $customer['cust_id']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone_num" value="<?php echo htmlspecialchars($customer['phone_num']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" name="birth_date" value="<?php echo htmlspecialchars($customer['birth_date']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3"><?php echo htmlspecialchars($customer['address'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Appointment Detail Modal -->
    <div class="modal fade" id="appointmentDetailModal" tabindex="-1" aria-labelledby="appointmentDetailLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #ffb6c1;">
                    <h5 class="modal-title" id="appointmentDetailLabel">Appointment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Date:</strong> <span id="modal-date"></span></p>
                    <p><strong>Time:</strong> <span id="modal-time"></span></p>
                    <p><strong>Service(s):</strong> <span id="modal-services"></span></p>
                    <p><strong>Status:</strong> <span id="modal-status"></span></p>
                    <p><strong>Notes:</strong> <span id="modal-notes"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('appointmentDetailModal');
        const modalDate = document.getElementById('modal-date');
        const modalTime = document.getElementById('modal-time');
        const modalServices = document.getElementById('modal-services');
        const modalStatus = document.getElementById('modal-status');
        const modalNotes = document.getElementById('modal-notes');

        // Add event listeners to all view buttons
        document.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function () {
                // Get data from button attributes
                const date = this.getAttribute('data-date') || 'N/A';
                const time = this.getAttribute('data-time') || 'N/A';
                const services = this.getAttribute('data-services') || 'N/A';
                const status = this.getAttribute('data-status') || 'N/A';
                const notes = this.getAttribute('data-notes') || 'No notes';

                // Populate modal with data
                modalDate.textContent = date;
                modalTime.textContent = time;
                modalServices.textContent = services;
                modalStatus.textContent = status;
                modalNotes.textContent = notes;
            });
        });
    });
    </script>
</body>
</html>