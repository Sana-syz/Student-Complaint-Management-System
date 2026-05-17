<?php
session_start();
include("db.php");

// Turn on exception mode for mysqli so we can catch trigger errors
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_SESSION['student_id'];
    $title = $_POST['title'];        // complaint subject
    $description = $_POST['complaint']; // complaint details
    $category_id = $_POST['category_id'];

    try {
        $stmt = $conn->prepare("INSERT INTO complaints (student_id, title, description, category_id) 
                                VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $student_id, $title, $description, $category_id);
        $stmt->execute();

        // Success → redirect back with success flag
        header("Location: student_complaint.php?success=1");
        exit();

    } catch (mysqli_sql_exception $e) {
        // Friendly error handling
        $errorMessage = $e->getMessage();

        if (strpos($errorMessage, 'Complaint limit reached') !== false) {
            // Trigger fired → show clean message
            echo "<p style='color:red; font-weight:bold;'>
                    You have reached the maximum of 5 complaints this month.
                  </p>";
        } else {
            // Other errors
            echo "<p style='color:red;'>An error occurred: " . htmlspecialchars($errorMessage) . "</p>";
        }
    }

    if (isset($stmt)) {
        $stmt->close();
    }
}
?>