<?php

function genABC($mode = "upper", $ord = 1){
    $letterType = $_GET["highlight"] ?? "n";
    $min = 65;
    $max = 90;
    $vowels = ["a", "A", "e", "E", "i", "I", "o", "O", "u", "U"];
    if($ord == 1){
        $min = 65;
        $max = 90;
    }else if($ord == 2){
        $min = 90;
        $max = 65;
    }
    for($min; $tru = ($ord > 1) ? $min >= $max : $min <= $max; $min = ($ord > 1) ? $min - 1 : $min + 1){
            if($mode == "upper"){
            $letter = chr($min);
        }else if($mode == "lower"){
            $letter = strtolower(chr($min));
        }

        if(in_array($letter, $vowels)){
            if($letterType == "v" || $letterType == "vowel" || $letterType == "vowels"){
                echo "<div class = 'grid-item-abc', style='background-color: #ef8e16 '> $letter </div> ";
            }else{
                echo "<div class = 'grid-item-abc'> $letter </div> ";
            }
        }else if(in_array($letter, $vowels) == false){
            if($letterType == "c" || $letterType == "consonant" || $letterType == "consonants"){
                echo "<div class = 'grid-item-abc', style='background-color: #ef8e16 '> $letter </div> ";
            }else{
                echo "<div class = 'grid-item-abc'> $letter </div> ";
            }
        }else{
            echo "<div class = 'grid-item-abc'> $letter </div> ";
        }


        
    }

}

function _mainABC($alpha = 1){
    if($alpha == 1){
        genABC();
        genABC("lower");
    }else if($alpha == 2){
        genABC("upper");
    }else if($alpha == 3){
        genABC("lower");
    }else if($alpha == 4){
        genABC("upper", 2);
    }else if($alpha == 5){
        genABC("lower", 2);
    }else if($alpha == 6){
        genABC("upper", 2);
        genABC("lower", 2);
    }else if($alpha == 7){
        genABC("upper", 1);
        genABC("lower", 2);
    }else{
        genABC();
        genABC("lower");
    }
}

$alphaNum = $_GET["alpha"] ?? 77;
_mainABC($alphaNum);

                ?>