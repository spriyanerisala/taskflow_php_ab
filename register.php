<?php

require_once "config/database.php";
require_once "includes/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 4
    ) {

        $error = "Enter valid details. Password must be at least 8 characters.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->execute([$email]);

        if ($check->fetch()) {

            $error = "Email already registered.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                $hashedPassword
            ]);

            header("Location: login.php");
            exit();

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - TaskFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h1>TaskFlow</h1>
        <p>Create your account</p>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <input
                type="text"
                name="name"
                placeholder="Full Name"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Email Address"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password (minimum 3 characters)"
                minlength="3"
                required
            >

            <button type="submit">Create Account</button>

        </form>

        <p>
            Already registered?
            <a href="login.php">Login</a>
        </p>

    </div>

</div>

</body>
</html>