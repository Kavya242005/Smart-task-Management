<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.html");
    exit();
}

require_once "../backend/db.php";
$page = 'dashboard';

$user_id = $_SESSION['user_id'];

$total = $conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user_id")->fetch_assoc()['c'];
$completed = $conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user_id AND status='Completed'")->fetch_assoc()['c'];
$inprogress = $conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user_id AND status='In Progress'")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user_id AND status='Pending'")->fetch_assoc()['c'];

$efficiency = $total > 0 ? round(($completed / $total) * 100) : 0;
?>
<!DOCTYPE html>
<html>

<head>
<title>Dashboard</title>

<!-- LOAD SAME CSS USED BY OTHER PAGES -->
<link rel="stylesheet" href="dashboard.css">

<style>

/* ===== GLOBAL ===== */
body{
margin:0;
font-family:Arial, sans-serif;
}

/* CONTAINER */
.container{
display:flex;
min-height:100vh;
}

/* MAIN */
.main{
flex:1;
padding:30px;
}

/* TOPBAR */
.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.topbar input{
padding:10px;
width:230px;
border-radius:8px;
border:1px solid #ccc;
}

/* WELCOME BOX */
.welcome{
background:#ffffff;
padding:20px;
border-radius:16px;
display:flex;
justify-content:space-between;
align-items:center;
}

.profile-img{
width:120px;
}

/* STATS CARDS */
.stats{
display:flex;
gap:20px;
margin:25px 0;
}

.card{
flex:1;
padding:20px;
border-radius:16px;
color:white;
text-align:center;
}

.purple{ background:#6c63ff; }
.blue{ background:#5dade2; }
.orange{ background:#f5b041; }
.green{ background:#58d68d; }

/* BOTTOM SECTION */
.bottom{
display:flex;
gap:25px;
}

.box{
flex:1;
background:#ffffff;
padding:20px;
border-radius:16px;
}

.center{
text-align:center;
}

/* EFFICIENCY CIRCLE */
.circle{
width:110px;
height:110px;
border-radius:50%;
border:8px solid #6c63ff;
display:flex;
align-items:center;
justify-content:center;
font-size:20px;
font-weight:bold;
margin:15px auto;
}

</style>

</head>

<body>

<div class="container">

<?php include "sidebar.php"; ?>

<main class="main">

<!-- TOPBAR -->
<div class="topbar">
<h2>Dashboard</h2>
<input type="text" placeholder="Search tasks...">
</div>

<!-- WELCOME -->
<div class="welcome">

<div>
<h3>Welcome back 👋</h3>
<h1><?php echo htmlspecialchars($_SESSION['name']); ?></h1>
<p>Here’s your productivity overview</p>
</div>

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="profile-img">

</div>

<!-- STATS -->
<div class="stats">

<div class="card purple">
<h2><?php echo $total; ?></h2>
<p>Total Tasks</p>
</div>

<div class="card blue">
<h2><?php echo $inprogress; ?></h2>
<p>In Progress</p>
</div>

<div class="card orange">
<h2><?php echo $pending; ?></h2>
<p>Pending</p>
</div>

<div class="card green">
<h2><?php echo $completed; ?></h2>
<p>Completed</p>
</div>

</div>

<!-- BOTTOM -->
<div class="bottom">

<div class="box">
<h3>Work Progress</h3>
<p>Completed – <?php echo $completed; ?></p>
<p>In Progress – <?php echo $inprogress; ?></p>
<p>Pending – <?php echo $pending; ?></p>
</div>

<div class="box center">
<h3>Working Status</h3>

<div class="circle">
<?php echo $efficiency; ?>%
</div>

<p>Efficiency</p>
</div>

</div>

</main>
</div>

</body>
</html>