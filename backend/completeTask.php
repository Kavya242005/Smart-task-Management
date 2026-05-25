<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$task_id = $_GET['id'];

/* UPDATE STATUS TO COMPLETED */
$stmt = $conn->prepare(
    "UPDATE tasks SET status = 'Completed' WHERE id = ? AND user_id = ?"
);
$stmt->bind_param("ii", $task_id, $user_id);
$stmt->execute();

/* REDIRECT BACK TO PROJECTS */
header("Location: ../dashboard1/projects.php");
exit();
