
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

// Check whether user is logged in
require_user();

$error = "";

// Form submitted?
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF security token
    verify_csrf();

    // Get form values
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $dueDate = trim($_POST["due_date"] ?? "");

    // Validate task title
    if ($title === "") {

        $error = "Task title is required.";

    } elseif (strlen($title) > 200) {

        $error = "Task title cannot exceed 200 characters.";

    } elseif (strlen($description) > 5000) {

        $error = "Description cannot exceed 5000 characters.";

    }

    // Validate due date
    if ($error === "" && $dueDate !== "") {

        $date = DateTime::createFromFormat("!Y-m-d", $dueDate);

        $dateErrors = DateTime::getLastErrors();

        if (
            !$date ||
            ($dateErrors !== false &&
            (
                $dateErrors["warning_count"] > 0 ||
                $dateErrors["error_count"] > 0
            )) ||
            $date->format("Y-m-d") !== $dueDate
        ) {

            $error = "Please enter a valid due date.";

        }

    }

    // Insert task into database
    if ($error === "") {

        try {

            $stmt = $conn->prepare(
                "INSERT INTO tasks
                (user_id, title, description, due_date)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([

                $_SESSION["user_id"],
                $title,
                $description,
                $dueDate !== "" ? $dueDate : null

            ]);

            // Redirect after successful insertion
            header("Location: dashboard.php");
            exit();

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Unable to save task. Please try again.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Task - TaskFlow</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

    <div class="form-container">

        <h1>Add New Task</h1>

        <p>Create a new task and manage your work.</p>

        <!-- Display error -->
        <?php if ($error !== ""): ?>

            <div class="error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>


        <!-- Add Task Form -->
        <form method="POST">

            <!-- CSRF Token -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >


            <!-- Task Title -->
            <label for="title">Task Title</label>

            <input
                type="text"
                id="title"
                name="title"
                placeholder="Enter task title"
                maxlength="200"
                value="<?= e($_POST["title"] ?? "") ?>"
                required
            >


            <!-- Task Description -->
            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                placeholder="Enter task description"
                maxlength="5000"
            ><?= e($_POST["description"] ?? "") ?></textarea>


            <!-- Due Date -->
            <label for="due_date">Due Date</label>

            <input
                type="date"
                id="due_date"
                name="due_date"
                value="<?= e($_POST["due_date"] ?? "") ?>"
            >


            <!-- Submit -->
            <button type="submit">
                Save Task
            </button>

        </form>


        <!-- Dashboard Link -->
        <a href="dashboard.php">
            ← Back to Dashboard
        </a>

    </div>

</body>

</html>
