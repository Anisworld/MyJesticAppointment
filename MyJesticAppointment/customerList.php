<?php
session_start();
require_once('staff_auth.php'); 
require_once('config.php'); 

//to fetch customer data
$query = "SELECT cust_id, name, email, phone_num, registration_date FROM customer ORDER BY registration_date DESC";
$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("DELETE FROM customer WHERE cust_id = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error); // DEBUG line
    }

    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Customer deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete customer.";
    }

    header("Location: customerList.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Customer List</title>
        <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet"> 
        <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="css/globastyle.css" rel="stylesheet">
    </head>
    <body> 
       <div class="wrapper">
        <?php include('sidebar.php');
        ?>
        <div class="main" style="background-color: #f0f0f0;">
            <?php include('navigation_header.php');
        ?>
            <main class="content px-3 py-2">
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Customer List</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php" style="font-size: 16px;">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Customer List</li>
                    </ol>  
                   <div class="d-flex justify-content-end mb-3">
                     <button type="button" class="btn btn-sm px-3 btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#createModal">
                      <i class="fa-solid fa-user-plus pe-2"></i> <span class="ms-2 d-none d-sm-block"> Add Customer </span>
                     </button>
                    </div>
                    <div class="d-flex flex-column flex-md-row gap-3 mb-3 justify-content-between">
                        <div class="d-flex gap-3">
                            <select class="form-select form-select-sm border-secondary" aria-label=".form-select-sm example">
                                <option selected>Show 10 rows</option>
                                <option value="25">25 rows</option>
                                <option value="50">50 rows</option>
                                <option value="0">All record</option>
                            </select>
                        </div>

                        <div class="btn-group">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <input type="text" class="form-control" id="customerSearchInput" placeholder="Search Customers...">
                                <button class="btn btn-outline-secondary" type="button" id="customerSearchBtn">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="table-responsive rounded-3">
                                <table class="table table-hover table-nowrap">
                                    <thead class="table-light pe-2">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Phone Number</th>
                                            <th scope="col">Created Date</th>
                                            <th scope="col" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="data-list">
                                        <?php 
                                        $rowNumber = 0;
                                        if ($result->num_rows > 0) {
                                            while($row = $result->fetch_assoc()): 
                                        ?>
                                        <tr>
                                            <td><?= ++$rowNumber; ?></td>
                                            <td><?= htmlspecialchars($row['name']); ?></td>
                                            <td><?= htmlspecialchars($row['email']); ?></td>
                                            <td><?= htmlspecialchars($row['phone_num']); ?></td>
                                            <td><?= htmlspecialchars(date('d-m-Y', strtotime($row['registration_date']))); ?></td>
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <!-- Edit -->
                                                    <button class="btn btn-sm btn-warning me-2 edit-btn" 
                                                            data-id="<?= $row['cust_id'] ?>"
                                                            data-name="<?= htmlspecialchars($row['name']) ?>"
                                                            data-email="<?= htmlspecialchars($row['email']) ?>"
                                                            data-phone="<?= htmlspecialchars($row['phone_num']) ?>">
                                                            <i class="fas fa-edit"></i>
                                                    </button>
                                                    <!-- Delete -->
                                                    <button class="btn btn-sm btn-danger delete-btn"
                                                        data-id="<?= $row['cust_id'] ?>"
                                                        data-name="<?= htmlspecialchars($row['name']) ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        } else {
                                            echo '<tr><td colspan="6" class="text-center">No customers found</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>

                                </div>
                                <div class="px-3 mt-1">
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination pagination-sm justify-content-center">  <!-- Added justify-content-center -->
                                            <li class="page-item disabled">
                                                <span class="page-link">Previous</span>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item" aria-current="page">
                                                <span class="page-link">2</span>
                                            </li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
       </div>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
       <script src="js/scripts.js"></script>
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
</html> 

<!-- Modal -->
<!-- Create Model -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createModalLabel">Create New Customer</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createCustomerForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone_num" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone_num" required>
                    </div>
                    <div class="row mb-3"> 
                        <div class="col-md-6">
                            <label for="birth_date" class="form-label">Birth Date</label>
                            <input type="date" class="form-control" id="birth_date" required>
                        </div>
                        <div class="col-md-6">  <!-- Marital Status column -->
                            <label for="marital_status" class="form-label">Marital Status</label>
                            <select class="form-select" id="marital_status" required>
                                <option value="">Select Status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <!-- <option value="Widowed">Widowed</option> -->
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveCustomerBtn">Save changes</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Customer Information</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editCustomerForm">
          <input type="hidden" id="edit_cust_id">
          <div class="mb-3">
            <label for="edit_name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="edit_name" required>
          </div>
          <div class="mb-3">
            <label for="edit_email" class="form-label">Email</label>
            <input type="email" class="form-control" id="edit_email" required>
          </div>
          <div class="mb-3">
            <label for="edit_phone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="edit_phone" required>
          </div>
          <!-- Add other fields as needed -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveEditBtn">Save Changes</button>
      </div>
    </div>
  </div>
</div>

<!-- Script -->
 <script>
//delete customer function part
document.querySelectorAll('.delete-btn').forEach(button => {
  button.addEventListener('click', function () {
    const custId = this.getAttribute('data-id');
    const custName = this.getAttribute('data-name');

    Swal.fire({
      title: 'Are you sure?',
        text: `Delete customer "${custName}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        fetch(`api/customer.php?delete_id=${custId}`, {
          method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            Swal.fire('Deleted!', data.message, 'success');
            // Option 1: Remove the row from table directly:
            this.closest('tr').remove();

            // Option 2: Or reload page to refresh list:
            // location.reload();
          } else {
            Swal.fire('Error', data.message || 'Failed to delete customer.', 'error');
          }
        })
        .catch(() => {
          Swal.fire('Error', 'Failed to delete customer.', 'error');
        });
      }
    });
  });
});

//edit customer information
// Handle Edit button click
document.querySelectorAll('.edit-btn').forEach(button => {
  button.addEventListener('click', function () {
    const id = this.getAttribute('data-id');
    const name = this.getAttribute('data-name');
    const email = this.getAttribute('data-email');
    const phone = this.getAttribute('data-phone');

    // Populate modal fields
    document.getElementById('edit_cust_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;

    // Show modal
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
  });
});

// Handle Save Changes (Edit)
document.getElementById('saveEditBtn').addEventListener('click', async function () {
  const custId = document.getElementById('edit_cust_id').value;
  const updatedData = {
    cust_id: custId,
    name: document.getElementById('edit_name').value,
    email: document.getElementById('edit_email').value,
    phone_num: document.getElementById('edit_phone').value
  };

  try {
    const response = await fetch('api/customer.php', {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(updatedData)
    });

    const result = await response.json();

    if (!response.ok) {
      throw new Error(result.message || 'Failed to update customer');
    }

    Swal.fire({
      icon: 'success',
      title: 'Updated!',
      text: result.message || 'Customer updated successfully',
      timer: 2000
    }).then(() => {
      location.reload();
    });

  } catch (error) {
    Swal.fire('Error', error.message, 'error');
  }
});

//search function part 
document.addEventListener('DOMContentLoaded', function () {
    const searchBtn = document.getElementById('customerSearchBtn');
    const searchInput = document.getElementById('customerSearchInput');
    const tableRows = document.querySelectorAll('#data-list tr');

    function searchCustomers() {
        const searchTerm = searchInput.value.trim().toLowerCase();

        tableRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            const rowText = Array.from(cells).map(cell => cell.textContent.toLowerCase()).join(' ');
            if (rowText.includes(searchTerm)) {
                row.style.display = ''; // show row
            } else {
                row.style.display = 'none'; // hide row
            }
        });
    }

    searchBtn.addEventListener('click', searchCustomers);
    searchInput.addEventListener('input', searchCustomers); // real-time search
});

// for create customer model
document.getElementById('saveCustomerBtn').addEventListener('click', async function() {
    // Get form values
    const customerData = {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        name: document.getElementById('name').value,
        phone_num: document.getElementById('phone_num').value,
        birth_date: document.getElementById('birth_date').value,
        marital_status: document.getElementById('marital_status').value,
        address: document.getElementById('address').value
    };

    // Validate required fields
    if (!customerData.email || !customerData.password || 
        !customerData.name || !customerData.phone_num || !customerData.birth_date || 
        !customerData.marital_status || !customerData.address) {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Please fill in all required fields!',
            confirmButtonColor: '#3085d6'
        });
        return;
    }

    // Validate email format
    if (!/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(customerData.email)) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Email',
            text: 'Please enter a valid email address',
            confirmButtonColor: '#3085d6'
        });
        return;
    }

    try {

        // Send data to backend
        const response = await fetch('api/customer.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(customerData)
        });


        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Failed to save customer');
        }

        // Close modal
        const createModal = bootstrap.Modal.getInstance(document.getElementById('createModal'));
        createModal.hide();

        // Reset form
        document.getElementById('createCustomerForm').reset();

        // Show success message
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Customer created successfully',
            confirmButtonColor: '#3085d6',
            timer: 2000
        }).then(() => {
            location.reload(); 
    });


    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'Failed to create customer',
            confirmButtonColor: '#3085d6'
        });
    }
});
</script>   