<?php
/**
 * Shared database connection.
 *
 * Credentials live in config.php, which is gitignored (see config.example.php).
 * Never put real host/user/password values back into this file.
 */
$lmsConfigFile = __DIR__ . '/config.php';
if (!is_file($lmsConfigFile)) {
    http_response_code(500);
    die('Database configuration missing. Create config.php from config.example.php.');
}
require_once $lmsConfigFile;

$con = mysqli_connect(
    LMS_DB_HOST,
    LMS_DB_USER,
    LMS_DB_PASS,
    LMS_DB_NAME
);

if(!$con){
    die("Database Connection Failed : " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");

?>
