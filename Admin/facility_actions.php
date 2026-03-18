<?php
session_start();
require_once 'Demo_DBConnection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    
    if (strpos($contentType, 'application/json') !== false) {
        // Handle JSON requests (delete)
        $data = json_decode(file_get_contents('php://input'), true);
        $action = $data['action'] ?? '';
    } else {
        // Handle form data requests (add, update)
        $action = $_POST['action'] ?? '';
    }

    switch ($action) {
        case 'add':
            $building_name = $_POST['building_name'] ?? '';
            $facility_name = $_POST['facility_name'] ?? '';
            $description = $_POST['description'] ?? '';
            $image_path = $_POST['image_path'] ?? '';
            $features = $_POST['features'] ?? '';

            if (empty($building_name) || empty($facility_name) || empty($description)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }

            $stmt = $conn->prepare("INSERT INTO facilities (building_name, facility_name, description, image_path, features) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $building_name, $facility_name, $description, $image_path, $features);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Facility added successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => $stmt->error]);
            }
            $stmt->close();
            break;

        case 'update':
            $id = $_POST['id'] ?? '';
            $building_name = $_POST['building_name'] ?? '';
            $facility_name = $_POST['facility_name'] ?? '';
            $description = $_POST['description'] ?? '';
            $image_path = $_POST['image_path'] ?? '';
            $features = $_POST['features'] ?? '';

            if (empty($id) || empty($building_name) || empty($facility_name)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }

            $stmt = $conn->prepare("UPDATE facilities SET building_name = ?, facility_name = ?, description = ?, image_path = ?, features = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $building_name, $facility_name, $description, $image_path, $features, $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Facility updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => $stmt->error]);
            }
            $stmt->close();
            break;

        case 'delete':
            if (!isset($data)) {
                $data = json_decode(file_get_contents('php://input'), true);
            }
            $id = $data['id'] ?? '';

            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'Facility ID is required']);
                exit;
            }

            $stmt = $conn->prepare("DELETE FROM facilities WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Facility deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => $stmt->error]);
            }
            $stmt->close();
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
}

$conn->close();
?>
