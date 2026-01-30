<?php
$conn = mysqli_connect("localhost", "root", "", "task_manager");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
