<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>control statements and loops in php</h1>
    <div class="container">
    <?php
        $marks=75;
        if($marks>=90){
            echo "grade A";
        }
        elseif($marks>=80){
            echo "grade B";
        }
        elseif($marks>=70){
            echo "grade C";
        }
        else{
            echo "failed";
        }
    ?>
    </div>
    <h1>loops</h1>
    <div class="container">
        <?php
            echo "for loop". "<br>";
            for($i=1;$i<=5;$i++){
                echo "$i";
                echo "<br>";
            }
            echo "while loop <br>";
            $i=1;
            while($i<=10){
                echo "$i";
                echo "<br>";
                $i++;
            }
            echo "do while loop <br>";
            $i=1;
            do{
                echo "$i";
                echo "<br>";
                $i++;
            }while($i<=7);
        ?>
    </div>
    <div>
        <h1>switch case</h1>
        <?php
        $day=2;
        switch($day){
            case 1:
                echo "monday";
                break;
            case 2:
                echo "tuesday";
                break;
            default:
                echo "not valid";
                break;
        }
        ?>
    </div>
    <div>
        <h1>output statements</h1>
        <?php
        $name="abc";
        print "name is $name <br>";
        echo "using echo name is $name";
        ?>
    </div>

</body>
</html>