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
    <title>Student Dashboard</title>
</head>
<body>

<h2>Student Dashboard</h2>
<p>Welcome, <b><?php echo $_SESSION['student_name']; ?></b></p>

<ul>
    <li><a href="student_view_room.php">My Room</a></li>
    <li><a href="student_complaint.php">Raise Complaint</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
