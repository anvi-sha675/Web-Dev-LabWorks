<?php
$servername="localhost";
$username="root";
$password="";
$database="reg_db";

$conn =mysqli_connect($servername, $username, $password, $database);
if($conn){
    echo "connection object created successfully";
    echo "<br>";
}
else{
    echo "not success";
    echo "<br>";
}
$name=$_POST["fullname"];
$pass=$_POST["pass"];
$address=$_POST["addr"];
$email=$_POST["email"];
$gender=$_POST["gender"];
$dob=$_POST["dob"];
$phone=$_POST["phone"];
$country=$_POST["country"];

$sql = "INSERT INTO users(name, password, address, email, gender, dob, phone, country)
VALUES('$name', '$pass', '$address', '$email', '$gender', '$dob', '$phone', '$country')";

if(mysqli_query($conn, $sql)){
    echo "Registration Successful";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);

?>