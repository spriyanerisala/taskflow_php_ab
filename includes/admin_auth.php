
<?php

require_once __DIR__ . "/../config/database.php";

$name = "admin";
$email = "admin@gmail.com";
$password = "admin";

// Password ni securely hash chestunnam
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {

    $stmt = $conn->prepare(
        "INSERT INTO admins (name, email, password)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE
         name = VALUES(name),
         password = VALUES(password)"
    );

    $stmt->execute([
        $name,
        $email,
        $hashedPassword
    ]);

    echo "Admin account created successfully!";

} catch (PDOException $e) {

    echo "Error: " . htmlspecialchars($e->getMessage());

}
