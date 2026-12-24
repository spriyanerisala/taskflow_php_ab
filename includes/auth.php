
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape HTML output
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

// Generate CSRF token
function csrf_token() {

    if (empty($_SESSION["csrf_token"])) {

        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );

    }

    return $_SESSION["csrf_token"];
}

// Verify CSRF token
function verify_csrf() {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals(
            $_SESSION["csrf_token"] ?? "",
            $_POST["csrf_token"]
        )
    ) {

        http_response_code(403);
        exit("Invalid request. Please try again.");

    }
}

// Check user authentication
function require_user() {

    if (
        !isset($_SESSION["user_id"]) ||
        ($_SESSION["role"] ?? "") !== "user"
    ) {

        header("Location: ../login.php");
        exit();

    }
}

// Check admin authentication
function require_admin() {

    if (
        !isset($_SESSION["admin_id"]) ||
        ($_SESSION["role"] ?? "") !== "admin"
    ) {

        header("Location: login.php");
        exit();

    }
}

?>
