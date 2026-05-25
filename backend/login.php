<?php
session_start();
include "db.php";

if (!isset($_POST['email'], $_POST['password'])) {
    die("Invalid request");
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];

        header("Location: ../dashboard1/dashboard.php");
        exit();
    } else {
        echo "❌ Wrong password";
    }
} else {
    echo "❌ User not found";
}
?>
