<?php
session_start();
include "includes/db.php";

$message = "";

if (isset($_POST['login'])) {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($role === "admin") {
        $q = mysqli_query(
            $conn,
            "SELECT * FROM admins WHERE username='$username' AND password='$password'"
        );

        if (mysqli_num_rows($q) === 1) {
            $_SESSION['admin'] = $username;
            header("Location: dashboard.php");
            exit();
        }
    }

    if ($role === "student") {
        $q = mysqli_query(
            $conn,
            "SELECT * FROM students WHERE roll_number='$username' AND password='$password'"
        );

        if (mysqli_num_rows($q) === 1) {
            $s = mysqli_fetch_assoc($q);
            $_SESSION['student_id'] = $s['id'];
            $_SESSION['student_name'] = $s['name'];
            header("Location: student_dashboard.php");
            exit();
        }
    }

    $message = "Invalid login details";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Hostel Login</title>
</head>
<body>

<h2>Smart Hostel Login</h2>

<form method="post">
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="student">Student</option>
    </select><br><br>

    <input name="username" placeholder="Username / Roll No" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button name="login">Login</button>
</form>

<p><?php echo $message; ?></p>

<p>
    <a href="student_register.php">Student Registration</a>
</p>

</body>
</html>
