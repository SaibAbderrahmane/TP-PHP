<?php

$notes = array(
    "Said" => 13 ,
    "Badr" => 16 ,
    "Najat" =>15 
) ;




$notes["karim"] = 10;
print_r($notes);

unset($notes["Badr"]);
//array_pop($notes); n7ih g3

print_r($notes);

$max = max(array_values($notes));
$min = min(array_values($notes));
echo "the maximal " . $max ."\n" ;
echo "the minimal " . $min ."\n" ;

ksort($notes);
print_r($notes);

asort($notes);
print_r($notes);


$moy =  array_sum($notes)/array_count_values($notes);

echo "the moyenne " . $moy ;


?>