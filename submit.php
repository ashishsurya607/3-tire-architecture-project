<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Get POST data (adjusted: username -> name)
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Validate inputs
if (empty($name) || empty($email) || empty($password)) {
    die("All fields are required.");
}

// Database connection info
$servername = "database-2.cvg0qquiavi0.ap-south-1.rds.amazonaws.com";
$dbusername = "root";
$dbpassword = "pass7219";
$dbname = "facebook";

// Create connection
$conn = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Prepare SQL statement
$sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Bind and execute
mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed_password);

if (mysqli_stmt_execute($stmt)) {
    echo "New record created successfully!";
} else {
    echo "Execute failed: " . mysqli_stmt_error($stmt);
}

// Clean up
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
