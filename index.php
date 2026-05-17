<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Complaint System - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h2>Sign In</h2>
    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account yet? <a href="register.php">Create an account</a></p>
</div>
</body>
</html>