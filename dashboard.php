<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Smart Hostel – Admin Dashboard</h2>
<p>Logged in as: <b><?php echo $_SESSION['admin']; ?></b></p>

<ul>
    <li><a href="add_room.php">Add Single Room</a></li>
    <li><a href="add_rooms_bulk.php">Add Rooms (Bulk)</a></li>
    <li><a href="bulk_booking.php">Allocate Students to Room</a></li>
    <li><a href="view_rooms.php">View All Rooms</a></li>
    <li><a href="view_complaints.php">View Complaints</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
