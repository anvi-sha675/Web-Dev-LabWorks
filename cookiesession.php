<?php
    session_start();
    if(!isset($_SESSION["username"])){
        $_SESSION["username"]="student";
    }
    setcookie("user", "student", time()+3600);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>session eg</h1>
    <?php
    echo "session username". $_SESSION["username"];
    ?>
    <br>
    <a href="?destroy=session">destroy session</a>
    <hr>
    <h1>cookie eg</h1>
    <?php
    if(isset($_COOKIE["user"])){
        echo "cookie username". $_COOKIE["user"];
    }
    else{
        echo "cookie not set";
    }
    ?>
    <br>
    <a href="?destroy=cookie">destroy cookie</a>
    <hr>

    <?php
    if(isset($_GET["destroy"]) && $_GET["destroy"]=="cookie"){
        setcookie("user", "", time()-3600);
        echo "cookie destroyed";
        echo "<br>";
    }
    if(isset($_GET["destroy"]) && $_GET["destroy"]=="session"){
        session_unset();
        session_destroy();
        echo "destroyed session";
        echo "<br>";
    }
    ?>
</body>
</html>