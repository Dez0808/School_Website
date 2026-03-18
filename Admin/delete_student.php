<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "school_website";

$conn = mysqli_connect($server, $user, $pass, $db);
if (!$conn) {
    die("Connection Failed");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM register WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Student deleted successfully!'); window.location.href='student.php';</script>";
    } else {
        echo "<script>alert('Error deleting student: " . mysqli_error($conn) . "'); window.location.href='student.php';</script>";
    }
}

mysqli_close($conn);
?>
