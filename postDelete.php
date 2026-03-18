<?php
include "Demo_DBConnection.php";

if (isset($_POST['post_id'])) {
    $postId = $_POST['post_id'];

    $mediaQuery = "SELECT * FROM media WHERE post_id = ?";
    $stmt = $conn->prepare($mediaQuery);
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $filePath = "./uploads/" . $row['filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $oldImagesQuery = "SELECT * FROM images WHERE post_id = ?";
    $stmt = $conn->prepare($oldImagesQuery);
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $filePath = "./image/" . $row['filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $deleteMediaQuery = "DELETE FROM media WHERE post_id = ?";
    $stmt = $conn->prepare($deleteMediaQuery);
    $stmt->bind_param("i", $postId);
    $stmt->execute();

    $deleteImagesQuery = "DELETE FROM images WHERE post_id = ?";
    $stmt = $conn->prepare($deleteImagesQuery);
    $stmt->bind_param("i", $postId);
    $stmt->execute();

    $deletePostQuery = "DELETE FROM post WHERE id = ?";
    $stmt = $conn->prepare($deletePostQuery);
    $stmt->bind_param("i", $postId);
    $stmt->execute();
}

header("Location: Demo_Index.php");
exit();
