<?php
require_once('staff_auth.php');
require_once('appointment_functions.php');

$appointments = get_appointment_list();

// Check for success/error messages
$success_message = $_SESSION['success_message'] ?? null;
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Appointment List</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet"> 
    <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
    <link href="css/globastyle.css" rel="stylesheet">
    <style>
    .badge-status {
        padding: 0.5em 0.75em;
        font-size: 0.9em;
        font-weight: 500;
        border-radius: 0.35rem;
    }
    .status-Booked { 
        background-color: #cfe2ff;
        color: #084298;
    }
    .status-Completed { 
        background-color: #d1e7dd;
        color: #0f5132;
    }
    .status-Cancelled { 
        background-color: #f8d7da;
        color: #842029;
    }
    </style>
</head>
<body> 
<div class="wrapper">
    <?php include "sidebar.php"; ?>
    <div class="main" style="background-color: #f0f0f0;">
        <?php include "navigation_header.php"; ?>
        <main class="content px-3 py-2">
            <div class="container-fluid px-4">
                <h1 class="mt-4">Appointment List</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Appointment List</li>
                </ol>
                <div class="d-flex justify-content-start mb-2">
                    <a href="dashboard.php" class="btn btn-secondary">Back</a>
                </div>
                <!-- Appointment Table -->
                <div class="card">
                    <div class="card-body">
                        <h3>List of the Appointment</h3>
                        <div class="table-responsive">
                            <table id="appointmentTable" class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="2%">No</th>
                                        <th>Customer Name</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Service</th>
                                        <th>Variant</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th width="3%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($appointments)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No appointments found</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php $counter = 1; ?>
                                        <?php foreach ($appointments as $app): ?>
                                        <tr>
                                            <td><?= $counter++ ?></td>
                                            <td><?= htmlspecialchars($app['customer_name']) ?></td>
                                            <td><?= $app['date'] ?></td>
                                            <td><?= $app['time'] ?></td>
                                            <td><?= htmlspecialchars($app['service_type']) ?></td>
                                            <td><?= htmlspecialchars($app['variant_name']) ?></td>
                                            <td>RM<?= number_format($app['price'], 2) ?></td>
                                            <td>
                                                <span class="badge-status status-<?= $app['status'] ?>">
                                                    <?= $app['status'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-warning me-2 edit-btn" data-toggle="tooltip" title="View"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editModal"
                                                        data-id="<?= $app['appointment_id'] ?>"
                                                        data-status="<?= $app['status'] ?>"
                                                        data-date="<?= $app['date'] ?>"
                                                        data-time="<?= $app['time'] ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editAppointmentForm" method="post" action="appointment_functions.php?action=update_status">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="appointment_id" id="modalAppointmentId">

                    <div class="mb-3">
                        <label for="modalDate" class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" id="modalDate" required>
                    </div>

                    <div class="mb-3">
                        <label for="modalTime" class="form-label">Time</label>
                        <input type="time" class="form-control" name="time" id="modalTime" required>
                    </div>

                    <div class="mb-3">
                        <label for="modalStatus" class="form-label">Status</label>
                        <select class="form-select" name="status" id="modalStatus" required>
                            <option value="Booked">Booked</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/scripts.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#appointmentTable').DataTable({
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "responsive": true
    });
    
    // Show success/error messages from PHP
    <?php if ($success_message): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '<?= $success_message ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php elseif ($error_message): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '<?= $error_message ?>'
        });
    <?php endif; ?>

    // Edit button click handler
    $('.edit-btn').click(function() {
        const button = $(this);
        $('#modalAppointmentId').val(button.data('id'));
        $('#modalStatus').val(button.data('status'));
        
        // Convert date from dd-mm-yyyy to yyyy-mm-dd format
        const dateParts = button.data('date').split('-');
        const formattedDate = `${dateParts[2]}-${dateParts[1]}-${dateParts[0]}`;
        $('#modalDate').val(formattedDate);
        
        // Convert 12-hour time to 24-hour format for the time input
        const time12h = button.data('time'); // Format: "hh:mm AM/PM"
        const [time, period] = time12h.split(' ');
        let [hours, minutes] = time.split(':');
        
        if (period === 'PM' && hours !== '12') {
            hours = parseInt(hours, 10) + 12;
        } else if (period === 'AM' && hours === '12') {
            hours = '00';
        }
        
        $('#modalTime').val(`${hours}:${minutes}`);
    });
    // Form submission handler
    $('#editAppointmentForm').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitButton = form.find('button[type="submit"]');
        const originalText = submitButton.html();
        
        // Show loading state
        submitButton.html('<span class="spinner-border spinner-border-sm" role="status"></span> Saving...');
        submitButton.prop('disabled', true);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while processing your request'
                });
            },
            complete: function() {
                submitButton.html(originalText);
                submitButton.prop('disabled', false);
            }
        });
    });
});
</script>
</body>
</html>