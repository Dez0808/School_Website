<?php
$host = "localhost";
$user = "root"; // Change as per your DB username
$pass = ""; // Change as per your DB password
$dbname = "school_website";

$db = new PDO('mysql:host=localhost; dbname=' . $dbname . '; charset-utf8', $user, $pass);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: ");
}
