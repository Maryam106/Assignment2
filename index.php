<?php
echo "<h3>Question 1</h3>"; 
$n=5;
for ($i= 1; $i<=$n; $i++) {
    echo $i. "<br>";
}

echo "<h3>Question 2</h3>"; 
$a=10;
for ($i= 1; $i<=$a; $i++) {
    if($i%2==0){
    echo $i. "<br>";
    }
}

echo "<h3>Question 3</h3>"; 
$num=[10,5,9,1,2];
$isLarge=$num[0];

foreach ($num as $value) {
    if ($value > $isLarge) {
        $isLarge = $value;
    }
}
echo "Largest value = " . $isLarge;

echo "<h3>Question 4</h3>"; 
$number=7;
for ($i = 2; $i * $i <= $number; $i++) {
        if ($number %2 == 0) {
            echo "No";
            break;
        }
        else if ($number %3 == 0 && $number !== 3) {
            echo "No";
            break;
        }
        else if ($number %5 == 0 && $number !== 5) {
            echo "No";
            break;
        }
        else{
            echo "Yes";
            break;
        }         
}
echo "<h3>Question 5</h3>"; 
$number=1210;
$reverse=strrev($number);
if($number == $reverse){
    echo"Yes";
}else{
    echo"No";
}
echo "<h3>Question 6</h3>"; 
$x=6;
for ($i =1; $i <= $x; $i++) {
    if($x%$i !== 0){
        continue;
    }
    echo $i."<br>";
}

echo "<h3>Question 7</h3>";
$start=8; 
$end=15; 
$luckyNumbers = [];


for ($i = $start; $i <= $end; $i++) {
    $numberString = (string)$i;
    $isLucky = true;

    for ($j = 0, $len = strlen($numberString); $j < $len; $j++) {
        if ($numberString[$j] !== '4' && $numberString[$j] !== '7') {
            $isLucky = false;
            break;
        }
    }
    if ($isLucky) {
        $luckyNumbers[] = $i;
    }
}

echo $luckyNumbers ? implode(' ', $luckyNumbers) : -1;

echo "<h3>Question 8</h3>"; 
$star=4;
for ($i =1; $i <= $star; $i++){
    for ($j =1; $j <= $i; $j++){
        echo "*"; 
    }
     echo "<br>";
}

