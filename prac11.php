<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "registration_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}else{
    echo "connection successfully established!";     
}

// Get form values
$name = $_POST['name'];
$email = $_POST['email'];
$pass = $_POST['password'];
$phone = $_POST['phone'];

// Insert query
$sql = "INSERT INTO users(name, email, password, phone)
VALUES('$name', '$email', '$pass', '$phone')";

if (mysqli_query($conn, $sql)) {
    echo "Registration Successful";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);

?>