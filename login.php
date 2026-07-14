<?php

session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo "<h1>Please enter both username and password.</h1>";
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE username = ?");
if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 1) {
    mysqli_stmt_bind_result($stmt, $dbPassword);
    mysqli_stmt_fetch($stmt);

    if ($password === $dbPassword) {
        $_SESSION['username'] = $username;
        mysqli_stmt_close($stmt);
        header("Location: dashboard.php");
        exit();
    }
}

mysqli_stmt_close($stmt);
echo "<h1>Invalid Username or Password</h1>";

?>