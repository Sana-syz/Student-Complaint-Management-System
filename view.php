<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("db.php");

// JOIN query to fetch complaints with student names
$result = $conn->query("
    SELECT c.complaint_id, s.name, c.title, c.description, c.status, c.created_at
    FROM complaints c
    JOIN students s ON c.student_id = s.student_id
    ORDER BY c.created_at DESC
");


// Aggregate queries for summary
$total = $conn->query("SELECT COUNT(*) AS total FROM complaints")->fetch_assoc()['total'];
$resolved = $conn->query("SELECT COUNT(*) AS resolved FROM complaints WHERE status='Resolved'")->fetch_assoc()['resolved'];
$pending = $conn->query("SELECT COUNT(*) AS pending FROM complaints WHERE status='Pending'")->fetch_assoc()['pending'];
$inprogress = $conn->query("SELECT COUNT(*) AS inprogress FROM complaints WHERE status='In Progress'")->fetch_assoc()['inprogress'];
$rejected = $conn->query("SELECT COUNT(*) AS rejected FROM complaints WHERE status='Rejected'")->fetch_assoc()['rejected'];
// Latest complaint date using MAX()
$latestComplaint = $conn->query("SELECT MAX(created_at) AS latest_complaint FROM complaints")->fetch_assoc()['latest_complaint'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Complaints</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <p class="breadcrumb">Home / Admin Panel / Complaints</p>

    <h2>All Complaints</h2>
    <a href="logout.php" class="button">Logout</a>

    <!-- Summary Section -->
    <div class="summary">
    <p><strong>Total Complaints:</strong> <?php echo $total; ?></p>
    <p><strong>Resolved:</strong> <?php echo $resolved; ?></p>
    <p><strong>Pending:</strong> <?php echo $pending; ?></p>
    <p><strong>In Progress:</strong> <?php echo $inprogress; ?></p>
    <p><strong>Rejected:</strong> <?php echo $rejected; ?></p>
    <p><strong>Latest Complaint Date:</strong> <?php echo $latestComplaint; ?></p>
</div>
    <!-- Complaints Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Title</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
            <th>Date</th>
            <th>Delete</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['complaint_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['description']; ?></td>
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

            <td>
                <a href="update.php?id=<?php echo $row['complaint_id']; ?>&status=Resolved">Resolve</a> |
                <a href="update.php?id=<?php echo $row['complaint_id']; ?>&status=In Progress">In Progress</a> |
                <a href="update.php?id=<?php echo $row['complaint_id']; ?>&status=Rejected">Reject</a>
            </td>

            <td><?php echo $row['created_at']; ?></td>

            <td>
                <a href="delete.php?id=<?php echo $row['complaint_id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this complaint?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>