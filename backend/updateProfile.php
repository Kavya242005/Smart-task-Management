<?php
session_start();
include "db.php";

$id = $_SESSION['user_id'];
$name = $_POST['name'];
$email = $_POST['email'];

$stmt = $conn->prepare(
    "UPDATE users SET name=?, email=? WHERE id=?"
);
$stmt->bind_param("ssi", $name, $email, $id);
$stmt->execute();

$_SESSION['name'] = $name;
$_SESSION['email'] = $email;

header("Location: ../dashboard1/settings.php");
