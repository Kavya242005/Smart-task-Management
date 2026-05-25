<?php
session_start();
include "db.php";

$id = $_SESSION['user_id'];
$current = $_POST['current'];
$new = password_hash($_POST['new'], PASSWORD_DEFAULT);

/* CHECK CURRENT PASSWORD */
$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!password_verify($current, $row['password'])) {
    die("Wrong current password");
}

/* UPDATE PASSWORD */
$stmt = $conn->prepare(
    "UPDATE users SET password=? WHERE id=?"
);
$stmt->bind_param("si", $new, $id);
$stmt->execute();

header("Location: ../dashboard1/settings.php");
