<?php

$A = array(
    array(1,2),
    array(3,4)
);
 
$B = array(
    array(1,2),
    array(3,4)
);

$sum ;

for ($i=0 ; $i<2 ; $i++){
    for ($j=0 ; $j<2 ; $j++){
        $sum[$i][$j] = $A[$i][$j] + $B[$i][$j];    
    }
}

echo "the sum of two matrix is :\n";

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $sum[$i][$j] . " ";
    }
    echo "\n";
}

//print_r($sum) or this but 

$product ;

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $product[$i][$j] = 0;
        for ($k = 0; $k < 2; $k++) {
            $product[$i][$j] += $A[$i][$k] * $B[$k][$j];
        }
    }
}

echo "the prod of two matrix is :\n";

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $product[$i][$j] . " ";
    }
    echo "\n";
}



?>