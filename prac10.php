<?php
session_start();

// Set Session
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = "Student";
}

// Set Cookie
setcookie("user", "Student", time() + 3600);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sessions and Cookies</title>
</head>
<body>

<h1>PHP Sessions and Cookies</h1>

<h2>Session Example</h2>

<?php
echo "Session Username: " . $_SESSION['username'];
?>

<br><br>

<a href="?destroy=session">Destroy Session</a>

<hr>

<h2>Cookie Example</h2>

<?php
if (isset($_COOKIE['user'])) {
    echo "Cookie User: " . $_COOKIE['user'];
}
else {
    echo "Cookie not set yet. Refresh page.";
}
?>

<br><br>

<a href="?destroy=cookie">Delete Cookie</a>

<?php

// Destroy Session
if (isset($_GET['destroy']) && $_GET['destroy'] == "session") {
    session_unset();
    session_destroy();

    echo "<br><br>Session Destroyed";
}

// Delete Cookie
if (isset($_GET['destroy']) && $_GET['destroy'] == "cookie") {

    setcookie("user", "", time() - 3600);

    echo "<br><br>Cookie Deleted";
}
?>

</body>
</html>