<?php
include "db.php";

/* 1️⃣ CHECK REQUIRED FIELDS */
if (
    !isset(
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['password'],
        $_POST['confirm_password']
    )
) {
    die("Invalid request");
}

/* 2️⃣ GET FORM DATA */
$first_name = trim($_POST['first_name']);
$last_name  = trim($_POST['last_name']);
$email      = trim($_POST['email']);
$password   = $_POST['password'];
$confirm    = $_POST['confirm_password'];

/* 3️⃣ PASSWORD MATCH CHECK */
if ($password !== $confirm) {
    die("Passwords do not match");
}

/* 4️⃣ COMBINE FULL NAME */
$full_name = $first_name . " " . $last_name;

/* 5️⃣ HASH PASSWORD */
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

/* 6️⃣ CHECK EMAIL ALREADY EXISTS */
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("Email already registered");
}

/* 7️⃣ INSERT USER */
$sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sss", $full_name, $email, $hashed_password);

/* 8️⃣ EXECUTE */
if ($stmt->execute()) {
    header("Location: ../auth/login.html");
    exit();
} else {
    echo "Signup failed: " . $stmt->error;
}
?>
