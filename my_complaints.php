<?php
session_start();
include("db.php");

// Check if student is logged in
if(!isset($_SESSION['student_email'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['student_email'];
$student_id = $_SESSION['student_id'];

$message = ""; // confirmation message

// Handle new complaint submission
if(isset($_POST['submit_complaint'])){
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id']; // dropdown selection

    $stmt = $conn->prepare("
        INSERT INTO complaints (student_id, title, description, category_id, status, created_at)
        VALUES (?, ?, ?, ?, 'Pending', NOW())
    ");
    $stmt->bind_param("issi", $student_id, $title, $description, $category_id);

    if($stmt->execute()){
        $message = "Complaint submitted successfully!";
    } else {
        $message = "Error submitting complaint. Please try again.";
    }
}

// Fetch complaints for this student
$stmt = $conn->prepare("
    SELECT c.complaint_id, c.title, c.description, c.status, c.created_at, cat.category_name
    FROM complaints c
    JOIN students s ON c.student_id = s.student_id
    JOIN categories cat ON c.category_id = cat.id
    WHERE s.email = ?
    ORDER BY c.created_at DESC
");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Fetch categories for dropdown
$categories = $conn->query("SELECT id, category_name FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Complaints</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .message-box {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<div class="container">
    <p class="breadcrumb">Home / My Complaints</p>

    <h2>My Complaints</h2>
    <a href="logout.php" class="button">Logout</a>

    <!-- Success/Error Message -->
    <?php if(!empty($message)) { ?>
        <div class="message-box <?php echo ($message == 'Complaint submitted successfully!') ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <!-- Complaint Submission Form -->
    <h3>Submit a New Complaint</h3>
    <form method="post" action="">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" required></textarea><br><br>

        <label>Category:</label><br>
        <select name="category_id" required>
            <?php while($cat = $categories->fetch_assoc()){ ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo $cat['category_name']; ?>
                </option>
            <?php } ?>
        </select><br><br>

        <button type="submit" name="submit_complaint">Submit Complaint</button>
    </form>

    <!-- Complaints Table -->
    <h3>My Submitted Complaints</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Category</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php if($result->num_rows > 0){ ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['complaint_id']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['category_name']; ?></td>
                <td>
                    <?php if($row['status'] == 'Resolved') { ?>
                        <span style="color: green; font-weight: bold;">Resolved</span>
                    <?php } elseif($row['status'] == 'Pending') { ?>
                        <span style="color: orange; font-weight: bold;">Pending</span>
                    <?php } elseif($row['status'] == 'In Progress') { ?>
                        <span style="color: blue; font-weight: bold;">In Progress</span>
                    <?php } else { ?>
                        <span style="color: red; font-weight: bold;"><?php echo $row['status']; ?></span>
                    <?php } ?>
                </td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6" style="text-align:center;">No complaints found.</td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>