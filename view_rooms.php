<?php
session_start();
include "includes/db.php";

// Protect page
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

// Fetch rooms
$result = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Rooms</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #1e88e5;
            color: white;
        }
    </style>
</head>
<body>

<h2>All Rooms</h2>

<table>
    <tr>
        <th>Room Number</th>
        <th>Capacity</th>
        <th>Occupied</th>
        <th>Available</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['room_number']; ?></td>
            <td><?php echo $row['capacity']; ?></td>
            <td><?php echo $row['occupied']; ?></td>
            <td><?php echo $row['capacity'] - $row['occupied']; ?></td>
        </tr>
    <?php } ?>
</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
