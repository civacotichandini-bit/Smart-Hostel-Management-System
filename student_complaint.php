<?php
session_start();
include "includes/db.php";

// Protect student page
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['submit'])) {
    $student_id = $_SESSION['student_id']; // from session, not input
    $complaint = mysqli_real_escape_string($conn, $_POST['complaint']);

    mysqli_query(
        $conn,
        "INSERT INTO complaints (student_id, complaint)
         VALUES ('$student_id', '$complaint')"
    );

    $message = "Complaint submitted successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint</title>
</head>
<body>

<h2>Submit Complaint</h2>

<form method="post">
    <textarea name="complaint" placeholder="Enter your complaint" required></textarea><br><br>
    <button type="submit" name="submit">Submit</button>
</form>

<br>
<a href="student_dashboard.php">← Back to Dashboard</a>

<p><?php echo $message; ?></p>

</body>
</html>

