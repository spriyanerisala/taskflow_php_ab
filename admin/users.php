<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

require_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id) {

        $stmt = $conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->execute([$id]);

    }

    header("Location: users.php");
    exit();

}

$stmt = $conn->query(
    "SELECT id, name, email, created_at
     FROM users
     ORDER BY id DESC"
);

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="app">

    <aside class="sidebar">

        <h2>TaskFlow Admin</h2>

        <a href="dashboard.php">Dashboard</a>
        <a class="active" href="users.php">Manage Users</a>
        <a href="tasks.php">Manage Tasks</a>

        <form action="../logout.php" method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">
            <button class="logout-btn" type="submit">Logout</button>
        </form>

    </aside>

    <main class="main-content">

        <h1>Manage Users</h1>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td><?= (int)$user["id"] ?></td>

                            <td><?= e($user["name"]) ?></td>

                            <td><?= e($user["email"]) ?></td>

                            <td><?= e($user["created_at"]) ?></td>

                            <td>

                                <form method="POST"
                                      onsubmit="return confirm('Delete this user and all their tasks?')">

                                    <input type="hidden" name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden" name="id"
                                           value="<?= (int)$user["id"] ?>">

                                    <button class="delete-btn" type="submit">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <?php if (!$users): ?>
                <p>No users registered yet.</p>
            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>