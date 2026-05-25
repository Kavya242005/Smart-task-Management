<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$notifications = isset($_POST['notifications']) ? 1 : 0;

$stmt = $conn->prepare(
    "UPDATE users SET notifications = ? WHERE id = ?"
);
$stmt->bind_param("ii", $notifications, $user_id);
$stmt->execute();

header("Location: ../dashboard1/settings.php");
exit();
