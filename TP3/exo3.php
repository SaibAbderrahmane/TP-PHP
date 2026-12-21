<?php

$chaine1 = "Alilou" ;

if (preg_match("/^[a-zA-Z]+$/" , $chaine1)){
    print "valid\n" ;
}
else {
    print( "incorrect\n");
}


//2
$chaine2 = "bydala3a@gmail.com" ;

if (preg_match("/@/" , $chaine2)){
    print "@ existe\n " ;
}
else {//^(([0-9]{2}\s){4}[0-9]{2}$) | ^(([0-9]{2}\-){4}[0-9]{2})
    print("incorrect\n");
}




//3 
$chaine3 = "00 00 00 00 00" ;//"/^[0-9]{2}[ -][0-9]{2}[ -][0-9]{2}[ -][0-9]{2}[ -][0-9]{2}$/"
if (preg_match("/^([0-9]{2}\-){4}[0-9]{2}$|^([0-9]{2}\s){4}[0-9]{2}$ /", $chaine3)){
    print "numero existe \n" ;
}
else {
    print("incorrect\n");
}

















$chaine4 = "abce12";

if (preg_match("/^[a-zA-Z]{3,}[0-9]{2}$/", $chaine4)) {
    print "matricule valide\n";
}
else {
    print "matricule incorrect\n";
}
?>