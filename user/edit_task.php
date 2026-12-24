<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

require_user();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid task ID.");
}

$stmt = $conn->prepare(
    "SELECT * FROM tasks WHERE id = ? AND user_id = ?"
);

$stmt->execute([
    $id,
    $_SESSION["user_id"]
]);

$task = $stmt->fetch();

if (!$task) {
    http_response_code(404);
    exit("Task not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $status = $_POST["status"] ?? "";
    $dueDate = $_POST["due_date"] ?? "";

    if (
        $title === "" ||
        strlen($title) > 200 ||
        !in_array($status, ["pending", "completed"], true)
    ) {

        $error = "Invalid task details.";

    } elseif (
        $dueDate !== "" &&
        !DateTime::createFromFormat("Y-m-d", $dueDate)
    ) {

        $error = "Invalid due date.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE tasks
             SET title = ?, description = ?, status = ?, due_date = ?
             WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([
            $title,
            $description,
            $status,
            $dueDate ?: null,
            $id,
            $_SESSION["user_id"]
        ]);

        header("Location: dashboard.php");
        exit();

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="form-container">

    <h1>Edit Task</h1>

    <?php if ($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <input
            type="text"
            name="title"
            value="<?= e($task["title"]) ?>"
            required
        >

        <textarea name="description"><?= e($task["description"]) ?></textarea>

        <label>Status</label>

        <select name="status">

            <option value="pending"
                <?= $task["status"] === "pending" ? "selected" : "" ?>>
                Pending
            </option>

            <option value="completed"
                <?= $task["status"] === "completed" ? "selected" : "" ?>>
                Completed
            </option>

        </select>

        <label>Due Date</label>

        <input
            type="date"
            name="due_date"
            value="<?= e($task["due_date"]) ?>"
        >

        <button type="submit">Update Task</button>

    </form>

    <a href="dashboard.php">Back</a>

</div>

</body>
</html>