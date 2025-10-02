<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method= "post" action="">
        <input type="number" name = "age" require>
        <input type="text" name = "gender" require>
        <input type="submit" value ="sumbit">

    </form>
</body>
</html>

<?php


if($_SERVER["REQUEST_METHOD"] == "POST"){
$age = intval($_POST['age']);
$gender = strval($_POST['gender']);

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
}




?>