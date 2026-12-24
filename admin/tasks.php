<!-- <?php

require_once "../config/database.php";
require_once "../includes/auth.php";

require_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id) {

        $stmt = $conn->prepare(
            "DELETE FROM tasks WHERE id = ?"
        );

        $stmt->execute([$id]);

    }

    header("Location: tasks.php");
    exit();

}

$stmt = $conn->query(
    "SELECT
        tasks.id,
        tasks.title,
        tasks.description,
        tasks.status,
        tasks.due_date,
        users.name AS user_name,
        users.email AS user_email
     FROM tasks
     INNER JOIN users
     ON tasks.user_id = users.id
     ORDER BY tasks.id DESC"
);

$tasks = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Tasks</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="app">

    <aside class="sidebar">

        <h2>TaskFlow Admin</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="users.php">Manage Users</a>
        <a class="active" href="tasks.php">Manage Tasks</a>

        <form action="../logout.php" method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">
            <button class="logout-btn" type="submit">Logout</button>
        </form>

    </aside>

    <main class="main-content">

        <h1>All User Tasks</h1>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Task</th>
                        <th>User</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($tasks as $task): ?>

                        <tr>

                            <td><?= (int)$task["id"] ?></td>

                            <td><?= e($task["title"]) ?></td>

                            <td>
                                <?= e($task["user_name"]) ?>
                                <br>
                                <small><?= e($task["user_email"]) ?></small>
                            </td>

                            <td><?= e($task["due_date"] ?: "Not set") ?></td>

                            <td>
                                <span class="status <?= e($task["status"]) ?>">
                                    <?= e($task["status"]) ?>
                                </span>
                            </td>

                            <td>

                                <form method="POST"
                                      onsubmit="return confirm('Delete this task?')">

                                    <input type="hidden" name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden" name="id"
                                           value="<?= (int)$task["id"] ?>">

                                    <button class="delete-btn" type="submit">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <?php if (!$tasks): ?>
                <p>No tasks available.</p>
            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html> -->

<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

require_admin();


// Handle POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $id = filter_input(
        INPUT_POST,
        "id",
        FILTER_VALIDATE_INT
    );

    $action = $_POST["action"] ?? "";

    if ($id) {

        // Mark task as completed
        if ($action === "complete") {

            $stmt = $conn->prepare(
                "UPDATE tasks
                 SET status = 'completed'
                 WHERE id = ?"
            );

            $stmt->execute([$id]);

        }

        // Mark task as pending again
        elseif ($action === "pending") {

            $stmt = $conn->prepare(
                "UPDATE tasks
                 SET status = 'pending'
                 WHERE id = ?"
            );

            $stmt->execute([$id]);

        }

        // Delete task
        elseif ($action === "delete") {

            $stmt = $conn->prepare(
                "DELETE FROM tasks
                 WHERE id = ?"
            );

            $stmt->execute([$id]);

        }

    }

    header("Location: tasks.php");
    exit();

}


// Fetch all tasks including completed tasks
$stmt = $conn->query(
    "SELECT
        tasks.id,
        tasks.title,
        tasks.description,
        tasks.status,
        tasks.due_date,
        users.name AS user_name,
        users.email AS user_email
     FROM tasks
     INNER JOIN users
     ON tasks.user_id = users.id
     ORDER BY tasks.id DESC"
);

$tasks = $stmt->fetchAll();


// Get task statistics
$totalTasks = count($tasks);

$completedTasks = 0;
$pendingTasks = 0;

foreach ($tasks as $task) {

    if ($task["status"] === "completed") {
        $completedTasks++;
    } else {
        $pendingTasks++;
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Tasks - TaskFlow</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>TaskFlow Admin</h2>

        <a href="dashboard.php">Dashboard</a>

        <a href="users.php">Manage Users</a>

        <a class="active" href="tasks.php">
            Manage Tasks
        </a>

        <form action="../logout.php" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <button class="logout-btn" type="submit">
                Logout
            </button>

        </form>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <div class="topbar">

            <div>

                <h1>All User Tasks</h1>

                <p>Manage and track all user tasks.</p>

            </div>

        </div>


        <!-- Statistics -->
        <div class="stats">

            <div class="stat-card">

                <span>Total Tasks</span>

                <h2><?= $totalTasks ?></h2>

            </div>


            <div class="stat-card">

                <span>Pending Tasks</span>

                <h2><?= $pendingTasks ?></h2>

            </div>


            <div class="stat-card">

                <span>Completed Tasks</span>

                <h2><?= $completedTasks ?></h2>

            </div>

        </div>


        <!-- Tasks Table -->
        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Task</th>

                        <th>User</th>

                        <th>Due Date</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if ($tasks): ?>

                        <?php foreach ($tasks as $task): ?>

                            <tr>

                                <td>
                                    <?= (int)$task["id"] ?>
                                </td>


                                <td>

                                    <strong>
                                        <?= e($task["title"]) ?>
                                    </strong>

                                    <br>

                                    <small>
                                        <?= e($task["description"] ?? "") ?>
                                    </small>

                                </td>


                                <td>

                                    <?= e($task["user_name"]) ?>

                                    <br>

                                    <small>
                                        <?= e($task["user_email"]) ?>
                                    </small>

                                </td>


                                <td>

                                    <?= e(
                                        $task["due_date"] ?: "Not set"
                                    ) ?>

                                </td>


                                <td>

                                    <span class="status <?= e($task["status"]) ?>">

                                        <?= e($task["status"]) ?>

                                    </span>

                                </td>


                                <td>

                                    <!-- Complete / Pending Button -->
                                    <form method="POST">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrf_token()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$task["id"] ?>"
                                        >


                                        <?php if ($task["status"] === "pending"): ?>

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="complete"
                                            >

                                            <button
                                                type="submit"
                                                class="complete-btn"
                                            >
                                                Mark Completed
                                            </button>

                                        <?php else: ?>

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="pending"
                                            >

                                            <button
                                                type="submit"
                                                class="pending-btn"
                                            >
                                                Mark Pending
                                            </button>

                                        <?php endif; ?>

                                    </form>


                                    <!-- Delete Button -->
                                    <form
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this task?')"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrf_token()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$task["id"] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete"
                                        >

                                        <button
                                            type="submit"
                                            class="delete-btn"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6">
                                No tasks available.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>

</html>
