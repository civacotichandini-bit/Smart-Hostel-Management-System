<?php
session_start();
include "includes/db.php";

$message = "";

if (isset($_POST['register'])) {
    $name   = $_POST['name'];
    $roll   = $_POST['roll'];
    $phone  = $_POST['phone'];
    $parent = $_POST['parent_phone'];
    $room_no = $_POST['room_number'];
    $password = $_POST['password'];

    // Check room
    $room_q = mysqli_query(
        $conn,
        "SELECT * FROM rooms WHERE room_number='$room_no'"
    );

    if (mysqli_num_rows($room_q) == 0) {
        $message = "Invalid room number. Please contact warden.";
    } else {
        $room = mysqli_fetch_assoc($room_q);

        if ($room['occupied'] >= $room['capacity']) {
            $message = "Room is full. Please contact the hostel warden.";
        } else {
            // Insert student
            mysqli_query(
                $conn,
                "INSERT INTO students 
                (name, roll_number, phone, parent_phone, password, room_id)
                VALUES
                ('$name','$roll','$phone','$parent','$password','".$room['id']."')"
            );

            // Update occupancy
            mysqli_query(
                $conn,
                "UPDATE rooms 
                 SET occupied = occupied + 1 
                 WHERE id='".$room['id']."'"
            );

            $message = "Registration successful. You can now login.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration</h2>

<form method="post">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="text" name="roll" placeholder="Roll Number" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <input type="text" name="parent_phone" placeholder="Parent Phone" required><br><br>
    <input type="number" name="room_number" placeholder="Room Number" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button name="register">Register</button>
</form>

<p><?php echo $message; ?></p>

<a href="index.php">Back to Login</a>

</body>
</html>
