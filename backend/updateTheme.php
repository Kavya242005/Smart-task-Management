<?php
session_start();
include "db.php";

$id = $_SESSION['user_id'];
$theme = $_POST['theme'];

$stmt = $conn->prepare(
    "UPDATE users SET theme=? WHERE id=?"
);
$stmt->bind_param("si", $theme, $id);
$stmt->execute();

header("Location: ../dashboard1/settings.php");
