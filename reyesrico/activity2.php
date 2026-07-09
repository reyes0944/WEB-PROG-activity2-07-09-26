<?php

    $number1 = 10;
    $number2 = 20;
    $number3 = 30;
    $number4 = 40;
    $total = "";
    $average ="";

    $sum = $number1 + $number2;
    $diff = $number3 - $number2;
    $product = $number1 * $number4;
    $division = $number4 / $number2;

    $total = $sum + $diff + $product + $division;
    $average = $total / 4;
    

    echo "The sum of $number1 and $number2 is $sum. <br> <br> ";
    echo "The dissferent between $number3 and $number2 is $diff. <br> <br> ";
    echo "The product of $number1 and $number4 is $product. <br> <br> ";
    echo "The division of $number4 by $number2 is $division. <br> <br> ";

    echo "The total if all result is $total. <br> <br> ";
    echo "The average of all result is $average. ";

?>