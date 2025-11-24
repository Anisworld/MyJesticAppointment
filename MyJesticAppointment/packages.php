<?php
session_start();
require_once('staff_auth.php');
require_once('packages_functions.php');
require_once('config.php');

// Handle delete action if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'delete_package') {
    header('Content-Type: application/json');
    
    $packageId = $_POST['package_id'] ?? null;
    if (!$packageId || !is_numeric($packageId)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid package ID']);
        exit();
    }
    
    $result = deletePackage($packageId);
    echo json_encode($result);
    exit(); // Stop execution here for AJAX requests
}

// Only execute the following code for normal page loads (not AJAX requests)
$query = "SELECT package_id, sp_name as package_name, total_price, total_duration  FROM servicepackage";
$result = mysqli_query($conn, $query);

$packages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $packages[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>MyJestic Medispa - Packages</title>
        <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet"> 
        <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
        <link href="css/globastyle.css" rel="stylesheet">
        <!-- SweetAlert CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <style>
            .package-card {
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                transition: transform 0.3s;
                margin-bottom: 20px;
            }
            .package-card:hover {
                transform: translateY(-5px);
            }
            .package-header {
                background-color: #f8f9fa;
                border-bottom: 1px solid #eee;
                padding: 15px;
                border-top-left-radius: 10px;
                border-top-right-radius: 10px;
            }
            .package-body {
                padding: 20px;
            }
            .breadcrumb {
                background-color: transparent;
                padding: 0;
            }
        </style>
    </head>
    <body> 
       <div class="wrapper">
        <? include "sidebar.php"; ?>
        <div class="main" style="background-color: #f0f0f0;">
            <? include "navigation_header.php"; ?>
            <main class="content px-3 py-2">
                <div class="container-fluid">
                    <!-- Page Header -->
                    <h1 class="mt-4">Packages</h1>
                    <!-- Breadcrumb -->
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php" style="font-size: 16px;">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Packages</li>
                    </ol>
                    <!-- add button -->
                    <div class="d-flex justify-content-end mb-3">
                        <a href="package_add.php" id="btnAddPackage" class="btn btn-primary">
                            <i class="fa-solid fa-plus pe-2"></i>Add Package
                        </a>
                    </div>
                    <!-- Packages Section -->
                    <div class="row">
                        <?php if (count($packages) > 0): ?>
                            <?php foreach ($packages as $package): ?>
                                <div class="col-md-4 mb-4">
                                    <div class="card" style="width: 18rem;">
                                        <img class="card-img-top" src="image/spa_packages.jpg" alt="Package Image">
                                        <div class="card-body">
                                            <h3 class="card-title"><?= htmlspecialchars($package['package_name']) ?></h3>
                                            <p class="card-text">
                                                <strong>Total Price:</strong> RM<?= number_format($package['total_price'], 2) ?><br>
                                                <strong>Total Duration:</strong> <?= $package['total_duration'] ?> minutes
                                            </p>
                                            
                                            <!-- Package Components (hidden by default) -->
                                            

                                            <div class="d-flex justify-content-end">
                                                <button class="btn btn-md btn-outline-success me-2 view-btn" data-toggle="tooltip" title="View details" onclick="showPackageDetails(
                                                            '<?= $package['package_id'] ?>',
                                                            '<?= htmlspecialchars($package['package_name']) ?>',
                                                            '<?= $package['total_price'] ?>',
                                                            '<?= $package['total_duration'] ?>'
                                                        )">View Details
                                                    <!-- <i class="fa-solid fa-eye"></i> -->
                                                </button>
                                                
                                                <button class="btn btn-md btn-outline-danger delete-btn" data-toggle="tooltip" title="Delete package"data-package-id="<?= $package['package_id'] ?>" 
                                                        data-package-name="<?= htmlspecialchars($package['package_name']) ?>"> Delete
                                                    <!-- <i class="fas fa-trash"></i> -->
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-info">No packages found. Click "Add Package" to create one.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                </div>
            </main>
        </div>
       </div>
       <!-- Package Details Modal -->
        <div class="modal fade" id="packageDetailsModal" tabindex="-1" aria-labelledby="packageDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="packageDetailsModalLabel">Package Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h2 id="modalPackageName"></h2>
                        <p><strong>Total Price: RM<span id="modalTotalPrice"></span></strong></p>
                        <p><strong>Total Duration: <span id="modalTotalDuration"></span> minutes</strong></p>
                        
                        <h5 class="mt-4">Included Services:</h5>
                        <ul id="modalServicesList" class="list-unstyled ps-3">
                            <!-- Services will be inserted here as bullet points -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
       <script src="js/scripts.js"></script>
       <script>
        document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Delete button functionality
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const packageId = this.getAttribute('data-package-id');
                const packageName = this.getAttribute('data-package-name');
                
                Swal.fire({
                    title: 'Delete Package?',
                    html: `Are you sure you want to delete <strong>${packageName}</strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('packages.php?action=delete_package', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'package_id=' + packageId
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire(
                                    'Deleted!',
                                    `Package ${packageName} has been deleted.`,
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    data.message || 'Failed to delete package.',
                                    'error'
                                );
                            }
                        })
                        .catch(error => {
                            Swal.fire(
                                'Error!',
                                'An error occurred while deleting the package.',
                                'error'
                            );
                        });
                    }
                });
            });
        });
        // View Package Details Function
        window.showPackageDetails = function(packageId, packageName, totalPrice, totalDuration) {
            // Set basic package info
            document.getElementById('modalPackageName').textContent = packageName;
            document.getElementById('modalTotalPrice').textContent = parseFloat(totalPrice).toFixed(2);
            document.getElementById('modalTotalDuration').textContent = totalDuration;
            
            // Show loading state
            const servicesList = document.getElementById('modalServicesList');
            servicesList.innerHTML = '<li>Loading services...</li>';
            
            // Show the modal immediately
            const modal = new bootstrap.Modal(document.getElementById('packageDetailsModal'));
            modal.show();
            
            // Fetch package components
            fetch('packages_functions.php?action=get_components&package_id=' + packageId)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(services => {
                servicesList.innerHTML = '';
                
                if (services.length > 0) {
                    services.forEach(serviceName => {
                        const item = document.createElement('li');
                        item.innerHTML = '• ' + serviceName; // Add bullet point
                        servicesList.appendChild(item);
                    });
                } else {
                    servicesList.innerHTML = '<li class="text-muted">No services found in this package</li>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                servicesList.innerHTML = '<li class="text-danger">Error loading services</li>';
            });
        };
    });
    </script>
    </body>
</html>