
<?php

$host = "gateway01.ap-northeast-1.prod.aws.tidbcloud.com";
$port = 4000;
$dbname = "taskflow_db";

$username = "PPPytsrqx567w9h.root";
$password = "J5BiFsKF7ejJq3Ke";

$caPath = dirname(__DIR__) . "/certs/ca.pem";

try {

    if (!extension_loaded("pdo_mysql")) {
        throw new Exception("PDO MySQL extension is not enabled.");
    }

    if (!file_exists($caPath) || filesize($caPath) === 0) {
        throw new Exception("CA certificate is missing or empty.");
    }

    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

   $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,

    Pdo\Mysql::ATTR_SSL_CA => $caPath,
    Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT => true
];

    $conn = new PDO(
        $dsn,
        $username,
        $password,
        $options
    );

} catch (Throwable $e) {

    error_log("TiDB Error: " . $e->getMessage());

    die("Database connection failed: " .
        htmlspecialchars($e->getMessage()));

}
