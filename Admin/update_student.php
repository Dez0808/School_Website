<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "school_website";

$conn = mysqli_connect($server, $user, $pass, $db);
if (!$conn) {
    die("Connection Failed");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['student_id'];
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $lrn = mysqli_real_escape_string($conn, $_POST['lrn']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $grade_level = mysqli_real_escape_string($conn, $_POST['grade_level']);
    $strand = mysqli_real_escape_string($conn, $_POST['strand']);
    $enrolled = mysqli_real_escape_string($conn, $_POST['enrolled']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Check if password fields are filled
    if (!empty($new_password) || !empty($confirm_password)) {
        // Validate passwords match
        if ($new_password !== $confirm_password) {
            echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
            exit();
        }
        
        // Validate password length
        if (strlen($new_password) < 6) {
            echo "<script>alert('Password must be at least 6 characters long!'); window.history.back();</script>";
            exit();
        }
        
        // Hash password and prepare update with password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $reveal_pass = mysqli_real_escape_string($conn, $new_password);
        
        $sql = "UPDATE register SET 
                First_Name = '$first_name',
                Middle_Name = '$middle_name',
                Last_Name = '$last_name',
                Email = '$email',
                LRN = '$lrn',
                Age = '$age',
                Gender = '$gender',
                Contact = '$contact',
                DOB = '$dob',
                Grade_Level = '$grade_level',
                Strand = '$strand',
                Enrolled = '$enrolled',
                role = '$role',
                Password = '$hashed_password',
                RevealPass = '$reveal_pass'
                WHERE id = $id";
    } else {
        // Update without changing password
        $sql = "UPDATE register SET 
                First_Name = '$first_name',
                Middle_Name = '$middle_name',
                Last_Name = '$last_name',
                Email = '$email',
                LRN = '$lrn',
                Age = '$age',
                Gender = '$gender',
                Contact = '$contact',
                DOB = '$dob',
                Grade_Level = '$grade_level',
                Strand = '$strand',
                Enrolled = '$enrolled',
                role = '$role'
                WHERE id = $id";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Student updated successfully!'); window.location.href='student.php';</script>";
    } else {
        echo "<script>alert('Error updating student: " . mysqli_error($conn) . "'); window.location.href='student.php';</script>";
    }
}

mysqli_close($conn);
?>
