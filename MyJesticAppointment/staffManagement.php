<?php
require_once('staff_auth.php'); // this handles the session check
require_once('staff_functions.php');

// Handle delete action
if (isset($_GET['delete_id'])) {
    if (deleteStaff($_GET['delete_id'])) {
        $_SESSION['success'] = "Staff deleted successfully";
    } else {
        $_SESSION['error'] = "Error deleting staff";
    }
    header("Location: staffManagement.php");
    exit();
}

// Handle edit form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_staff'])) {
    $id = $_POST['staff_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $phone_num = $_POST['phone_num'];
    
    if (updateStaff($id, $name, $email, $role, $phone_num)) {
        $_SESSION['success'] = "Staff updated successfully";
    } else {
        $_SESSION['error'] = "Error updating staff";
    }
    header("Location: staffManagement.php");
    exit();
}


$staff_list = getAllStaff();

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Staff Management</title>
        <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet"> 
        <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="css/globastyle.css" rel="stylesheet">
         
        <style>
            .action-buttons .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.875rem;
            }
            .table-responsive {
                overflow-x: auto;
            }
            /* Mobile view adjustments */
            @media (max-width: 768px) {
                .table thead {
                    display: none;
                }
                .table tr {
                    display: block;
                    margin-bottom: 1rem;
                    border: 1px solid #dee2e6;
                    border-radius: 0.25rem;
                }
                .table td {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    border-bottom: 1px solid #dee2e6;
                }
                .table td::before {
                    content: attr(data-label);
                    font-weight: bold;
                    padding-right: 1rem;
                }
                .action-buttons {
                    justify-content: flex-end !important;
                }
            }
        </style>
    </head>
    <body> 
       <div class="wrapper">
        <? include "sidebar.php"; ?>
        <div class="main" style="background-color: #f0f0f0;">
            <? include "navigation_header.php"; ?>
            <main class="content px-3 py-2">
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Staff Management</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php" style="font-size: 16px;">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Staff Management List</li>
                    </ol>
                    <div class="d-flex justify-content-start mb-2">
                        <a href="dashboard.php" class="btn btn-secondary">Back</a>
                    </div>
                    <div class="d-flex justify-content-end mb-2">
                        <a href="staff_add.php" id="btnAddStaff" class="btn btn-primary">
                            <i class="fa-solid fa-user-plus pe-2"></i>Add Staff
                        </a>
                    </div>
                    <!-- Staff Table -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <h3 class="card-title">Staff List</h3>
                            <div class="table-responsive">
                                <table id="staffTable" class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="25%">Name</th>
                                            <th width="19%">Email</th>
                                            <th width="12%">Role</th>
                                            <th width="18%">Phone Number</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                        <?php if (!empty($staff_list)): ?>
                                        <?php foreach ($staff_list as $index => $staff): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($staff['name']) ?></td>
                                            <td><?= htmlspecialchars($staff['email']) ?></td>
                                            <td><?= htmlspecialchars($staff['role']) ?></td>
                                            <td><?= htmlspecialchars($staff['phone_num']) ?></td>
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <button class="btn btn-sm btn-warning me-2 edit-btn" data-toggle="tooltip" title="edit"
                                                            data-id="<?= $staff['staff_id'] ?>"
                                                            data-name="<?= htmlspecialchars($staff['name']) ?>"
                                                            data-email="<?= htmlspecialchars($staff['email']) ?>"
                                                            data-role="<?= htmlspecialchars($staff['role']) ?>"
                                                            data-phone="<?= htmlspecialchars($staff['phone_num']) ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    
                                                    <button class="btn btn-sm btn-danger delete-btn" data-toggle="tooltip" title="delete"
                                                            data-id="<?= $staff['staff_id'] ?>"
                                                            data-name="<?= htmlspecialchars($staff['name']) ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No staff members found</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <!-- Edit Staff Modal -->
            <div class="modal fade" id="editStaffModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="editStaffForm" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Staff</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="staff_id" id="edit_staff_id">
                                <input type="hidden" name="edit_staff" value="1">
                                
                                <div class="mb-3">
                                    <label for="edit_name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="edit_name" name="name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="edit_phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="edit_phone" name="phone_num" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="edit_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="edit_email" name="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="edit_role" class="form-label">Role</label>
                                    <select class="form-select" id="edit_role" name="role" required>
                                        <option value="Manager">Manager</option>
                                        <option value="Staff">Staff</option>
                                    </select>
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
        </div>
    </div>
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/scripts.js"></script>

    <script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#staffTable').DataTable();
        
        // Show success/error messages from PHP
        <?php if (isset($_SESSION['success'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?= $_SESSION['success'] ?>',
                showConfirmButton: false,
                timer: 2000
            });
            <?php unset($_SESSION['success']); ?>
        <?php elseif (isset($_SESSION['error'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '<?= $_SESSION['error'] ?>'
            });
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        // Edit Button Click - Populate Modal
        $('.edit-btn').click(function() {
            var staffId = $(this).data('id');
            var staffName = $(this).data('name');
            var staffPhone = $(this).data('phone');
            var staffEmail = $(this).data('email');
            var staffRole = $(this).data('role');
            
            $('#edit_staff_id').val(staffId);
            $('#edit_name').val(staffName);
            $('#edit_phone').val(staffPhone);
            $('#edit_email').val(staffEmail);
            $('#edit_role').val(staffRole);
            
            $('#editStaffModal').modal('show');
        });

        // Delete Button Click - Confirmation
        $('.delete-btn').click(function() {
            var staffId = $(this).data('id');
            var staffName = $(this).data('name');
            
            Swal.fire({
                title: 'Delete Staff',
                text: 'Are you sure you want to delete ' + staffName + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'staffManagement.php?delete_id=' + staffId;
                }
            });
        });
    });
    </script>
    </body>
</html>
