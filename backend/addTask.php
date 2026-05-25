<?php
session_start();
require_once "db.php";
require_once "mail_config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// VALIDATE INPUT
if (!isset($_POST['title'], $_POST['project'], $_POST['due_date'], $_POST['status'])) {
    die("Invalid request");
}

$title    = trim($_POST['title']);
$project  = trim($_POST['project']);
$due_date = $_POST['due_date'];
$status   = $_POST['status'];

// INSERT TASK
$stmt = $conn->prepare(
    "INSERT INTO tasks (user_id, title, project_name, due_date, status)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("issss", $user_id, $title, $project, $due_date, $status);

if (!$stmt->execute()) {
    die("Task insert failed");
}

// FETCH USER EMAIL
$userStmt = $conn->prepare("SELECT email, name FROM users WHERE id = ?");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();

// SEND EMAIL
$subject = "Task Added Successfully ✅";
$message = "Hello {$user['name']},

Your task has been added successfully.

Task: $title
Project: $project
Due Date: $due_date
Status: $status

– Chill Guyss Team";

sendMail($user['email'], $subject, $message);

// REDIRECT
header("Location: ../dashboard1/projects.php");
exit();
