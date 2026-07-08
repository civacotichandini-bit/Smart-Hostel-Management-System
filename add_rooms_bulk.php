<?php
session_start();
include "includes/db.php";

// Protect page: only logged-in admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['add_rooms'])) {
    $start_room = intval($_POST['start_room']);
    $total_rooms = intval($_POST['total_rooms']);
    $capacity = intval($_POST['capacity']);

    if ($start_room > 0 && $total_rooms > 0 && $capacity > 0) {

        for ($i = 0; $i < $total_rooms; $i++) {
            $room_no = $start_room + $i;

            $query = "INSERT INTO rooms (room_number, capacity, occupied)
                        VALUES ('$room_no', '$capacity', 0)";


            mysqli_query($conn, $query);
        }

        $message = "Bulk rooms added successfully";
    } else {
        $message = "Please enter valid values";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bulk Add Rooms</title>
</head>
<body>

<h2>Bulk Add Rooms</h2>

<form method="post">
    <input type="number" name="start_room" placeholder="Starting Room Number" required><br><br>
    <input type="number" name="total_rooms" placeholder="Number of Rooms" required><br><br>
    <input type="number" name="capacity" placeholder="Capacity per Room" required><br><br>

    <button type="submit" name="add_rooms">Add Rooms</button>
</form>

<p><?php echo $message; ?></p>

<p>
    <a href="dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
