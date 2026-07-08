<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['allocate'])) {
    $roll = $_POST['roll'];
    $room_no = $_POST['room_number'];

    // Get student
    $stu_q = mysqli_query($conn, "SELECT * FROM students WHERE roll_number='$roll'");
    if (mysqli_num_rows($stu_q) == 0) {
        $message = "Student not found";
    } else {
        $student = mysqli_fetch_assoc($stu_q);

        // Get room
        $room_q = mysqli_query($conn, "SELECT * FROM rooms WHERE room_number='$room_no'");
        if (mysqli_num_rows($room_q) == 0) {
            $message = "Invalid room number";
        } else {
            $room = mysqli_fetch_assoc($room_q);

            if ($room['occupied'] >= $room['capacity']) {
                $message = "Room is already full";
            } else {
                // Assign room to student
                mysqli_query(
                    $conn,
                    "UPDATE students 
                     SET room_id='".$room['id']."' 
                     WHERE id='".$student['id']."'"
                );

                // Update occupancy
                mysqli_query(
                    $conn,
                    "UPDATE rooms 
                     SET occupied = occupied + 1 
                     WHERE id='".$room['id']."'"
                );

                $message = "Student allocated successfully";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Allocate Student to Room</title>
</head>
<body>

<h2>Allocate Student to Room</h2>

<form method="post">
    <input type="text" name="roll" placeholder="Student Roll Number" required><br><br>
    <input type="number" name="room_number" placeholder="Room Number" required><br><br>

    <button name="allocate">Allocate</button>
</form>

<p><?php echo $message; ?></p>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
