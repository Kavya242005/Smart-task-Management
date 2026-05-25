<?php
/* ===== SETTINGS PAGE ONLY CSS (INJECTED HERE) ===== */
if (isset($page) && $page === 'settings') {
    echo '
    <style>
        /* BIG INPUTS ONLY FOR SETTINGS */
        .card-box input[type="text"],
        .card-box input[type="email"],
        .card-box input[type="password"] {
            width: 100%;
            height: 70px;
            padding: 18px 22px;
            font-size: 20px;
            border-radius: 16px;
            border: 2px solid #6c63ff;
            margin-bottom: 15px;
        }

        .card-box button {
            width: 100%;
            height: 70px;
            background: #6c63ff;
            color: white;
            font-size: 20px;
            font-weight: bold;
            border-radius: 18px;
            border: none;
            cursor: pointer;
        }

        .card-box button:hover {
            background: #554fe8;
        }
    </style>
    ';
}
?>

<aside class="sidebar">
    <h2 class="logo">Chill Guyss</h2>

    <ul class="menu">
        <li class="<?php echo ($page === 'dashboard') ? 'active' : ''; ?>">
            <a href="dashboard.php">Dashboard</a>
        </li>

        <li class="<?php echo ($page === 'projects') ? 'active' : ''; ?>">
            <a href="projects.php">Projects</a>
        </li>

        <li class="<?php echo ($page === 'history') ? 'active' : ''; ?>">
            <a href="workhistory.php">Work History</a>
        </li>

        <li class="<?php echo ($page === 'inbox') ? 'active' : ''; ?>">
            <a href="inbox.php">Inbox</a>
        </li>

        <li class="<?php echo ($page === 'settings') ? 'active' : ''; ?>">
            <a href="settings.php">Settings</a>
        </li>
    </ul>

    <a href="../backend/logout.php" class="logout-btn">Logout</a>
</aside>
