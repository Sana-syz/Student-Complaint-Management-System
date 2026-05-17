<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Submit a Complaint</h2>
    <?php if(isset($_GET['success'])): ?>
        <p style="color:green;">Complaint submitted successfully!</p>
    <?php endif; ?>
    <form method="POST" action="submit.php">
        <input type="text" name="title" placeholder="Complaint Title" required><br><br>
        <textarea name="complaint" placeholder="Complaint Details" required></textarea><br><br>
        <select name="category_id" required>
            <option value="1">Academic</option>
            <option value="2">Facilities</option>
            <option value="3">Other</option>
        </select><br><br>
        <button type="submit">Submit Complaint</button>
    </form>
<a href="logout.php" class="logout-button">Logout</a>
</div>
</body>
</html>