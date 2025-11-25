<?php
for($i = 1 ; $i <= 50 ; $i++){
    echo $i . "：";
    if($i % 3 === 0 || $i % 5 === 0){
        if($i % 3 === 0){
        echo "Fizz";
        }
        if($i % 5 === 0){
        echo "Buzz";
        }
    }else{
        echo $i;
    }
    echo "<br/>";
}

//////////////////////////////////////////////////////////

$y = 0;
do{
    $x = 0;
    $y++;
    do{
        echo "●";
        $x++;
    }while($x < 5);
    echo "<br/>";
}while($y < 5);