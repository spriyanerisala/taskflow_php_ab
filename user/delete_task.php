<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

require_user();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

verify_csrf();

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid task ID.");
}

$stmt = $conn->prepare(
    "DELETE FROM tasks
     WHERE id = ? AND user_id = ?"
);

$stmt->execute([
    $id,
    $_SESSION["user_id"]
]);

header("Location: dashboard.php");
exit();

?>