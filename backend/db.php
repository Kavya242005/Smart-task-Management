<?php
$conn = new mysqli("localhost", "root", "", "todo_app");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
