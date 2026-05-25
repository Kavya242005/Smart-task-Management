<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.html");
    exit();
}
$page = 'projects';

include "../backend/db.php";
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Projects</title>
<link rel="stylesheet" href="dashboard.css">

<style>

/* PAGE TITLE */
.page-title{
font-size:22px;
margin-bottom:18px;
}

/* CARD */
.card-box{
max-width:650px;
padding:15px;
margin-bottom:20px;
border-radius:12px;
background:#f5f5f5;
}

/* FORM LAYOUT */
.project-form{
display:flex;
flex-direction:column;
gap:10px;
}

/* INPUT FIELDS */
.project-form input,
.project-form select{
height:35px;
font-size:14px;
padding:6px 10px;
border-radius:6px;
border:1px solid #ccc;
outline:none;
}

/* REMOVE BLUE FOCUS */
.project-form input:focus,
.project-form select:focus{
border-color:#ccc;
box-shadow:none;
}

/* DATE + STATUS ROW */
.row{
display:flex;
gap:10px;
}

/* BUTTON */
.btn-primary{
height:36px;
font-size:14px;
border:none;
border-radius:8px;
background:linear-gradient(90deg,#6a5cff,#5f6dfc);
color:white;
cursor:pointer;
margin-top:5px;
}

/* EMPTY TEXT */
.empty{
font-size:13px;
color:#777;
}

/* TASK ROW */
.task-row{
display:flex;
justify-content:space-between;
align-items:center;
padding:8px 0;
border-bottom:1px solid #eee;
font-size:14px;
}

/* META TEXT */
.meta{
color:#777;
font-size:12px;
}

/* ACTION BUTTONS */
.actions a{
text-decoration:none;
margin-left:10px;
font-size:13px;
}

.complete{
color:green;
}

.delete{
color:red;
}

</style>
</head>

<body>

<div class="container">

<?php include 'sidebar.php'; ?>

<main class="main">

<h1 class="page-title">Projects</h1>

<!-- ADD WORK -->
<div class="card-box">

<h2>Add New Work</h2>

<form action="../backend/addTask.php" method="POST" class="project-form">

<input type="text" name="title" placeholder="Work Title" required>

<input type="text" name="project" placeholder="Project Name" required>

<div class="row">

<input type="date" name="due_date" required>

<select name="status">
<option value="Pending">Pending</option>
<option value="In Progress">In Progress</option>
</select>

</div>

<button type="submit" class="btn-primary">Add Work</button>

</form>

</div>

<!-- SCHEDULED WORKS -->
<div class="card-box">

<h2>Scheduled Works</h2>

<?php
$stmt = $conn->prepare(
"SELECT id, title, project_name, due_date, status
 FROM tasks
 WHERE user_id = ? AND status != 'Completed'
 ORDER BY due_date"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
echo "<p class='empty'>No work scheduled yet.</p>";
}

while ($row = $result->fetch_assoc()) {

echo "
<div class='task-row'>

<div>
<strong>{$row['title']}</strong>
<span class='meta'> ({$row['project_name']})</span><br>
<span class='meta'>📅 {$row['due_date']} • {$row['status']}</span>
</div>

<div class='actions'>
<a href='../backend/completeTask.php?id={$row['id']}' class='complete'>✔</a>
<a href='../backend/deleteTask.php?id={$row['id']}' class='delete'>❌</a>
</div>

</div>
";
}
?>

</div>

</main>
</div>

</body>
</html>