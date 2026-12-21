<?php

$array = [
    "a.saib27real@outlook.com","v",
    "bydala3a@gmail.com" ,
    "mrsaibabderrahmane@gmail.com" ,
    "superDelo@hotmail.com" ,
    "karimSaidi@gmail.com",
    "abdodaffr@outlook.com" ,
    "mrDelobbo@hotmail.com" ,
    "balo3a@hotmail.com" , "array_column@gmail.com"
] ;


$part_arr ;
$i = 0 ;
foreach ($array as $values){
    if(preg_match("/@/",$values)){
        $size = strlen($values);
        $pos = strpos($values , "@");
        $part_arr[$i++] = substr($values,$pos,($size-$pos));
    }
    else{
        echo "one of the email-list hasnt the symbloe @\n" ;
        continue ;
    }
}
//aff 
foreach ($part_arr as $val){
    echo $val."\n" ;
}

sort ($part_arr) ; echo "after sort";
foreach ($part_arr as $val){
    echo $val."\n" ;
}

$tab_occ = [] ; $i=0;
foreach($part_arr as $val){
    if(isset($tab_occ[$val])) {
        $tab_occ[$val] ++;
    }
    else{
        $tab_occ[$val] = 1 ;
    }
}


echo "\n\n";
foreach($tab_occ as $key=>$val){
    echo $key . " a repete ".$val." fois\n";
}




?>