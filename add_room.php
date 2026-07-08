<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "includes/db.php";

// Protect page
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $room_number = $_POST['room_number'];
    $capacity = $_POST['capacity'];

    $query = "INSERT INTO rooms (room_number, capacity) VALUES ('$room_number', '$capacity')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $message = "Room added successfully";
    } else {
        $message = "DB Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Room</title>
</head>
<body>

<h2>Add Room</h2>

<form method="post">
    <input type="text" name="room_number" placeholder="Room Number" required><br><br>
    <input type="number" name="capacity" placeholder="Capacity" required><br><br>
    <button type="submit">Add Room</button>
</form>

<p><?php echo $message; ?></p>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
