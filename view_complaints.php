<?php
session_start();
include "includes/db.php";

// Protect admin page
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Fetch complaints with student names
$complaints = mysqli_query(
    $conn,
    "SELECT complaints.id,
            complaints.complaint,
            complaints.status,
            complaints.created_at,
            students.name,
            students.roll_number
     FROM complaints
     JOIN students ON complaints.student_id = students.id
     ORDER BY complaints.id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Complaints - Admin</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #1e88e5;
            color: white;
        }
        .resolved {
            color: green;
            font-weight: bold;
        }
        .pending {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Student Complaints</h2>

<table>
    <tr>
        <th>Student Name</th>
        <th>Roll Number</th>
        <th>Complaint</th>
        <th>Status</th>
        <th>Action</th>
        <th>Date</th>
    </tr>

    <?php while ($c = mysqli_fetch_assoc($complaints)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td><?php echo htmlspecialchars($c['roll_number']); ?></td>
            <td><?php echo htmlspecialchars($c['complaint']); ?></td>
            <td>
                <?php if ($c['status'] === 'Resolved') { ?>
                    <span class="resolved">Resolved</span>
                <?php } else { ?>
                    <span class="pending">Pending</span>
                <?php } ?>
            </td>
            <td>
                <?php if ($c['status'] !== 'Resolved') { ?>
                    <a href="resolve_complaint.php?id=<?php echo $c['id']; ?>">
                        Mark Resolved
                    </a>
                <?php } else { ?>
                    —
                <?php } ?>
            </td>
            <td><?php echo $c['created_at']; ?></td>
        </tr>
    <?php } ?>

</table>

<br>
<a href="dashboard.php">← Back to Dashboard</a>

</body>
</html>
