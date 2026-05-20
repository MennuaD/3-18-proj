<?php

    $name = "Davis, Mennua Netri Herta";
    $email = "mennuanetriherta.davis@mail.citytech.cuny.edu";
    $course = "CST-2409";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $name . " | " . $course ?></title>
    <style>
        body{
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: .25in .75in 0.25in .75in;
        }
        h1, h2{
            font-size: 20px;
            text-align: center
        }
        div.counting{
            text-align: center;
            border: 1px solid #ccc;
            margin-top: 6px;
            margin-right: 2px;
            margin-left: 2px;
            width: 0.5in;
            display: inline-block;
        }
        div.inn{
            width: 3in;
            display: inline-block;
            padding: 50px;  
            padding-top: 30px;   
        }
        .center{
            display: flex;
            justify-content: center;
            align-items: center;
        }

    </style>
</head>
<body>
    <h1>Exam Counter</h1>
    <h1>Mennua Netri Herta Davis</h1>

    <div class = "center">
        <div class = "inn" style = "border-right: 1px solid #000000;">
            <h2>123</h2>
             <?php include 'exam1_123.php';?>
        </div>
        <div class = "inn">
            <h2>ABC</h2>
             <?php include 'exam1_ABC.php';?>
        </div>        
    </div>


    
</body>
</html>