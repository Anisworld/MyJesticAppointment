<?php
require_once('config.php'); 
require_once('staff_auth.php');
function getDropDownCategory($selected = '') {
    global $conn;
    $options = "";
    $result = $conn->query("SELECT * FROM servicecategory ORDER BY sc_name DESC");
    
    while ($row = $result->fetch_assoc()) {
        $options .= "<option value='".htmlspecialchars($row['category_id'])."'";
        if (!empty($selected) && $row['category_id'] == $selected) {
            $options .= " selected";
        }
        $options .= ">".htmlspecialchars($row['sc_name'])."</option>";
    }
    
    return $options;
}
function getServiceTypesByCategory($categoryId) {
    global $conn;
    
    if (!$categoryId) {
        return '<div class="alert alert-info">Please select a category first</div>';
    }
    
    try {
        // Corrected to use st_name instead of name
        $sql = "SELECT type_id, st_name FROM servicetype 
                WHERE category_id = ? 
                ORDER BY st_name";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $html = '<div class="row">';
            while ($row = $result->fetch_assoc()) {
                $html .= '<div class="col-md-4 mb-3">';
                $html .= '<div class="form-check">';
                $html .= '<input class="form-check-input" type="checkbox" ';
                $html .= 'name="service_types[]" value="'.htmlspecialchars($row['type_id']).'" ';
                $html .= 'id="type_'.htmlspecialchars($row['type_id']).'">';
                $html .= '<label class="form-check-label" for="type_'.htmlspecialchars($row['type_id']).'">';
                $html .= htmlspecialchars($row['st_name']); // Changed from name to st_name
                $html .= '</label>';
                $html .= '</div>';
                $html .= '</div>';
            }
            $html .= '</div>';
            return $html;
        } else {
            return '<div class="alert alert-warning">No service types available for this category</div>';
        }
    } catch (Exception $e) {
        error_log("Service type loading error: " . $e->getMessage());
        return '<div class="alert alert-danger">Error loading service types</div>';
    }
}
function insertPackageWithComponents($sp_name, $duration, $price, $categoryIds, $serviceTypeGroups) {
    global $conn;
    
    $conn->begin_transaction();
    try {
        // Insert package
        $stmt = $conn->prepare("INSERT INTO servicepackage (sp_name, total_duration, total_price) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $sp_name, $duration, $price);
        if (!$stmt->execute()) {
            throw new Exception("Package insert failed: " . $stmt->error);
        }
        
        $package_id = $stmt->insert_id;
        
        // Insert components
        foreach ($categoryIds as $index => $category_id) {
            if (!isset($serviceTypeGroups[$index])) continue;
            
            foreach ($serviceTypeGroups[$index] as $type_id) {
                $variantStmt = $conn->prepare("SELECT variant_id FROM servicevariant WHERE type_id = ?");
                $variantStmt->bind_param("i", $type_id);
                if (!$variantStmt->execute()) {
                    throw new Exception("Variant query failed: " . $variantStmt->error);
                }
                
                $variants = $variantStmt->get_result();
                while ($variant = $variants->fetch_assoc()) {
                    $compStmt = $conn->prepare("INSERT INTO packagecomponent (package_id, variant_id) VALUES (?, ?)");
                    $compStmt->bind_param("ii", $package_id, $variant['variant_id']);
                    if (!$compStmt->execute()) {
                        throw new Exception("Component insert failed: " . $compStmt->error);
                    }
                }
            }
        }
        
        $conn->commit();
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        error_log($e->getMessage());
        return false;
    }
}
function deletePackage($package_id) {
    global $conn;
    
    $conn->begin_transaction();
    try {
        // First delete package components
        $stmt1 = $conn->prepare("DELETE FROM packagecomponent WHERE package_id = ?");
        $stmt1->bind_param("i", $package_id);
        if (!$stmt1->execute()) {
            throw new Exception("Failed to delete package components: " . $stmt1->error);
        }
        
        // Then delete the package
        $stmt2 = $conn->prepare("DELETE FROM servicepackage WHERE package_id = ?");
        $stmt2->bind_param("i", $package_id);
        if (!$stmt2->execute()) {
            throw new Exception("Failed to delete package: " . $stmt2->error);
        }
        
        $conn->commit();
        return ['success' => true];
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Package deletion error: " . $e->getMessage());
        return ['success' => false, 'message' => $e->getMessage()];
    }
}
function getPackageComponents($package_id) {
    global $conn;
    
    $query = "SELECT DISTINCT st.st_name AS service_name
              FROM packagecomponent pc
              JOIN servicevariant sv ON pc.variant_id = sv.variant_id
              JOIN servicetype st ON sv.type_id = st.type_id
              WHERE pc.package_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $services = [];
    while ($row = $result->fetch_assoc()) {
        $services[] = $row['service_name'];
    }
    
    return $services;
}

// Handle component listing request
if (isset($_GET['action']) && $_GET['action'] === 'get_components') {
    header('Content-Type: application/json');
    
    if (!isset($_GET['package_id']) || !is_numeric($_GET['package_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid package ID']);
        exit;
    }
    
    $packageId = (int)$_GET['package_id'];
    $components = getPackageComponents($packageId);
    echo json_encode($components);
    exit;
}

?>