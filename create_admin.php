<?php

require_once "config/database.php";

$name = "admin";
$email = "admin@gmail.com";
$password = "admin";

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
    "INSERT INTO admins (name, email, password)
     VALUES (?, ?, ?)"
);

$stmt->execute([
    $name,
    $email,
    $hashedPassword
]);

echo "Admin created successfully.";

?>