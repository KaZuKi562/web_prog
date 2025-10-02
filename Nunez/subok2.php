<?php

$gender = "female";
$age = 18;

if ($gender == "male") {
    if ($age == 21) {
        echo "You are a male debuted";
    } else {
        echo "You are male but not debuted";
    }    
}
elseif($gender == "female"){
    if($age == 18){
        echo "You are female debuted";
    }
    else{
        echo "You are female but not debuted";
    }
} else {
    echo "Invalid";
}



?>