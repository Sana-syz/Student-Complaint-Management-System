<?php
session_start();

// ✅ Admin-only access check
if (!isset($_SESSION['admin'])) {
    header("Location: index.php"); // redirect to login if not admin
    exit();
}


include("db.php");

$id = $_GET['id'];
$status = $_GET['status'];

$stmt = $conn->prepare("UPDATE complaints SET status=? WHERE complaint_id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

header("Location: view.php");
exit();
?>