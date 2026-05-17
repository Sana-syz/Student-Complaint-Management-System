<?php
session_start();
include("db.php");

// Only allow admin
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    $stmt = $conn->prepare("DELETE FROM complaints WHERE complaint_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redirect back to admin complaints page
header("Location: view.php");
exit();

$conn->close();
?>