<?php
$conn = mysqli_connect("localhost", "root", "", "smart_hostel");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
