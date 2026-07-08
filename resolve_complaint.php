<?php
session_start();
include "includes/db.php";

// Protect admin page
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    mysqli_query(
        $conn,
        "UPDATE complaints SET status='Resolved' WHERE id='$id'"
    );
}

header("Location: view_complaints.php");
exit();
