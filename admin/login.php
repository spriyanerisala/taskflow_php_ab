<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT * FROM admins WHERE email = ?"
    );

    $stmt->execute([$email]);

    $admin = $stmt->fetch();

    if ($admin && password_verify(
        $password,
        $admin["password"]
    )) {

        session_regenerate_id(true);

        $_SESSION = [];

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["name"];
        $_SESSION["role"] = "admin";

        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );

        header("Location: dashboard.php");
        exit();

    } else {

        $error = "Invalid admin credentials.";

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h1>Admin Portal</h1>
        <p>Login to manage TaskFlow</p>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <input
                type="email"
                name="email"
                placeholder="Admin Email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit">Admin Login</button>

        </form>

        <a href="../login.php">User Login</a>

    </div>

</div>

</body>
</html>