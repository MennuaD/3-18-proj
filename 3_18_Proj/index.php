<?php

    $name = "Davis, Mennua Netri Herta";
    $email = "mennuanetriherta.davis@mail.citytech.cuny.edu";
    $course = "CST-2409";

?>

<html lang="en"><head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $name . " | " . $course ?></title>
        <link rel="stylesheet" href="counter.css">
        <link rel="stylesheet" href="6x6.css">
        <link rel="stylesheet" href="footer.css">
        <link rel="stylesheet" href="midterm.css">
    </head>
    <body>
        <!-- Header div -->
        <div class="header">
            <h1>ABC + 123 Counter</h1>
            <h3>Developer: Davis, Mennua Netri Herta</h3>
        </div>

        <!-- Container for the two columns -->
        <div class="row">
            <!-- First column -->
            <div class="column">
                <h2>ABC</h2>
                <div class="grid-container">
                    <?php include 'exam1_ABC.php';?>
                </div> 
            </div>

            <!-- Second column -->
            <div class="column">

                <h2>123</h2>
                <div class="grid-container">
                    <?php include 'exam1_123.php';?>
                </div> 
            </div>
        </div>

    </body></html>