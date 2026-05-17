<?php
session_start();
include("db.php");

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Admin login (hardcoded credentials)
    if($email === "admin@system.com" && $password === "admin123"){
        $_SESSION['admin'] = true;
        header("Location: view.php"); // admin dashboard
        exit();
    }

    // Student login
    $stmt = $conn->prepare("SELECT * FROM students WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        // Verify hashed password
        if(password_verify($password, $row['password'])){
            $_SESSION['student_id'] = $row['student_id'];
            $_SESSION['student_email'] = $row['email']; // store email for filtering
            $_SESSION['student_name'] = $row['name'];   // optional, for display
            header("Location: my_complaints.php");      // student dashboard
            exit();
        }
    }

    $error = "Invalid Credentials!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if(!empty($error)) { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>
    <form method="post" action="">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>