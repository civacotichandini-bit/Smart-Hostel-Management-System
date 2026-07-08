<?php
session_start();
include "includes/db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get room details for this student
$room_q = mysqli_query(
    $conn,
    "SELECT rooms.id, rooms.room_number, rooms.capacity, rooms.occupied
     FROM rooms
     JOIN students ON students.room_id = rooms.id
     WHERE students.id='$student_id'"
);

if (!$room_q || mysqli_num_rows($room_q) == 0) {
    $room = null;
} else {
    $room = mysqli_fetch_assoc($room_q);
}

// Get roommates only if room exists
$mates = null;
if ($room) {
    $mates = mysqli_query(
        $conn,
        "SELECT name, roll_number
         FROM students
         WHERE room_id='".$room['id']."'"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Room</title>
</head>
<body>

<h2>My Room</h2>

<?php if (!$room) { ?>

    <p style="color:red;">
        You are not allocated to any room yet.<br>
        Please contact the hostel admin.
    </p>

<?php } else { ?>

    <p><b>Room Number:</b> <?php echo $room['room_number']; ?></p>
    <p><b>Capacity:</b> <?php echo $room['capacity']; ?></p>
    <p><b>Occupied:</b> <?php echo $room['occupied']; ?></p>

    <h3>Roommates</h3>

    <ul>
    <?php while ($m = mysqli_fetch_assoc($mates)) { ?>
        <li><?php echo $m['name']; ?> (<?php echo $m['roll_number']; ?>)</li>
    <?php } ?>
    </ul>

<?php } ?>

<br>
<a href="student_dashboard.php">← Back to Dashboard</a>

</body>
</html>
