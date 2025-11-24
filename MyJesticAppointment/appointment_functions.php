<?php
require_once('config.php');

function get_appointment_list() {
    global $conn;
    
    $query = "SELECT 
        a.appointment_id,
        c.name AS customer_name,
        DATE_FORMAT(a.date_time, '%d-%m-%Y') AS date,
        DATE_FORMAT(a.date_time, '%h:%i %p') AS time,
        st.st_name AS service_type,
        sv.sv_name AS variant_name,
        sv.price,
        a.status
    FROM appointment a
    JOIN customer c ON a.cust_id = c.cust_id
    JOIN appointment_service asv ON a.appointment_id = asv.appointment_id
    JOIN servicetype st ON asv.type_id = st.type_id
    JOIN servicevariant sv ON asv.variant_id = sv.variant_id
    ORDER BY a.date_time ASC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        error_log("Database error: " . $conn->error);
        return [];
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Handle update status action
if (isset($_GET['action']) && $_GET['action'] === 'update_status') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once('staff_auth.php');
        header('Content-Type: application/json');
        
        $appointment_id = $_POST['appointment_id'] ?? null;
        $status = $_POST['status'] ?? '';
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        
        $valid_statuses = ['Booked', 'Completed', 'Cancelled'];
        
        // Validate inputs
        if (!$appointment_id || !in_array($status, $valid_statuses)) {
            echo json_encode(['success' => false, 'message' => 'Invalid status value']);
            exit;
        }
        
        if (!$date || !$time) {
            echo json_encode(['success' => false, 'message' => 'Date and time are required']);
            exit;
        }
        
        try {
            // Combine date and time
            $datetime = date('Y-m-d H:i:s', strtotime("$date $time"));
            
            $stmt = $conn->prepare("UPDATE appointment SET status = ?, date_time = ? WHERE appointment_id = ?");
            if (!$stmt) {
                throw new Exception("Database prepare error: " . $conn->error);
            }
            
            $stmt->bind_param("ssi", $status, $datetime, $appointment_id);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Appointment updated successfully";
                echo json_encode(['success' => true, 'message' => 'Appointment updated successfully']);
            } else {
                throw new Exception("Database execute error: " . $stmt->error);
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to update appointment']);
        }
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        exit;
    }
}