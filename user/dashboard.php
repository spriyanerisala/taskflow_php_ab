
<?php

// =====================================
// 1. DATABASE AND AUTHENTICATION
// =====================================

require_once "../config/database.php";
require_once "../includes/auth.php";

require_user();

$userId = $_SESSION["user_id"];


// =====================================
// 2. HANDLE POST REQUESTS
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    verify_csrf();

    // Get task ID
    $taskId = filter_input(
        INPUT_POST,
        "id",
        FILTER_VALIDATE_INT
    );

    // Get action
    $action = $_POST["action"] ?? "";

    if ($taskId && in_array($action, ["complete", "pending"], true)) {

        if ($action === "complete") {

            // Update task as completed
            $stmt = $conn->prepare(
                "UPDATE tasks
                 SET status = 'completed'
                 WHERE id = ? AND user_id = ?"
            );

        } else {

            // Update task as pending
            $stmt = $conn->prepare(
                "UPDATE tasks
                 SET status = 'pending'
                 WHERE id = ? AND user_id = ?"
            );

        }

        $stmt->execute([
            $taskId,
            $userId
        ]);

    }

    // Redirect before HTML output
    header("Location: dashboard.php");
    exit();

}


// =====================================
// 3. FETCH USER TASKS
// =====================================

$stmt = $conn->prepare(
    "SELECT *
     FROM tasks
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$userId]);

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================
// 4. CALCULATE STATISTICS
// =====================================

$totalTasks = count($tasks);

$completedTasks = 0;

foreach ($tasks as $task) {

    if ($task["status"] === "completed") {

        $completedTasks++;

    }

}

$pendingTasks = $totalTasks - $completedTasks;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - TaskFlow</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

<div class="app">


    <!-- =================================
         SIDEBAR
    ================================== -->

    <aside class="sidebar">

        <h2>TaskFlow</h2>

        <a class="active" href="dashboard.php">
            Dashboard
        </a>

        <a href="add_task.php">
            Add Task
        </a>


        <!-- Logout -->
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


    <!-- =================================
         MAIN CONTENT
    ================================== -->

    <main class="main-content">


        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h1>My Dashboard</h1>

                <p>
                    Welcome, <?= e($_SESSION["username"]) ?>
                </p>

            </div>

            <a href="add_task.php" class="primary-btn">
                + Add Task
            </a>

        </div>


        <!-- =================================
             STATISTICS
        ================================== -->

        <div class="stats">


            <!-- Total Tasks -->

            <div class="stat-card">

                <span>Total Tasks</span>

                <h2>
                    <?= $totalTasks ?>
                </h2>

            </div>


            <!-- Completed Tasks -->

            <div class="stat-card">

                <span>Completed</span>

                <h2>
                    <?= $completedTasks ?>
                </h2>

            </div>


            <!-- Pending Tasks -->

            <div class="stat-card">

                <span>Pending</span>

                <h2>
                    <?= $pendingTasks ?>
                </h2>

            </div>

        </div>


        <!-- =================================
             TASK LIST
        ================================== -->

        <div class="task-section">

            <h2>My Tasks</h2>


            <?php if (empty($tasks)): ?>

                <p>
                    No tasks available.
                    Add your first task!
                </p>

            <?php else: ?>


                <?php foreach ($tasks as $task): ?>


                    <div class="task-card">


                        <!-- TASK INFORMATION -->

                        <div class="task-info">

                            <h3>
                                <?= e($task["title"]) ?>
                            </h3>


                            <p>
                                <?= e($task["description"] ?? "") ?>
                            </p>


                            <small>

                                Due:

                                <?= e(
                                    $task["due_date"] ?: "Not set"
                                ) ?>

                            </small>


                            <!-- STATUS -->

                            <span class="status <?= e($task["status"]) ?>">

                                <?= e(
                                    ucfirst($task["status"])
                                ) ?>

                            </span>

                        </div>



                        <!-- TASK ACTIONS -->

                        <div class="task-actions">


                            <!-- EDIT BUTTON -->

                            <a href="edit_task.php?id=<?= (int)$task["id"] ?>">
                                Edit
                            </a>



                            <!-- COMPLETE / PENDING BUTTON -->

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



                            <!-- DELETE BUTTON -->

                            <form
                                action="delete_task.php"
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

                                <button
                                    type="submit"
                                    class="delete-btn"
                                >
                                    Delete
                                </button>

                            </form>


                        </div>

                    </div>


                <?php endforeach; ?>


            <?php endif; ?>


        </div>

    </main>

</div>

</body>

</html>
