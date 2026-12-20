<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Control & Output Statements</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
        }
        h1 {
            text-align: center;
        }
        .card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #007BFF;
        }
        .output {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>PHP Control Statements & Output Demo</h1>

    <!-- Output Statements -->
    <div class="card">
        <h2>Output Statements</h2>
        <div class="output">
        <?php
        echo "Using echo: Hello World! <br>";
        print "Using print: Welcome to PHP <br>";

        $name = "Student";
        echo "Hello, $name <br>";
        ?>
        </div>
    </div>

    <!-- If-Else -->
    <div class="card">
        <h2>If-Else Statement</h2>
        <div class="output">
        <?php
        $marks = 75;

        if ($marks >= 90) {
            echo "Grade: A <br>";
        } elseif ($marks >= 75) {
            echo "Grade: B <br>";
        } else {
            echo "Grade: C <br>";
        }
        ?>
        </div>
    </div>

    <!-- Switch -->
    <div class="card">
        <h2>Switch Statement</h2>
        <div class="output">
        <?php
        $day = 3;

        switch ($day) {
            case 1:
                echo "Monday <br>";
                break;
            case 2:
                echo "Tuesday <br>";
                break;
            case 3:
                echo "Wednesday <br>";
                break;
            default:
                echo "Invalid Day <br>";
        }
        ?>
        </div>
    </div>

    <!-- Loops -->
    <div class="card">
        <h2>Loops (for, while, foreach)</h2>
        <div class="output">
        <?php
        echo "For Loop: ";
        for ($i = 1; $i <= 5; $i++) {
            echo $i . " ";
        }

        echo "<br><br>While Loop: ";
        $i = 1;
        while ($i <= 5) {
            echo $i . " ";
            $i++;
        }

        echo "<br><br>Foreach Loop: ";
        $arr = array("A", "B", "C");
        foreach ($arr as $value) {
            echo $value . " ";
        }
        ?>
        </div>
    </div>

</div>

</body>
</html>