<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.html");
    exit();
}

$page = 'settings';
include "../backend/db.php";

$user_id = $_SESSION['user_id'];

/* FETCH USER SETTINGS */
$stmt = $conn->prepare("SELECT name, email, notifications, theme FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$theme = $user['theme'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings</title>
<link rel="stylesheet" href="dashboard.css">

<style>

/* Make settings area compact */
.settings-box{
max-width:500px;
padding:15px;
margin-bottom:20px;
}

/* Form layout */
.settings-form{
display:flex;
flex-direction:column;
gap:10px;
}

/* Input fields */
.settings-form input{
height:35px;
padding:6px 10px;
font-size:14px;
border-radius:6px;
border:1px solid #ccc;
}

/* Buttons */
.btn-small{
height:35px;
font-size:14px;
padding:6px 12px;
border-radius:6px;
background:linear-gradient(90deg,#6a5cff,#5f6dfc);
color:white;
border:none;
cursor:pointer;
}

/* Checkbox row */
.check-row{
display:flex;
align-items:center;
gap:8px;
font-size:14px;
}

/* Theme buttons side by side */
.theme-buttons{
display:flex;
gap:10px;
}

/* Reduce heading size */
.settings-box h3{
font-size:18px;
margin-bottom:10px;
}

</style>

</head>

<body class="<?php echo $theme; ?> settings-page">

<div class="container">

<?php include 'sidebar.php'; ?>

<main class="main">

<h1 class="page-title">Settings</h1>

<!-- PROFILE SETTINGS -->
<div class="card-box settings-box">
<h3>👤 Profile Settings</h3>

<form action="../backend/updateProfile.php" method="POST" class="settings-form">

<input type="text" name="name"
value="<?php echo htmlspecialchars($user['name']); ?>" required>

<input type="email" name="email"
value="<?php echo htmlspecialchars($user['email']); ?>" required>

<button type="submit" class="btn-small">Update Profile</button>

</form>
</div>


<!-- CHANGE PASSWORD -->
<div class="card-box settings-box">
<h3>🔒 Change Password</h3>

<form action="../backend/changePassword.php" method="POST" class="settings-form">

<input type="password" name="current" placeholder="Current Password" required>

<input type="password" name="new" placeholder="New Password" required>

<button type="submit" class="btn-small">Change Password</button>

</form>
</div>


<!-- NOTIFICATION SETTINGS -->
<div class="card-box settings-box">
<h3>🔔 Notification Settings</h3>

<form action="../backend/updateNotifications.php" method="POST" class="settings-form">

<label class="check-row">
<input type="checkbox" name="notifications"
<?php if ($user['notifications']) echo "checked"; ?>>
Enable task notifications
</label>

<button type="submit" class="btn-small">Save</button>

</form>
</div>


<!-- THEME SETTINGS -->
<div class="card-box settings-box">
<h3>🎨 Theme</h3>

<form action="../backend/updateTheme.php" method="POST" class="settings-form theme-buttons">

<button type="submit" name="theme" value="light" class="btn-small">
Light
</button>

<button type="submit" name="theme" value="dark" class="btn-small">
Dark
</button>

</form>
</div>

</main>
</div>

</body>
</html>