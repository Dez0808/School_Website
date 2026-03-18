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
            $title = $_POST['title'] ?? '';
            $link = $_POST['link'] ?? '';
            $section = $_POST['section'] ?? '';
            $strand = $_POST['strand'] ?? '';
            $year_uploaded = $_POST['year_uploaded'] ?? '';

            if (empty($title) || empty($link) || empty($strand) || empty($year_uploaded)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }

            $stmt = $conn->prepare("INSERT INTO research_papers (title, link, section, strand, year_uploaded) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $title, $link, $section, $strand, $year_uploaded);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Research paper added successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => $stmt->error]);
            }
            $stmt->close();
            break;

        case 'update':
            $id = $_POST['id'] ?? '';
            $title = $_POST['title'] ?? '';
            $link = $_POST['link'] ?? '';
            $section = $_POST['section'] ?? '';
            $strand = $_POST['strand'] ?? '';
            $year_uploaded = $_POST['year_uploaded'] ?? '';

            if (empty($id) || empty($title) || empty($link) || empty($strand)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }

            $stmt = $conn->prepare("UPDATE research_papers SET title = ?, link = ?, section = ?, strand = ?, year_uploaded = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $title, $link, $section, $strand, $year_uploaded, $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Research paper updated successfully']);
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
                echo json_encode(['success' => false, 'message' => 'Paper ID is required']);
                exit;
            }

            $stmt = $conn->prepare("DELETE FROM research_papers WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Research paper deleted successfully']);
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
