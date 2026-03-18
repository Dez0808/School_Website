<?php
header('Content-Type: application/json');

$server = "localhost";
$user = "root";
$pass = "";
$db = "school_website";

$conn = mysqli_connect($server, $user, $pass, $db);
if (!$conn) {
    die(json_encode(['error' => 'Connection Failed']));
}

$id = $_GET['id'];
$query = "SELECT * FROM register WHERE id = $id";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row);
} else {
    echo json_encode(['error' => 'Student not found']);
}

mysqli_close($conn);
?>
