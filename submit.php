<?php
// Database connection settings
$servername = "localhost";   // usually 'localhost'
$username   = "root";        // your MySQL username
$password   = "";            // your MySQL password
$dbname     = "nihonnest";   // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Collect and sanitize form inputs
$name    = mysqli_real_escape_string($conn, $_POST['name']);
$email   = mysqli_real_escape_string($conn, $_POST['email']);
$subject = mysqli_real_escape_string($conn, $_POST['subject']);
$message = mysqli_real_escape_string($conn, $_POST['message']);

// Prepare SQL query
$sql = "INSERT INTO contact (name, email, subject, message) 
        VALUES ('$name', '$email', '$subject', '$message')";

// Execute query and redirect
if ($conn->query($sql) === TRUE) {
    header("Location: thankyou.html");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
