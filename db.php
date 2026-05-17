<?php
$host = "127.0.0.1";
$user = "root";
$password = "sana@123";   // put your MySQL password here if you have one
$database = "StudentComplaintDB";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
