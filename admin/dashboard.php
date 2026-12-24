<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

require_admin();

$totalUsers = $conn->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalTasks = $conn->query(
    "SELECT COUNT(*) FROM tasks"
)->fetchColumn();

$completedTasks = $conn->query(
    "SELECT COUNT(*) FROM tasks WHERE status = 'completed'"
)->fetchColumn();

$pendingTasks = $conn->query(
    "SELECT COUNT(*) FROM tasks WHERE status = 'pending'"
)->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="app">

    <aside class="sidebar">

        <h2>TaskFlow Admin</h2>

        <a class="active" href="dashboard.php">Dashboard</a>

        <a href="users.php">Manage Users</a>

        <a href="tasks.php">Manage Tasks</a>

        <form action="../logout.php" method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">
            <button class="logout-btn" type="submit">
                Logout
            </button>
        </form>

    </aside>

    <main class="main-content">

        <div class="topbar">

            <div>
                <h1>Admin Dashboard</h1>
                <p>
                    Welcome,
                    <?= e($_SESSION["admin_name"]) ?>
                </p>
            </div>

        </div>

        <div class="stats">

            <div class="stat-card">
                <span>Total Users</span>
                <h2><?= $totalUsers ?></h2>
            </div>

            <div class="stat-card">
                <span>Total Tasks</span>
                <h2><?= $totalTasks ?></h2>
            </div>

            <div class="stat-card">
                <span>Completed Tasks</span>
                <h2><?= $completedTasks ?></h2>
            </div>

            <div class="stat-card">
                <span>Pending Tasks</span>
                <h2><?= $pendingTasks ?></h2>
            </div>

        </div>

        <div class="task-section">

            <h2>Admin Overview</h2>

            <p>
                Manage all registered users and their tasks
                from this dashboard.
            </p>

            <div class="admin-links">

                <a href="users.php" class="primary-btn">
                    Manage Users
                </a>

                <a href="tasks.php" class="primary-btn">
                    Manage Tasks
                </a>

            </div>

        </div>

    </main>

</div>

</body>
</html>