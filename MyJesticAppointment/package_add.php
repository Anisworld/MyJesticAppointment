<?php
session_start();
require_once('staff_auth.php');
require_once('packages_functions.php');
require_once('config.php');

// Initialize alert variables
$alert = [
    'show' => false,
    'type' => '',
    'title' => '',
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sp_name = $_POST['sp_name'];
    $duration = $_POST['total_duration'];
    $price = $_POST['total_price'];
    $categories = $_POST['categoryid'] ?? [];
    $types = $_POST['service_types'] ?? [];

    if (insertPackageWithComponents($sp_name, $duration, $price, $categories, $types)) {
        $alert = [
            'show' => true,
            'type' => 'success',
            'title' => 'Success!',
            'message' => "Package <b>$sp_name</b> has been successfully created.<br>Total Price: RM$price"
        ];
    } else {
        $alert = [
            'show' => true,
            'type' => 'error',
            'title' => 'Error!',
            'message' => 'Failed to add package. Please try again.'
        ];
    }
}

// Handle AJAX request for service types
if (isset($_GET['ajax']) && $_GET['ajax'] == 'get_service_types' && isset($_GET['category_id'])) {
    header('Content-Type: text/html');
    echo getServiceTypesByCategory(intval($_GET['category_id']));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Packages</title>
    <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="css/globastyle.css" rel="stylesheet">
    <style>
        .service-row {
            background-color: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .service-types-box {
            background-color: white;
            border-radius: 8px;
            padding: 15px;
        }
        
        .form-check-label {
            margin-left: 5px;
        }
        
        .service-types-box .row {
            margin-left: -5px;
            margin-right: -5px;
        }
        
        .service-types-box .col-md-4 {
            padding-left: 5px;
            padding-right: 5px;
        }
        
        .form-check {
            padding-left: 15px;
            margin-bottom: 8px;
        }
        
        .form-check-input {
            margin-top: 0.3em;
        }
        
        .btn-add-more {
            margin-bottom: 20px;
        }
        
        .btn-submit {
            width: 150px;
        }
        
        .alert-info {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #495057;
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
                <h1 class="mt-4">Packages</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="packages.php">Packages</a></li>
                    <li class="breadcrumb-item active">Add Packages</li>
                </ol>
                <div class="card mb-3">
                    <div class="card-body px-4">
                        <h3 class="card-title">Add Packages</h3>
                        <form method="POST" id="packageForm">
                            <div class="form-group row my-3">
                                <label class="col-sm-2 col-form-label">Name</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="sp_name" required>
                                </div>
                            </div>
                            
                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Total Duration (minute)</label>
                                <div class="col-sm-4">
                                    <input type="number" class="form-control" name="total_duration" required min="1">
                                </div>
                                <label class="col-sm-2 col-form-label">Total Price (RM)</label>
                                <div class="col-sm-4">
                                    <input type="number" class="form-control" name="total_price" required min="0" step="0.01">
                                </div>
                            </div>

                            <div id="serviceRowWrapper">
                                <div class="service-row">
                                    <div class="form-group mb-3">
                                        <label>Service Category</label>
                                        <select class="form-select category-select" name="categoryid[]" onchange="loadServiceTypesDynamic(this)" required>
                                            <option value="" disabled selected>-- Select category --</option>
                                            <?php echo getDropDownCategory(''); ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Service Types</label>
                                        <div class="service-types-box alert alert-info">
                                            Please select a category
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary btn-add-more" onclick="addMoreServiceRow()">
                                    <i class="fas fa-plus"></i> Add More
                                </button>
                                <button type="submit" class="btn btn-primary btn-submit">Add Package</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script>
let rowCounter = 1;

function addMoreServiceRow() {
    const wrapper = document.getElementById('serviceRowWrapper');
    const newRow = document.createElement('div');
    newRow.className = 'service-row mt-3';
    newRow.innerHTML = `
        <div class="form-group mb-3">
            <label>Service Category</label>
            <select class="form-select category-select" name="categoryid[]" onchange="loadServiceTypesDynamic(this)" required>
                <option value="" disabled selected>-- Select category --</option>
                <?php echo getDropDownCategory(''); ?>
            </select>
        </div>
        <div class="form-group">
            <label>Service Types</label>
            <div class="service-types-box alert alert-info">
                Please select a category
            </div>
        </div>
        <div class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.service-row').remove()">
                <i class="fas fa-times"></i> Remove
            </button>
        </div>
    `;
    wrapper.appendChild(newRow);
    rowCounter++;
}

function loadServiceTypesDynamic(selectElement) {
    const categoryId = selectElement.value;
    const serviceBox = selectElement.closest('.service-row').querySelector('.service-types-box');
    const rowIndex = Array.from(document.querySelectorAll('.service-row')).indexOf(selectElement.closest('.service-row'));

    if (!categoryId) {
        serviceBox.innerHTML = '<div class="alert alert-info">Please select a category</div>';
        return;
    }

    serviceBox.innerHTML = '<div class="text-center py-2"><i class="fas fa-spinner fa-spin"></i> Loading services...</div>';

    // Add timestamp to prevent caching
    const timestamp = new Date().getTime();
    
    fetch(`package_add.php?ajax=get_service_types&category_id=${categoryId}&t=${timestamp}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            // Update checkbox names to include row index
            const updatedHtml = html.replace(/name="service_types\[\]"/g, `name="service_types[${rowIndex}][]"`);
            serviceBox.innerHTML = updatedHtml;
        })
        .catch(error => {
            console.error('Error:', error);
            serviceBox.innerHTML = '<div class="alert alert-danger">Failed to load services</div>';
        });
}

<?php if ($alert['show']): ?>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: '<?php echo $alert['type']; ?>',
        title: '<?php echo $alert['title']; ?>',
        html: '<?php echo $alert['message']; ?>',
        showConfirmButton: true,
        confirmButtonColor: '#3085d6',
    }).then((result) => {
        if (result.isConfirmed && '<?php echo $alert['type']; ?>' === 'success') {
            window.location.href = 'packages.php';
        }
    });
});
<?php endif; ?>
</script>
</body>
</html>