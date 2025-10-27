<?php
// Database credentials
$host = "localhost";
$dbname = "message_db";
$username = "root";
$password = "";

// Get form data
$name = $_POST["name"];
$email = $_POST["email"];
$type = filter_input(INPUT_POST, "type", FILTER_VALIDATE_INT);

// Database connection
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection error: " . mysqli_connect_error());
}

// Prepare SQL query
$sql = "INSERT INTO users (name, email, type) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL error: " . mysqli_error($conn));
}

// Bind parameters and execute
mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $type);
mysqli_stmt_execute($stmt);

echo "✅ Subscription successful!";

mysqli_close($conn);
?>