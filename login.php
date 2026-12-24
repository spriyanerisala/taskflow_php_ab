<?php

require_once "config/database.php";
require_once "includes/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, name, email, password
         FROM users
         WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify(
        $password,
        $user["password"]
    )) {

        session_regenerate_id(true);

        $_SESSION = [];

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["name"];
        $_SESSION["role"] = "user";

        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );

        header("Location: user/dashboard.php");
        exit();

    } else {

        $error = "Invalid email or password.";

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login - TaskFlow</title>
   <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h1>Welcome Back</h1>
        <p>Login to manage your tasks</p>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <input
                type="email"
                name="email"
                placeholder="Email Address"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <p>
            New user?
            <a href="register.php">Register</a>
        </p>

        <a href="admin/login.php">Admin Login</a>

    </div>

</div>

</body>
</html>