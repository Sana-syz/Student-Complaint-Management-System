<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hash

    $stmt = $conn->prepare("INSERT INTO students (name, email, department, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $department, $password);

    if ($stmt->execute()) {
        header("Location: index.php?registered=1"); // back to login page
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h2>Create Account</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="text" name="department" placeholder="Department"><br><br>
        <input type="password" name="password" placeholder="Choose a Password" required><br><br>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="index.php">Login here</a></p>
</div>
</body>
</html>