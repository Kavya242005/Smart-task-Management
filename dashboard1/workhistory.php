<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.html");
    exit();
}
$page = 'history';

include "../backend/db.php";
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Work History</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="container">

<?php include 'sidebar.php'; ?>

<main class="main">

    <h1 class="page-title">Work History</h1>

    <div class="history-box">

        <?php
        $stmt = $conn->prepare(
            "SELECT title, project_name, due_date 
             FROM tasks 
             WHERE user_id = ? AND status = 'Completed'
             ORDER BY due_date DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            echo "<p class='empty'>No completed work yet.</p>";
        }

        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='history-row'>
                <span class='check'>✔</span>
                <div>
                    <strong>{$row['title']}</strong>
                    <span class='meta'>({$row['project_name']})</span><br>
                    <span class='meta'>📅 {$row['due_date']}</span>
                </div>
            </div>";
        }
        ?>

    </div>

</main>

</div>

</body>
</html>
