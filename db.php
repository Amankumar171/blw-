<?php

$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "training_portal";

$conn = mysqli_connect($dbHost, $dbUser, $dbPass);
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

if (!mysqli_select_db($conn, $dbName)) {
    $createDbSql = "CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!mysqli_query($conn, $createDbSql)) {
        die("Database Creation Failed: " . mysqli_error($conn));
    }
    if (!mysqli_select_db($conn, $dbName)) {
        die("Unable to select database '$dbName': " . mysqli_error($conn));
    }
}

mysqli_set_charset($conn, 'utf8mb4');

$schemaSql = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS attendance (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        date DATE NOT NULL,
        status ENUM('Present', 'Absent') NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    "CREATE TABLE IF NOT EXISTS notices (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($schemaSql as $sql) {
    if (!mysqli_query($conn, $sql)) {
        die("Schema setup failed: " . mysqli_error($conn));
    }
}

$defaultUserSql = "INSERT IGNORE INTO users (username, password) VALUES ('admin', 'admin123')";
if (!mysqli_query($conn, $defaultUserSql)) {
    die("Default user setup failed: " . mysqli_error($conn));
}

?>