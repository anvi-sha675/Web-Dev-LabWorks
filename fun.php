<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>string functions</h1>
    <div class="container">
        <?php
            $str="hello from php side";
            echo "original string $str";
            echo "<br>";
            echo strlen($str)."<br>";
            echo str_word_count($str)."<br>";
            echo strpos($str, "php")."<br>";
            echo strtoupper($str)."<br>";
            echo strtolower($str)."<br>";
            echo str_replace("hello", "hi", $str)."<br>";
        ?>
    </div>
    <div class="container">
        <?php
        $arr=array(10, 20, 30, 40, 50);
        echo "original array:<br>";
        print_r($arr);
        echo count($arr)."<br>";
        echo array_sum($arr)."<br>";
        print_r(array_reverse($arr));
        echo "<br>";
        array_push($arr, 60);
        print_r($arr);
        echo "<br>";
        array_pop($arr);
        print_r($arr);
        echo "<br>";
        sort($arr);
        print_r($arr);
        echo "<br>";
        
        $student=array("name"=>"abc", "course"=> "btech", "rollno"=> 20);
        print_r($student);
        echo "<br>";
        print_r(array_keys($student));
        echo "<br>";
        print_r(array_values($student));
        echo "<br>";

        ?>
    </div>
</body>
</html>