<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "student_portal";

// $host = "localhost";
// $user = "np03cs4s250031";
// $pass = "yUaIFSoI8J";
// $dbname = "np03cs4s250031";


$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
