<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.html");
    exit();
}
$page = 'inbox';

include "../backend/db.php";
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Inbox</title>
<link rel="stylesheet" href="dashboard.css">

<style>

/* PAGE TITLE */
.page-title{
font-size:22px;
margin-bottom:20px;
}

/* TASK CARDS */
.card-box{
max-width:650px;
padding:15px;
margin-bottom:18px;
border-radius:12px;
background:#f4f4f4;
}

/* CARD TITLE */
.card-box h3{
font-size:17px;
margin-bottom:8px;
}

/* TASK TEXT */
.card-box p{
font-size:14px;
margin:4px 0;
}

/* EMPTY MESSAGE */
.empty{
color:#777;
font-size:13px;
}

/* OVERDUE STYLE */
.overdue{
color:red;
}

/* MAIN WIDTH */
.main{
max-width:700px;
}

</style>

</head>

<body>

<div class="container">

<?php include 'sidebar.php'; ?>

<main class="main">

<h1 class="page-title">Inbox</h1>

<!-- TODAY TASKS -->
<div class="card-box">
<h3>🔔 Today’s Tasks</h3>

<?php
$stmt = $conn->prepare(
"SELECT title, project_name 
 FROM tasks 
 WHERE user_id = ? 
 AND due_date = CURDATE()
 AND status != 'Completed'"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
echo "<p class='empty'>No tasks for today</p>";
}

while ($row = $res->fetch_assoc()) {
echo "<p>🔔 <strong>{$row['title']}</strong> ({$row['project_name']})</p>";
}
?>

</div>


<!-- UPCOMING TASKS -->
<div class="card-box">
<h3>⏰ Upcoming Tasks (Next 3 Days)</h3>

<?php
$stmt = $conn->prepare(
"SELECT title, project_name, due_date 
 FROM tasks 
 WHERE user_id = ?
 AND due_date > CURDATE()
 AND due_date <= CURDATE() + INTERVAL 3 DAY
 AND status != 'Completed'"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
echo "<p class='empty'>No upcoming tasks</p>";
}

while ($row = $res->fetch_assoc()) {
echo "<p>⏰ <strong>{$row['title']}</strong> ({$row['project_name']}) – {$row['due_date']}</p>";
}
?>

</div>


<!-- OVERDUE TASKS -->
<div class="card-box">
<h3>⚠️ Overdue Tasks</h3>

<?php
$stmt = $conn->prepare(
"SELECT title, project_name, due_date 
 FROM tasks 
 WHERE user_id = ?
 AND due_date < CURDATE()
 AND status != 'Completed'"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
echo "<p class='empty'>No overdue tasks 🎉</p>";
}

while ($row = $res->fetch_assoc()) {
echo "<p class='overdue'>⚠️ <strong>{$row['title']}</strong> ({$row['project_name']}) – {$row['due_date']}</p>";
}
?>

</div>

</main>
</div>

</body>
</html>