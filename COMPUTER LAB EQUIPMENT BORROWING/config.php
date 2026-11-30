<?php
$host = "localhost";
$username = "root";
$password = "";
$db = "lab_borrowing";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit("Database connection failed. Import lab_borrowing.sql in phpMyAdmin and check config.php.");
}