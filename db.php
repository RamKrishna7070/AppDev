<?php

$host = "162.241.85.14";
$dbname = "godkef8s_foods";
$username = "godkef8s_admin";
$password = "naishal$123";
$port = 3306;

$conn = new mysqli(
    $host,
    $username,
    $password,
    $dbname,
    $port
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// echo "Database connected successfully!";
?>